<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicYear;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AcademicYearController extends Controller
{
    private function schoolId(): int
    {
        $schoolId = auth()->user()->school_id;

        abort_unless($schoolId, 403, 'Your account is not linked to a school.');

        return (int) $schoolId;
    }

    private function years()
    {
        return AcademicYear::where('school_id', $this->schoolId());
    }

    private function ensureSchool(AcademicYear $academicYear): void
    {
        abort_unless(
            (int) $academicYear->school_id === $this->schoolId(),
            404
        );
    }

    public function index(Request $request)
    {
        $base = $this->years();

        $today = now()->toDateString();

        // Summary statistics (not affected by search or filters).
        $totalYears = (clone $base)->count();

        $currentYears = (clone $base)
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today)
            ->count();

        $upcomingYears = (clone $base)
            ->whereDate('start_date', '>', $today)
            ->count();

        $completedYears = (clone $base)
            ->whereDate('end_date', '<', $today)
            ->count();

        // Search and status filters.
        $search = trim((string) $request->input('search', ''));

        $status = $request->input('status', '');

        $query = $this->years();

        if ($search !== '') {
            $query->where('year', 'like', '%' . $search . '%');
        }

        if (in_array($status, ['current', 'upcoming', 'completed'], true)) {
            switch ($status) {
                case 'current':
                    $query->whereDate('start_date', '<=', $today)
                        ->whereDate('end_date', '>=', $today);
                    break;

                case 'upcoming':
                    $query->whereDate('start_date', '>', $today);
                    break;

                case 'completed':
                    $query->whereDate('end_date', '<', $today);
                    break;
            }
        } else {
            $status = '';
        }

        $academicYears = $query
            ->orderByDesc('year')
            ->paginate(15)
            ->withQueryString();

        return view('admin.academic-years.index', compact(
            'academicYears',
            'totalYears',
            'currentYears',
            'upcomingYears',
            'completedYears',
            'search',
            'status'
        ));
    }

    public function create()
    {
        return view('admin.academic-years.create', [
            'academicYear' => new AcademicYear(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateYear($request);

        $data['school_id'] = $this->schoolId();

        AcademicYear::create($data);

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Academic year created successfully.');
    }

    public function show(AcademicYear $academicYear)
    {
        $this->ensureSchool($academicYear);

        return view('admin.academic-years.show', compact('academicYear'));
    }

    public function edit(AcademicYear $academicYear)
    {
        $this->ensureSchool($academicYear);

        return view('admin.academic-years.edit', compact('academicYear'));
    }

    public function update(Request $request, AcademicYear $academicYear)
    {
        $this->ensureSchool($academicYear);

        $data = $this->validateYear($request, $academicYear);

        $academicYear->update($data);

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Academic year updated successfully.');
    }

    public function destroy(AcademicYear $academicYear)
    {
        $this->ensureSchool($academicYear);

        // Protect academic years that already contain terms.
        if ($academicYear->terms()->exists()) {
            return back()->with(
                'error',
                'This academic year has terms attached. Remove or reassign those terms before deleting it.'
            );
        }

        $academicYear->delete();

        return redirect()
            ->route('admin.academic-years.index')
            ->with('success', 'Academic year deleted successfully.');
    }

    private function validateYear(
        Request $request,
        ?AcademicYear $academicYear = null
    ): array {
        $schoolId = $this->schoolId();

        return $request->validate([
            'year' => [
                'required',
                'integer',
                'min:2000',
                'max:2100',
                Rule::unique('academic_years', 'year')
                    ->where('school_id', $schoolId)
                    ->ignore($academicYear?->id),
            ],

            'start_date' => ['required', 'date'],

            'end_date' => [
                'required',
                'date',
                'after:start_date',
            ],

            'description' => ['nullable', 'string', 'max:2000'],
        ]);
    }
}
