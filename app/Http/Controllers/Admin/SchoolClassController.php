<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\Teacher;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\View\View;

class SchoolClassController extends Controller
{
    private function schoolId(): int
    {
        $schoolId = auth()->user()->school_id;

        abort_if(!$schoolId, 403, 'No school is assigned to this account.');

        return (int) $schoolId;
    }

    private function filteredClasses(Request $request): Builder
    {
        $query = SchoolClass::query()
            ->where('school_id', $this->schoolId())
            ->with('classTeacher');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));

            $query->where(function (Builder $q) use ($search) {
                $q->where('academic_year', 'like', "%{$search}%")
                    ->orWhere('grade', 'like', "%{$search}%")
                    ->orWhere('stream', 'like', "%{$search}%")
                    ->orWhereHas('classTeacher', function (Builder $teacher) use ($search) {
                        $teacher->where('first_name', 'like', "%{$search}%")
                            ->orWhere('last_name', 'like', "%{$search}%");
                    });
            });
        }

        if ($request->input('status') === 'active') {
            $query->where('is_active', true);
        } elseif ($request->input('status') === 'inactive') {
            $query->where('is_active', false);
        }

        return $query;
    }

    public function index(Request $request): View
    {
        $schoolId = $this->schoolId();

        $totalRecords = SchoolClass::where('school_id', $schoolId)->count();

        $activeRecords = SchoolClass::where('school_id', $schoolId)
            ->where('is_active', true)
            ->count();

        $classes = $this->filteredClasses($request)
            ->orderByDesc('academic_year')
            ->orderBy('grade')
            ->orderBy('stream')
            ->paginate((int) $request->input('per_page', 10))
            ->withQueryString();

        return view('admin.classes.index', compact(
            'classes',
            'totalRecords',
            'activeRecords'
        ));
    }

    public function create(): View
                      {
   $teachers = Teacher::where('school_id', $this->schoolId())
    ->with('user')
    ->get()
    ->sortBy(fn ($teacher) => $teacher->user?->name ?? '');

    return view('admin.classes.create', compact('teachers'));
              }

    public function store(Request $request)
    {
        $schoolId = $this->schoolId();

        $validated = $request->validate([
            'academic_year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'grade' => ['required', Rule::in(
                array_map(fn ($n) => "Grade {$n}", range(1, 10))
            )],
            'stream' => ['required', Rule::in(['East', 'West'])],
            'class_teacher_id' => [
                'nullable',
                Rule::exists('teachers', 'id')->where(
                    fn ($query) => $query->where('school_id', $schoolId)
                ),
            ],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'is_active' => ['required', 'boolean'],
        ]);

        SchoolClass::create([
            ...$validated,
            'school_id' => $schoolId,
        ]);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Class created successfully.');
    }

    public function show(SchoolClass $class): View
    {
        $this->authorizeSchool($class);

        $class->load('classTeacher');

        return view('admin.classes.show', compact('class'));
    }

   public function edit(SchoolClass $class): View
{
    $this->authorizeSchool($class);

    $teachers = Teacher::where('school_id', $this->schoolId())
        ->with('user')
        ->get()
        ->sortBy(fn ($teacher) => $teacher->user?->name ?? '');

    return view('admin.classes.edit', compact('class', 'teachers'));
}

    public function update(Request $request, SchoolClass $class)
    {
        $this->authorizeSchool($class);

        $schoolId = $this->schoolId();

        $validated = $request->validate([
            'academic_year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'grade' => ['required', Rule::in(
                array_map(fn ($n) => "Grade {$n}", range(1, 10))
            )],
            'stream' => ['required', Rule::in(['East', 'West'])],
            'class_teacher_id' => [
                'nullable',
                Rule::exists('teachers', 'id')->where(
                    fn ($query) => $query->where('school_id', $schoolId)
                ),
            ],
            'capacity' => ['required', 'integer', 'min:1', 'max:500'],
            'is_active' => ['required', 'boolean'],
        ]);

        $class->update($validated);

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $class)
    {
        $this->authorizeSchool($class);

        $class->delete();

        return redirect()
            ->route('admin.classes.index')
            ->with('success', 'Class deleted successfully.');
    }

    private function authorizeSchool(SchoolClass $class): void
    {
        abort_unless($class->school_id === $this->schoolId(), 403);
    }

    public function export(Request $request): StreamedResponse
    {
        $classes = $this->filteredClasses($request)
            ->orderBy('academic_year')
            ->orderBy('grade')
            ->orderBy('stream')
            ->get();

        return response()->streamDownload(function () use ($classes) {
            $file = fopen('php://output', 'w');

            // Excel-friendly UTF-8 BOM.
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Academic Year',
                'Grade',
                'Stream',
                'Class Teacher',
                'Capacity',
                'Status',
            ]);

            foreach ($classes as $class) {
                fputcsv($file, [
                    $class->academic_year,
                    $class->grade,
                    $class->stream,
                    $class->classTeacher
                        ? trim($class->classTeacher->first_name . ' '
                            . $class->classTeacher->last_name)
                        : 'Unassigned',
                    $class->capacity,
                    $class->is_active ? 'Active' : 'Inactive',
                ]);
            }

            fclose($file);
        }, 'classes-streams.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}