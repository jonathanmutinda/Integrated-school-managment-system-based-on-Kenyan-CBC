<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subject;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SubjectController extends Controller
{
    /**
     * Get the authenticated user's school ID.
     */
    private function schoolId(): int
    {
        $schoolId = auth()->user()->school_id;

        abort_if(
            !$schoolId,
            403,
            'Your account is not assigned to a school.'
        );

        return (int) $schoolId;
    }

    /**
     * Find a subject belonging to the user's school.
     */
    private function findSubject(int $id): Subject
    {
        return Subject::where('school_id', $this->schoolId())
            ->findOrFail($id);
    }

    /**
     * Grades currently supported by the school system.
     */
    private function availableGrades(): array
    {
        return range(1, 10);
    }

    /**
     * Display all subjects belonging to the user's school.
     */
    public function index(Request $request): View
    {
        $schoolId = $this->schoolId();

        $query = Subject::where('school_id', $schoolId);

        // Search by subject name or code.
        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%");
            });
        }

        // Paginated subjects.
        $subjects = $query->latest()
            ->paginate(15)
            ->withQueryString();

        // School subject statistics.
        $totalSubjects = Subject::where('school_id', $schoolId)
            ->count();

        $activeSubjects = Subject::where('school_id', $schoolId)
            ->where('is_active', true)
            ->count();

        // Retained for compatibility with the existing index page.
        $allocatedSubjects = Subject::where('school_id', $schoolId)
            ->whereNotNull('lead_teacher_id')
            ->count();

        return view('admin.subjects.index', compact(
            'subjects',
            'totalSubjects',
            'activeSubjects',
            'allocatedSubjects'
        ));
    }

    /**
     * Show the create subject form.
     */
    public function create(): View
    {
        $grades = $this->availableGrades();

        return view('admin.subjects.create', compact('grades'));
    }

    /**
     * Save a new subject.
     */
    public function store(Request $request): RedirectResponse
    {
        $schoolId = $this->schoolId();

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('subjects', 'code')
                    ->where('school_id', $schoolId),
            ],

            'category' => [
                'required',
                Rule::in([
                    'core',
                    'optional',
                    'pre-tech training',
                ]),
            ],

            'grades' => [
                'required',
                'array',
                'min:1',
            ],

            'grades.*' => [
                'required',
                'integer',
                'distinct',
                Rule::in($this->availableGrades()),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ], [
            'code.unique' => 'This subject code already exists in your school.',
            'grades.required' => 'Please select at least one applicable grade.',
            'grades.min' => 'Please select at least one applicable grade.',
            'grades.*.distinct' => 'A grade cannot be selected more than once.',
            'grades.*.in' => 'One or more selected grades are invalid.',
        ]);

        $grades = array_map('intval', $validated['grades']);

        Subject::create([
            'school_id' => $schoolId,
            'name' => $validated['name'],
            'code' => $validated['code'],
            'category' => $validated['category'],
            'grades' => $grades,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Subject created successfully.');
    }

    /**
     * Show the edit subject form.
     */
    public function edit(int $subject): View
    {
        $subject = $this->findSubject($subject);

        $grades = $this->availableGrades();

        return view('admin.subjects.edit', compact(
            'subject',
            'grades'
        ));
    }

    /**
     * Update an existing subject.
     */
    public function update(
        Request $request,
        int $subject
    ): RedirectResponse {
        $schoolId = $this->schoolId();

        $subject = $this->findSubject($subject);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('subjects', 'code')
                    ->where('school_id', $schoolId)
                    ->ignore($subject->id),
            ],

            'category' => [
                'required',
                Rule::in([
                    'core',
                    'optional',
                    'pre-tech training',
                ]),
            ],

            'grades' => [
                'required',
                'array',
                'min:1',
            ],

            'grades.*' => [
                'required',
                'integer',
                'distinct',
                Rule::in($this->availableGrades()),
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],
        ], [
            'code.unique' => 'This subject code already exists in your school.',
            'grades.required' => 'Please select at least one applicable grade.',
            'grades.min' => 'Please select at least one applicable grade.',
            'grades.*.distinct' => 'A grade cannot be selected more than once.',
            'grades.*.in' => 'One or more selected grades are invalid.',
        ]);

        $grades = array_map('intval', $validated['grades']);

        $subject->update([
            'name' => $validated['name'],
            'code' => $validated['code'],
            'category' => $validated['category'],
            'grades' => $grades,
            'description' => $validated['description'] ?? null,
            'is_active' => $validated['is_active'],
        ]);

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Subject updated successfully.');
    }


    public function show(int $subject): View
{
    $subject = $this->findSubject($subject);

    return view('admin.subjects.show', compact('subject'));
}
    /**
     * Delete a subject belonging to the user's school.
     */
    public function destroy(int $subject): RedirectResponse
    {
        $subject = $this->findSubject($subject);

        $subject->delete();

        return redirect()
            ->route('admin.subjects.index')
            ->with('success', 'Subject deleted successfully.');
    }
}