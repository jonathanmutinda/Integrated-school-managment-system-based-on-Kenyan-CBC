<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use App\Models\Student;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Carbon\Carbon;

class AdmissionController extends Controller
{
    private function schoolId(): int
    {
        abort_unless(auth()->check() && auth()->user()->school_id, 403, 'Your account is not linked to a school.');

        return (int) auth()->user()->school_id;
    }

    private function scopedAdmission(int $id): Admission
    {
        return Admission::where('school_id', $this->schoolId())->findOrFail($id);
    }

    public function index(Request $request): View
    {
        $schoolId = $this->schoolId();

        $query = Admission::where('school_id', $schoolId);

        if ($search = trim((string) $request->input('search'))) {
            $query->where(function (Builder $q) use ($search) {
                $q->where('application_number', 'like', "%{$search}%")
                    ->orWhere('first_name', 'like', "%{$search}%")
                    ->orWhere('middle_name', 'like', "%{$search}%")
                    ->orWhere('last_name', 'like', "%{$search}%")
                    ->orWhere('guardian_name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('grade')) {
            $query->where('grade', $request->grade);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $admissions = $query->latest('application_date')->latest()->paginate(15)->withQueryString();

        $base = Admission::where('school_id', $schoolId);

        $stats = [
            'total' => (clone $base)->count(),
            'pending' => (clone $base)->where('status', 'pending')->count(),
            'approved' => (clone $base)->where('status', 'approved')->count(),
            'enrolled' => (clone $base)->where('status', 'enrolled')->count(),
        ];

        $grades = Admission::where('school_id', $schoolId)
            ->select('grade')->distinct()->orderBy('grade')->pluck('grade');

        return view('admin.admissions.index', compact('admissions', 'stats', 'grades'));
    }

    public function chartData(Request $request)
    {
        $period = $request->query('period', 'monthly');
        abort_unless(in_array($period, ['weekly', 'monthly', 'termly', 'yearly'], true), 422);

        $rows = Admission::where('school_id', $this->schoolId())
            ->whereDate('application_date', '>=', now()->subYear()->startOfYear())
            ->get(['application_date']);

        $counts = [];

        foreach ($rows as $row) {
            $date = $row->application_date;

            if ($period === 'weekly') {
                $key = $date->startOfWeek()->format('d M Y');
            } elseif ($period === 'monthly') {
                $key = $date->format('M Y');
            } elseif ($period === 'yearly') {
                $key = $date->format('Y');
            } else {
                // Default reporting terms: Jan-Apr, May-Aug, Sep-Dec.
                $month = (int) $date->format('n');
                $term = $month <= 4 ? 'Term 1' : ($month <= 8 ? 'Term 2' : 'Term 3');
                $key = $term . ' ' . $date->format('Y');
            }

            $counts[$key] = ($counts[$key] ?? 0) + 1;
        }

        ksort($counts);

        return response()->json([
            'labels' => array_keys($counts),
            'values' => array_values($counts),
        ]);
    }

    public function create(): View
    {
        return view('admin.admissions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateAdmission($request);

        $validated['school_id'] = $this->schoolId();
        $validated['application_number'] = 'APP-' . now()->format('Y') . '-' . Str::upper(Str::random(6));
        $validated['status'] = 'pending';

        Admission::create($validated);

        return redirect()->route('admin.admissions.index')
            ->with('success', 'Admission application created successfully.');
    }

    public function show(int $admission): View
    {
        $admission = $this->scopedAdmission($admission)->load('student');

        return view('admin.admissions.show', compact('admission'));
    }

    public function edit(int $admission): View
    {
        $admission = $this->scopedAdmission($admission);

        if ($admission->status === 'enrolled') {
            return redirect()->route('admin.admissions.show', $admission)
                ->with('error', 'Enrolled applications cannot be edited here.');
        }

        return view('admin.admissions.edit', compact('admission'));
    }

    public function update(Request $request, int $admission): RedirectResponse
    {
        $admission = $this->scopedAdmission($admission);

        if ($admission->status === 'enrolled') {
            return back()->with('error', 'Enrolled applications cannot be edited.');
        }

        $admission->update($this->validateAdmission($request));

        return redirect()->route('admin.admissions.show', $admission)
            ->with('success', 'Admission application updated successfully.');
    }

    public function updateStatus(Request $request, int $admission): RedirectResponse
    {
        $admission = $this->scopedAdmission($admission);

        if ($admission->status === 'enrolled') {
            return back()->with('error', 'This learner is already enrolled.');
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['pending', 'approved', 'rejected', 'waitlisted'])],
            'remarks' => ['nullable', 'string', 'max:3000'],
        ]);

        $admission->update($validated);

        return back()->with('success', 'Application status updated.');
    }

    public function enroll(int $admission): RedirectResponse
    {
        $admission = $this->scopedAdmission($admission);

        if ($admission->status !== 'approved') {
            return back()->with('error', 'Only approved applications can be enrolled.');
        }

        if ($admission->student_id) {
            return back()->with('error', 'This application is already linked to a student.');
        }

        DB::transaction(function () use ($admission) {
            $student = Student::create([
                'school_id' => $admission->school_id,
                'admission_number' => 'STU-' . now()->format('Y') . '-' . Str::upper(Str::random(6)),
                'first_name' => $admission->first_name,
                'middle_name' => $admission->middle_name,
                'last_name' => $admission->last_name,
                'date_of_birth' => $admission->date_of_birth,
                'gender' => $admission->gender,
                'is_active' => true,
            ]);

            $admission->update([
                'student_id' => $student->id,
                'status' => 'enrolled',
            ]);
        });

        return redirect()->route('admin.admissions.show', $admission)
            ->with('success', 'Learner enrolled and added to the student register.');
    }

    public function destroy(int $admission): RedirectResponse
    {
        $admission = $this->scopedAdmission($admission);

        if ($admission->status === 'enrolled' || $admission->student_id) {
            return back()->with('error', 'Enrolled applications cannot be deleted.');
        }

        $admission->delete();

        return redirect()->route('admin.admissions.index')
            ->with('success', 'Admission application deleted.');
    }

    private function validateAdmission(Request $request): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'middle_name' => ['nullable', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', Rule::in(['Male', 'Female', 'Other'])],
            'grade' => ['required', 'string', 'max:30'],
            'stream' => ['nullable', 'string', 'max:50'],
            'guardian_name' => ['required', 'string', 'max:150'],
            'guardian_phone' => ['required', 'string', 'max:30'],
            'guardian_email' => ['nullable', 'email', 'max:255'],
            'guardian_address' => ['nullable', 'string', 'max:2000'],
            'previous_school' => ['nullable', 'string', 'max:255'],
            'application_date' => ['required', 'date'],
            'remarks' => ['nullable', 'string', 'max:3000'],
        ]);
    }
}
