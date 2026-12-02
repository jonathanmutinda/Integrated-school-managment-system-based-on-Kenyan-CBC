<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentFeeAssignment;
use Illuminate\Support\Facades\DB;
use App\Models\FeeStructure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StudentController extends Controller
{
    /**
     * Return the authenticated administrator's school ID.
     */
    private function schoolId(): int
    {
        $schoolId = auth()->user()?->school_id;

        abort_if(
            ! $schoolId,
            403,
            'Your account is not assigned to a school.'
        );

        return (int) $schoolId;
    }

    /**
     * Apply search and filters to a school-scoped query.
     */
    private function filteredStudents(Request $request): Builder
    {
        $query = Student::query()
            ->where('school_id', $this->schoolId());

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function (Builder $query) use ($search) {
                $query->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->input('status') === 'active'
            );
        }

        if ($request->filled('gender')) {
            $query->where('gender', $request->input('gender'));
        }

        return $query;
    }

    /**
     * List students and dashboard statistics.
     */
    public function index(Request $request): View
    {
        $schoolId = $this->schoolId();

        $students = $this->filteredStudents($request)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->paginate(10)
            ->withQueryString();

        $totalStudents = Student::where('school_id', $schoolId)->count();

        $activeStudents = Student::where('school_id', $schoolId)
            ->where('is_active', true)
            ->count();

        return view('admin.students.index', [
            'students' => $students,
            'totalStudents' => $totalStudents,
            'activeStudents' => $activeStudents,
            'visibleStudents' => $students->total(),
        ]);
    }

    /**
     * Show the registration form.
     */
    public function create(): View
{
    $feeStructures = FeeStructure::query()
        ->where('school_id', $this->schoolId())
        ->where('status', 'published')
        ->where('total_amount', '>', 0)
        ->orderBy('academic_year', 'desc')
        ->orderBy('term')
        ->orderBy('grade')
        ->get();

    return view('admin.students.create', [
        'student' => new Student(),
        'feeStructures' => $feeStructures,
    ]);
}

  /**
 * Save a student and assign a published fee structure
 * in the current school.
 */

public function store(Request $request): RedirectResponse
{
    $schoolId = $this->schoolId();

    // Validate student information.
    // Admission number is generated automatically.
    $validated = $request->validate([
        'admission_date' => ['required', 'date'],

        'first_name' => ['required', 'string', 'max:255'],
        'middle_name' => ['nullable', 'string', 'max:255'],
        'last_name' => ['required', 'string', 'max:255'],

        'date_of_birth' => ['required', 'date', 'before:today'],
        'gender' => ['required', Rule::in(['Male', 'Female', 'Other'])],

        'grade' => ['required', 'integer', 'between:1,10'],
        'stream' => ['nullable', 'string', 'max:100'],

        'guardian_name' => ['required', 'string', 'max:255'],
        'guardian_phone' => ['required', 'string', 'max:30'],
        'guardian_email' => ['nullable', 'email', 'max:255'],
        'home_address' => ['nullable', 'string', 'max:2000'],

        'is_active' => ['required', 'boolean'],

        'fee_structure_id' => [
            'required',
            'integer',
            Rule::exists('fee_structures', 'id')
                ->where('school_id', $schoolId)
                ->where('status', 'published'),
        ],
    ]);

    // Retrieve the selected published fee structure.
    $feeStructure = FeeStructure::query()
        ->where('school_id', $schoolId)
        ->where('status', 'published')
        ->findOrFail($validated['fee_structure_id']);

    // Ensure the fee structure has a valid amount.
    if ((float) $feeStructure->total_amount <= 0) {
        return back()
            ->withErrors([
                'fee_structure_id' => 'The selected fee structure has no valid fee amount.',
            ])
            ->withInput();
    }

    // Ensure the fee structure matches the student's grade.
    $studentGrade = 'Grade ' . $validated['grade'];

    if ($feeStructure->grade !== $studentGrade) {
        return back()
            ->withErrors([
                'fee_structure_id' => 'The selected fee structure does not match the student grade.',
            ])
            ->withInput();
    }

    // Check the stream if the fee structure specifies one.
    if (
        !empty($feeStructure->stream) &&
        $feeStructure->stream !== ($validated['stream'] ?? null)
    ) {
        return back()
            ->withErrors([
                'fee_structure_id' => 'The selected fee structure does not match the student stream.',
            ])
            ->withInput();
    }

    // Create student and fee assignment together.
    DB::transaction(function () use ($validated, $feeStructure, $schoolId) {

        // Lock this school's record to prevent simultaneous
        // registrations from generating the same number.
        DB::table('schools')
            ->where('id', $schoolId)
            ->lockForUpdate()
            ->first();

        // Find the highest existing STU admission number.
        $lastAdmissionNumber = Student::query()
            ->where('school_id', $schoolId)
            ->whereRaw("admission_number REGEXP '^STU[0-9]+$'")
            ->orderByRaw(
                'CAST(SUBSTRING(admission_number, 4) AS UNSIGNED) DESC'
            )
            ->value('admission_number');

        // Calculate the next number.
        $lastSequence = 0;

        if (
            $lastAdmissionNumber &&
            preg_match('/^STU(\d+)$/', $lastAdmissionNumber, $matches)
        ) {
            $lastSequence = (int) $matches[1];
        }

        $nextAdmissionNumber = 'STU' . str_pad(
            $lastSequence + 1,
            3,
            '0',
            STR_PAD_LEFT
        );

        // Add the generated admission number and school ID.
        $validated['admission_number'] = $nextAdmissionNumber;
        $validated['school_id'] = $schoolId;

        // Remove the fee structure ID from student data.
        unset($validated['fee_structure_id']);

        // Register the student.
        $student = Student::create($validated);

        // Automatically assign the selected fee structure.
        StudentFeeAssignment::create([
            'school_id' => $schoolId,
            'student_id' => $student->id,
            'fee_structure_id' => $feeStructure->id,
            'academic_year' => $feeStructure->academic_year,
            'term' => $feeStructure->term,
            'total_amount' => $feeStructure->total_amount,
            'balance_amount' => $feeStructure->total_amount,
            'status' => 'unpaid',
        ]);
    });

    return redirect()
        ->route('admin.students.index')
        ->with(
            'success',
            'Student registered successfully and admission number generated automatically.'
        );
}

    /**
     * Display a student's details.
     */
    public function show(Student $student): View
    {
        $this->authorizeStudent($student);

        return view('admin.students.show', compact('student'));
    }

    /**
     * Show the edit form.
     */
    public function edit(Student $student): View
    {
        $this->authorizeStudent($student);

        return view('admin.students.edit', compact('student'));
    }

    /**
     * Update a student without changing their school.
     */
    
public function update(
    Request $request,
    Student $student
): RedirectResponse {
    $this->authorizeStudent($student);

    $schoolId = $this->schoolId();

    $validated = $request->validate([
        'admission_number' => [
            'required',
            'string',
            'max:255',
            Rule::unique('students', 'admission_number')
                ->where('school_id', $schoolId)
                ->ignore($student->id),
        ],

        'admission_date' => ['required', 'date'],

        'first_name' => ['required', 'string', 'max:255'],
        'middle_name' => ['nullable', 'string', 'max:255'],
        'last_name' => ['required', 'string', 'max:255'],

        'date_of_birth' => ['required', 'date', 'before:today'],
        'gender' => ['required', Rule::in(['Male', 'Female', 'Other'])],

        'grade' => ['required', 'integer', 'between:1,10'],
        'stream' => ['nullable', 'string', 'max:100'],

        'guardian_name' => ['required', 'string', 'max:255'],
        'guardian_phone' => ['required', 'string', 'max:30'],
        'guardian_email' => ['nullable', 'email', 'max:255'],
        'home_address' => ['nullable', 'string', 'max:2000'],

        'is_active' => ['required', 'boolean'],
    ]);

    // Update student information without changing school_id.
    $student->update($validated);

    return redirect()
        ->route('admin.students.index')
        ->with('success', 'Student information updated successfully.');
}


    /**
     * Delete a student after checking school ownership.
     */
    public function destroy(Student $student): RedirectResponse
    {
        $this->authorizeStudent($student);

        $student->delete();

        return redirect()
            ->route('admin.students.index')
            ->with('success', 'Student deleted successfully.');
    }

    /**
     * Export the current filtered student list to CSV.
     */
    public function export(Request $request): StreamedResponse
    {
        $students = $this->filteredStudents($request)
            ->orderBy('last_name')
            ->orderBy('first_name')
            ->get();

        return response()->streamDownload(function () use ($students) {
            $handle = fopen('php://output', 'w');

            // Helps Excel display UTF-8 text correctly.
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Admission No.',
                'Student Name',
                'Class',
                'Grade',
                'Gender',
                'Status',
            ]);

            foreach ($students as $student) {
                fputcsv($handle, [
                    $student->admission_number,
                    $student->full_name,
                    'Not assigned',
                    'Not assigned',
                    $student->gender ?? '',
                    $student->is_active ? 'Active' : 'Inactive',
                ]);
            }

            fclose($handle);
        }, 'students.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Prevent access to another school's students.
     */
 
    /**
     * Prevent access to another school's students.
     */
    private function authorizeStudent(Student $student): void
    {
        abort_unless(
            (int) $student->school_id === $this->schoolId(),
            404
        );
    }

    /**
     * Display the student import page.
     */
    public function importForm(): View
    {
        return view('admin.students.import');
    }

    /**
     * Download the student import CSV template.
     */
    public function downloadImportTemplate(): StreamedResponse
    {
        $headers = [
            'admission_number',
            'first_name',
            'last_name',
            'gender',
            'date_of_birth',
            'grade_level',
            'class_name',
            'boarding_status',
            'kemis_upi',
        ];

        return response()->streamDownload(function () use ($headers) {
            $file = fopen('php://output', 'w');

            // Helps Excel display UTF-8 text correctly.
            fwrite($file, "\xEF\xBB\xBF");
            fputcsv($file, $headers);

            fclose($file);
        }, 'learners_template.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
