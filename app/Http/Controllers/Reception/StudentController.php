<?php

namespace App\Http\Controllers\Reception;

use App\Http\Controllers\Controller;
use App\Models\FeeStructure;
use App\Models\Student;
use App\Models\StudentFeeAssignment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentController extends Controller
{
    /**
     * Get the receptionist's school ID.
     */
    private function schoolId(): int
    {
        $schoolId = auth()->user()->school_id;

        abort_if(!$schoolId, 403, 'Your account is not assigned to a school.');

        return (int) $schoolId;
    }

    /**
     * Get students belonging to the current school.
     */
    private function studentsQuery(): Builder
    {
        return Student::query()
            ->where('school_id', $this->schoolId());
    }

    /**
     * Display all students.
     */
    public function index(Request $request): View
    {
        $query = $this->studentsQuery();

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('admission_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where(
                'is_active',
                $request->status === 'active'
            );
        }

        $students = $query
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('reception.students.index', [
            'students' => $students,
            'totalStudents' => $this->studentsQuery()->count(),
            'activeStudents' => $this->studentsQuery()
                ->where('is_active', true)
                ->count(),
            'inactiveStudents' => $this->studentsQuery()
                ->where('is_active', false)
                ->count(),
        ]);
    }

    /**
     * Show the new student admission form.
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

        return view('reception.students.create', [
            'student' => new Student(),
            'feeStructures' => $feeStructures,
        ]);
    }

    /**
     * Save a student and assign the selected published fee structure.
     */
    public function store(Request $request): RedirectResponse
    {
        $schoolId = $this->schoolId();

        $validated = $request->validate([
            'admission_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('students', 'admission_number')
                    ->where('school_id', $schoolId),
            ],

            'admission_date' => ['required', 'date'],
            'first_name' => ['required', 'string', 'max:255'],
            'middle_name' => ['nullable', 'string', 'max:255'],
            'last_name' => ['required', 'string', 'max:255'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', Rule::in(['Male', 'Female'])],
            'grade' => ['required', 'string', 'max:50'],
            'stream' => ['nullable', 'string', 'max:100'],
            'guardian_name' => ['nullable', 'string', 'max:255'],
            'guardian_phone' => ['nullable', 'string', 'max:30'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'home_address' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['required', 'boolean'],

            'fee_structure_id' => [
                'required',
                'integer',
                Rule::exists('fee_structures', 'id')
                    ->where('school_id', $schoolId)
                    ->where('status', 'published'),
            ],
        ]);

        $feeStructure = FeeStructure::query()
            ->where('school_id', $schoolId)
            ->where('status', 'published')
            ->findOrFail($validated['fee_structure_id']);

        if ((float) $feeStructure->total_amount <= 0) {
            return back()
                ->withInput()
                ->withErrors([
                    'fee_structure_id' => 'The selected fee structure has no payable amount.',
                ]);
        }

        if ((string) $feeStructure->grade !== (string) $validated['grade']) {
            return back()
                ->withInput()
                ->withErrors([
                    'fee_structure_id' => 'The selected fee structure does not match the student grade.',
                ]);
        }

        if (
            filled($feeStructure->stream) &&
            strtolower(trim($feeStructure->stream)) !== strtolower(trim($validated['stream'] ?? ''))
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    'fee_structure_id' => 'The selected fee structure does not match the student stream.',
                ]);
        }

        unset($validated['fee_structure_id']);

        DB::transaction(function () use ($validated, $schoolId, $feeStructure) {
            $student = Student::create([
                ...$validated,
                'school_id' => $schoolId,
            ]);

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
            ->route('reception.students.index')
            ->with('success', 'Student admitted successfully and fee structure assigned.');
    }

    /**
     * Display recently admitted students.
     */
    public function recent(): View
    {
        $students = $this->studentsQuery()
            ->orderByDesc('admission_date')
            ->orderByDesc('created_at')
            ->limit(20)
            ->get();

        return view('reception.students.recent', compact('students'));
    }

    /**
     * Display admission records.
     */
    
public function admissionRecords(Request $request): View
{
    $query = $this->studentsQuery();

    // Search by admission number or student name
    if ($request->filled('search')) {
        $search = trim($request->search);

        $query->where(function ($q) use ($search) {
            $q->where('admission_number', 'like', "%{$search}%")
                ->orWhere('first_name', 'like', "%{$search}%")
                ->orWhere('middle_name', 'like', "%{$search}%")
                ->orWhere('last_name', 'like', "%{$search}%");
        });
    }

    // Filter by admission status
    if ($request->filled('status')) {
        $query->where('is_active', $request->status === 'active');
    }

    $students = $query
        ->orderByDesc('admission_date')
        ->orderByDesc('created_at')
        ->paginate(20)
        ->withQueryString();

    $totalAdmissions = $this->studentsQuery()->count();

    return view('reception.students.admission-records', compact(
        'students',
        'totalAdmissions'
    ));
 }
  
}

