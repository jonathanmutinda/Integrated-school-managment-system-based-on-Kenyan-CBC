<?php

namespace App\Http\Controllers\Shared;

use App\Http\Controllers\Controller;
use App\Models\Admission;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdmissionReportController extends Controller
{
    private function schoolId(): int
    {
        abort_unless(
            auth()->check() && auth()->user()->school_id,
            403,
            'Your account is not linked to a school.'
        );

        return (int) auth()->user()->school_id;
    }

    public function index(Request $request): View
    {
        $schoolId = $this->schoolId();

        // Validate report filters.
        $validated = $request->validate([
            'year' => ['nullable', 'integer', 'min:2000', 'max:2100'],
            'grade' => ['nullable', 'string', 'max:30'],
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $selectedYear = $validated['year'] ?? now()->year;
        $selectedGrade = $validated['grade'] ?? '';
        $fromDate = $validated['from_date'] ?? '';
        $toDate = $validated['to_date'] ?? '';

        // Available years for the year filter.
        $years = Admission::where('school_id', $schoolId)
            ->whereNotNull('application_date')
            ->selectRaw('YEAR(application_date) as year')
            ->distinct()
            ->orderByDesc('year')
            ->pluck('year');

        if (!$years->contains((int) $selectedYear)) {
            $years->push((int) $selectedYear);
            $years = $years->sortDesc()->values();
        }

        // Available grades for this school.
        $grades = Admission::where('school_id', $schoolId)
            ->whereNotNull('grade')
            ->where('grade', '!=', '')
            ->distinct()
            ->orderBy('grade')
            ->pluck('grade');

        // Base report query.
        $baseQuery = Admission::query()
            ->where('school_id', $schoolId)
            ->when($selectedYear, function (Builder $query) use ($selectedYear) {
                $query->whereYear('application_date', $selectedYear);
            })
            ->when($selectedGrade, function (Builder $query) use ($selectedGrade) {
                $query->where('grade', $selectedGrade);
            })
            ->when($fromDate, function (Builder $query) use ($fromDate) {
                $query->whereDate('application_date', '>=', $fromDate);
            })
            ->when($toDate, function (Builder $query) use ($toDate) {
                $query->whereDate('application_date', '<=', $toDate);
            });

        // Monthly admission trend.
        $monthlyRows = (clone $baseQuery)
            ->whereNotNull('application_date')
            ->get(['application_date']);

        $monthlyAdmissions = [];

        foreach ($monthlyRows as $row) {
            $month = $row->application_date->format('M Y');

            $monthlyAdmissions[$month] =
                ($monthlyAdmissions[$month] ?? 0) + 1;
        }

        uksort($monthlyAdmissions, function ($a, $b) {
            return strtotime('01 ' . $a) <=> strtotime('01 ' . $b);
        });

        // Gender distribution.
        $genderRows = (clone $baseQuery)
            ->get(['gender']);

        $genderDistribution = [
            'Male' => 0,
            'Female' => 0,
            'Other' => 0,
            'Not specified' => 0,
        ];

        foreach ($genderRows as $row) {
            $gender = ucfirst(strtolower(trim((string) $row->gender)));

            if (in_array($gender, ['Male', 'Female', 'Other'], true)) {
                $genderDistribution[$gender]++;
            } else {
                $genderDistribution['Not specified']++;
            }
        }

        // Detailed admission register.
        $admissions = (clone $baseQuery)
            ->orderByDesc('application_date')
            ->orderByDesc('id')
            ->paginate(20)
            ->withQueryString();

        // Chart values.
        $monthlyLabels = array_keys($monthlyAdmissions);
        $monthlyValues = array_values($monthlyAdmissions);

        $genderLabels = array_keys($genderDistribution);
        $genderValues = array_values($genderDistribution);

        // Choose the correct dashboard layout.
        $role = auth()->user()->role;

        if ($role === 'admin') {
            $dashboardLayout = 'layouts.adminlte';
        } elseif ($role === 'receptionist') {
            $dashboardLayout = 'reception.layouts.app';
        } else {
            abort(403, 'You are not authorised to view this report.');
        }

        return view('shared.reports.admissions', compact(
            'admissions',
            'years',
            'grades',
            'selectedYear',
            'selectedGrade',
            'fromDate',
            'toDate',
            'monthlyLabels',
            'monthlyValues',
            'genderLabels',
            'genderValues',
            'genderDistribution',
            'dashboardLayout'
        ));
    }
}
