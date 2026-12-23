<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
<<<<<<< HEAD
use App\Models\Teacher;
use App\Models\User;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
=======
use Illuminate\Http\Request;
>>>>>>> origin/main

class TeacherController extends Controller
{
    /**
<<<<<<< HEAD
     * Display teachers belonging to the admin's school.
     */
    public function index(Request $request)
    {
        $schoolId = auth()->user()->school_id;

        abort_if(!$schoolId, 403, 'No school is assigned to this account.');

        $baseQuery = Teacher::where('school_id', $schoolId);

        $totalTeachers = (clone $baseQuery)->count();

        $activeTeachers = (clone $baseQuery)
            ->where('employment_status', 'active')
            ->count();

        $inactiveTeachers = (clone $baseQuery)
            ->where('employment_status', 'inactive')
            ->count();

        $query = Teacher::with(['user', 'subjects'])
            ->where('school_id', $schoolId);

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('employee_number', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if (in_array($request->input('status'), ['active', 'inactive', 'onleave'], true)) {
            $query->where('employment_status', $request->input('status'));
        }

        $teachers = $query
            ->orderBy('id', 'desc')
            ->paginate(10)
            ->withQueryString();

        return view('admin.teachers.index', compact(
            'teachers',
            'totalTeachers',
            'activeTeachers',
            'inactiveTeachers'
        ));
    }

    /**
     * Show the Add Teacher form.
     */
    public function create()
    {
        $schoolId = auth()->user()->school_id;

        abort_if(!$schoolId, 403, 'No school is assigned to this account.');

        $subjects = Subject::where('school_id', $schoolId)
            ->whereIn('name', [
                'English',
                'Kiswahili',
                'Maths',
                'Physics',
                'Chemistry',
                'CRE',
                'Computer Science',
                'Engineering',
            ])
            ->orderBy('name')
            ->get();

        return view('admin.teachers.create', compact('subjects'));
    }

    /**
     * Save the teacher login account, profile and subject assignments.
     */
    public function store(Request $request)
    {
        $admin = auth()->user();

        abort_if(!$admin->school_id, 403, 'No school is assigned to this account.');

        $validated = $request->validate([
            'employee_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('teachers', 'employee_number')
                    ->where('school_id', $admin->school_id),
            ],

            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'phone' => ['nullable', 'string', 'max:30'],

            'gender' => [
                'nullable',
                Rule::in(['male', 'female', 'other']),
            ],

           'subjects' => ['required', 'array', 'min:1'],

                  'subjects.*' => [
                    'integer',
                     Rule::exists('subjects', 'id')
                  ->where('school_id', $admin->school_id),
     ],

            'assigned_class' => [
                'required',
                Rule::in([
                    'Grade 1',
                    'Grade 2',
                    'Grade 3',
                    'Grade 4',
                    'Grade 5',
                    'Grade 6',
                    'Grade 7',
                    'Grade 8',
                    'Grade 9',
                    'Grade 10',
                ]),
            ],

            'hire_date' => ['nullable', 'date'],

            'employment_status' => [
                'required',
                Rule::in(['active', 'onleave', 'inactive']),
            ],

            'password' => [
                'required',
                'confirmed',
                Password::min(8),
            ],
        ]);

        DB::transaction(function () use ($validated, $admin) {

            // Create the teacher's login account.
            // The User model automatically hashes the password.
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => $validated['password'],
                'school_id' => $admin->school_id,
                'role' => 'teacher',
                'is_active' => $validated['employment_status'] === 'active',
            ]);

            // Create the teacher's profile.
            $teacher = Teacher::create([
                'user_id' => $user->id,
                'school_id' => $admin->school_id,
                'employee_number' => $validated['employee_number'],
                'phone' => $validated['phone'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'hire_date' => $validated['hire_date'] ?? null,
                'employment_status' => $validated['employment_status'],
                'assigned_class' => $validated['assigned_class'],
            ]);

            // Save selected subjects in the teacher_subject pivot table.
           $teacher->subjects()->sync($validated['subjects']);
        });

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Teacher created successfully.');
    }

    /**
     * Show a teacher's details.
     */
    public function show(Teacher $teacher)
    {
        $this->authorizeSchool($teacher);

        $teacher->load(['user', 'subjects']);

        return view('admin.teachers.show', compact('teacher'));
    }

    /**
     * Show the Edit Teacher form.
     */
    public function edit(Teacher $teacher)
    {
        $this->authorizeSchool($teacher);

        $schoolId = auth()->user()->school_id;

        $subjects = Subject::where('school_id', $schoolId)
            ->orderBy('name')
            ->get();

        $teacher->load(['user', 'subjects']);

        return view('admin.teachers.edit', compact('teacher', 'subjects'));
    }

    /**
     * Update the teacher's account, profile and subject assignments.
     */
    public function update(Request $request, Teacher $teacher)
    {
        $this->authorizeSchool($teacher);

        $admin = auth()->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],

            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($teacher->user_id),
            ],

            'employee_number' => [
                'required',
                'string',
                'max:100',
                Rule::unique('teachers', 'employee_number')
                    ->where('school_id', $admin->school_id)
                    ->ignore($teacher->id),
            ],

            'phone' => ['nullable', 'string', 'max:30'],

            'gender' => [
                'nullable',
                Rule::in(['male', 'female', 'other']),
            ],

            'hire_date' => ['nullable', 'date'],

            'assigned_class' => [
                'required',
                Rule::in([
                    'Grade 1',
                    'Grade 2',
                    'Grade 3',
                    'Grade 4',
                    'Grade 5',
                    'Grade 6',
                    'Grade 7',
                    'Grade 8',
                    'Grade 9',
                    'Grade 10',
                ]),
            ],

            'employment_status' => [
                'required',
                Rule::in(['active', 'onleave', 'inactive']),
            ],

            'subjects' => ['nullable', 'array'],

            'subjects.*' => [
                'integer',
                Rule::exists('subjects', 'id')
                    ->where('school_id', $admin->school_id),
            ],

            'password' => [
                'nullable',
                'confirmed',
                Password::min(8),
            ],
        ]);

        DB::transaction(function () use ($validated, $teacher) {

            // Update the teacher's login account.
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'is_active' => $validated['employment_status'] === 'active',
            ];

            // Only change the password if a new one was entered.
            if (!empty($validated['password'])) {
                $userData['password'] = $validated['password'];
            }

            $teacher->user->update($userData);

            // Update the teacher's profile.
            $teacher->update([
                'employee_number' => $validated['employee_number'],
                'phone' => $validated['phone'] ?? null,
                'gender' => $validated['gender'] ?? null,
                'hire_date' => $validated['hire_date'] ?? null,
                'assigned_class' => $validated['assigned_class'],
                'employment_status' => $validated['employment_status'],
            ]);

            // Update subject allocations.
            $teacher->subjects()->sync($validated['subjects'] ?? []);
        });

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Teacher updated successfully.');
    }

    /**
     * Delete a teacher and their login account.
     */
    public function destroy(Teacher $teacher)
    {
        $this->authorizeSchool($teacher);

        DB::transaction(function () use ($teacher) {
            $user = $teacher->user;

            $user->delete();
        });

        return redirect()
            ->route('admin.teachers.index')
            ->with('success', 'Teacher deleted successfully.');
    }

    /**
     * Prevent administrators from accessing another school's teacher.
     */
    private function authorizeSchool(Teacher $teacher): void
    {
        abort_unless(
            (int) $teacher->school_id === (int) auth()->user()->school_id,
            403,
            'You are not authorized to access this teacher.'
        );
=======
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
>>>>>>> origin/main
    }
}
