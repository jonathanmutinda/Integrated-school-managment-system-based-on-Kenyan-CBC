<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use App\Models\Term;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class TermController extends Controller
{
    private function schoolId(): int
    {
        $schoolId = auth()->user()->school_id;

        abort_if(!$schoolId, 403, 'Your account is not linked to a school.');

        return (int) $schoolId;
    }

    private function findAcademicYear(int $id): AcademicYear
    {
        return AcademicYear::where('school_id', $this->schoolId())
            ->findOrFail($id);
    }

    private function findTerm(int $id): Term
    {
        return Term::where('school_id', $this->schoolId())
            ->with('academicYear')
            ->findOrFail($id);
    }

    public function index(): View
    {
        $schoolId = $this->schoolId();
        $today = today();

        $terms = Term::where('school_id', $schoolId)
            ->with('academicYear')
            ->orderByDesc('academic_year_id')
            ->orderBy('term_number')
            ->paginate(10);

        $base = Term::where('school_id', $schoolId);

        $stats = [
            'total' => (clone $base)->count(),

            'current' => (clone $base)
                ->whereDate('start_date', '<=', $today)
                ->whereDate('end_date', '>=', $today)
                ->count(),

            'upcoming' => (clone $base)
                ->whereDate('start_date', '>', $today)
                ->count(),

            'completed' => (clone $base)
                ->whereDate('end_date', '<', $today)
                ->count(),
        ];

        return view('admin.terms.index', compact('terms', 'stats'));
    }

    public function create(): View
    {
        $academicYears = AcademicYear::where('school_id', $this->schoolId())
            ->orderByDesc('year')
            ->get();

        return view('admin.terms.create', compact('academicYears'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTerm($request);

        Term::create([
            ...$data,
            'school_id' => $this->schoolId(),
        ]);

        return redirect()
            ->route('admin.terms.index')
            ->with('success', 'Academic term created successfully.');
    }

    public function show(int $id): View
    {
        $term = $this->findTerm($id);

        return view('admin.terms.show', compact('term'));
    }

    public function edit(int $id): View
    {
        $term = $this->findTerm($id);

        $academicYears = AcademicYear::where('school_id', $this->schoolId())
            ->orderByDesc('year')
            ->get();

        return view('admin.terms.edit', compact('term', 'academicYears'));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $term = $this->findTerm($id);

        $data = $this->validateTerm($request, $term);

        $term->update($data);

        return redirect()
            ->route('admin.terms.index')
            ->with('success', 'Academic term updated successfully.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $term = $this->findTerm($id);

        // Protect terms already used by other modules.
        // Add relationship checks here when assessments, attendance
        // and timetable tables are implemented.

        $term->delete();

        return redirect()
            ->route('admin.terms.index')
            ->with('success', 'Academic term deleted successfully.');
    }

    private function validateTerm(
        Request $request,
        ?Term $term = null
    ): array {
        $schoolId = $this->schoolId();

        $data = $request->validate([
            'academic_year_id' => [
                'required',
                'integer',
                Rule::exists('academic_years', 'id')
                    ->where('school_id', $schoolId),
            ],

            'name' => ['required', 'string', 'max:100'],

            'term_number' => [
                'required',
                'integer',
                'between:1,3',
                Rule::unique('terms', 'term_number')
                    ->where('school_id', $schoolId)
                    ->where('academic_year_id', $request->academic_year_id)
                    ->ignore($term?->id),
            ],

            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],

            'mid_term_start' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
                'before_or_equal:end_date',
            ],

            'mid_term_end' => [
                'nullable',
                'date',
                'after_or_equal:mid_term_start',
                'before_or_equal:end_date',
            ],

            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $academicYear = $this->findAcademicYear(
            (int) $data['academic_year_id']
        );

        if (
            $data['start_date'] < $academicYear->start_date->toDateString()
            || $data['end_date'] > $academicYear->end_date->toDateString()
        ) {
            throw ValidationException::withMessages([
                'start_date' => 'The term dates must fall within the selected academic year.',
            ]);
        }

        if (
            !empty($data['mid_term_start'])
            && !empty($data['mid_term_end'])
            && $data['mid_term_end'] < $data['mid_term_start']
        ) {
            throw ValidationException::withMessages([
                'mid_term_end' => 'The mid-term end date must be after its start date.',
            ]);
        }

        $overlap = Term::where('school_id', $schoolId)
            ->where('academic_year_id', $data['academic_year_id'])
            ->whereDate('start_date', '<=', $data['end_date'])
            ->whereDate('end_date', '>=', $data['start_date'])
            ->when($term, fn ($query) => $query->where('id', '!=', $term->id))
            ->exists();

        if ($overlap) {
            throw ValidationException::withMessages([
                'start_date' => 'These dates overlap with another term in this academic year.',
            ]);
        }

        return $data;
    }
}
