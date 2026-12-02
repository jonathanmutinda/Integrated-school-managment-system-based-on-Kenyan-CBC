<?php

namespace App\Http\Controllers\Accountant;

use App\Models\ChartOfAccount;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;



class ReportController extends AccountantController
{
    public function income(): View
    {
        return $this->placeholder(
            'Income Reports',
            'Income by votehead, term and period.',
            'bi-file-earmark-bar-graph'
        );
    }

    public function expenditure(Request $request): View
    {
        $schoolId = $this->schoolId();

        $validated = $request->validate([
            'date_from' => ['nullable', 'date'],
            'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
        ]);

        $dateFrom = $validated['date_from']
            ?? now()->startOfMonth()->toDateString();

        $dateTo = $validated['date_to']
            ?? now()->toDateString();

        $expenses = ChartOfAccount::query()
            ->where('school_id', $schoolId)
            ->where('is_active', true)
            ->where('account_type', 'expense')
            ->orderBy('code')
            ->get();

        $expenseIds = $expenses->pluck('id');

        $journalLines = DB::table('journal_entry_lines as lines')
            ->join(
                'journal_entries as journals',
                'journals.id',
                '=',
                'lines.journal_entry_id'
            )
            ->where('journals.school_id', $schoolId)
            ->where('journals.status', 'posted')
            ->whereIn('lines.account_id', $expenseIds)
            ->whereDate('journals.entry_date', '>=', $dateFrom)
            ->whereDate('journals.entry_date', '<=', $dateTo)
            ->select(
                'lines.account_id',
                DB::raw('SUM(lines.debit) as total_debit'),
                DB::raw('SUM(lines.credit) as total_credit')
            )
            ->groupBy('lines.account_id')
            ->get()
            ->keyBy('account_id');

        foreach ($expenses as $account) {
            $activity = $journalLines->get($account->id);

            $debit = (float) ($activity->total_debit ?? 0);
            $credit = (float) ($activity->total_credit ?? 0);

            $account->statement_amount = round(
                $debit - $credit,
                2
            );
        }

        $totalExpenditure = round(
            $expenses->sum('statement_amount'),
            2
        );

        $expenseAccountCount = $expenses->count();

        $hasExpenseActivity = $expenses->contains(
            fn ($account) => abs($account->statement_amount) >= 0.01
        );

        return view('accountant.reports.expenditure', compact(
            'dateFrom',
            'dateTo',
            'expenses',
            'totalExpenditure',
            'expenseAccountCount',
            'hasExpenseActivity'
        ));
    }

   
public function feeCollection(Request $request): View
{
    $schoolId = $this->schoolId();

    $validated = $request->validate([
        'academic_year' => ['nullable', 'string', 'max:20'],
        'term' => ['nullable', 'string', 'max:50'],
    ]);

    $academicYear = $validated['academic_year'] ?? '';
    $term = $validated['term'] ?? '';

    $baseQuery = DB::table('student_fee_assignments as assignments')
        ->join('students', function ($join) {
            $join->on('assignments.student_id', '=', 'students.id')
                ->on('assignments.school_id', '=', 'students.school_id');
        })
        ->where('assignments.school_id', $schoolId);

    if ($academicYear !== '') {
        $baseQuery->where('assignments.academic_year', $academicYear);
    }

    if ($term !== '') {
        $baseQuery->where('assignments.term', $term);
    }

    $totals = (clone $baseQuery)
        ->selectRaw('
            COALESCE(SUM(assignments.total_amount), 0) as total_billed,
            COALESCE(SUM(assignments.total_amount - assignments.balance_amount), 0) as total_collected,
            COALESCE(SUM(assignments.balance_amount), 0) as total_outstanding,
            COUNT(DISTINCT assignments.student_id) as student_count
        ')
        ->first();

    $collections = (clone $baseQuery)
        ->selectRaw("
            assignments.academic_year,
            assignments.term,
            COALESCE(students.grade, 'Unassigned') as grade,
            COALESCE(students.stream, 'Unassigned') as stream,
            SUM(assignments.total_amount) as total_billed,
            SUM(assignments.total_amount - assignments.balance_amount) as total_collected,
            SUM(assignments.balance_amount) as total_outstanding,
            COUNT(DISTINCT assignments.student_id) as student_count
        ")
        ->groupBy(
            'assignments.academic_year',
            'assignments.term',
            'students.grade',
            'students.stream'
        )
        ->orderBy('assignments.academic_year')
        ->orderBy('assignments.term')
        ->orderBy('students.grade')
        ->orderBy('students.stream')
        ->get();

    $academicYears = DB::table('student_fee_assignments')
        ->where('school_id', $schoolId)
        ->whereNotNull('academic_year')
        ->distinct()
        ->orderByDesc('academic_year')
        ->pluck('academic_year');

    $terms = DB::table('student_fee_assignments')
        ->where('school_id', $schoolId)
        ->whereNotNull('term')
        ->distinct()
        ->orderBy('term')
        ->pluck('term');

    $totalBilled = (float) $totals->total_billed;
    $totalCollected = (float) $totals->total_collected;
    $totalOutstanding = (float) $totals->total_outstanding;
    $studentCount = (int) $totals->student_count;

    $collectionRate = $totalBilled > 0
        ? round(($totalCollected / $totalBilled) * 100, 2)
        : 0;

    return view('accountant.reports.fee-collection', compact(
        'collections',
        'academicYear',
        'term',
        'academicYears',
        'terms',
        'totalBilled',
        'totalCollected',
        'totalOutstanding',
        'studentCount',
        'collectionRate'
    ));
}


   
public function summary(Request $request): View
{
    $schoolId = $this->schoolId();

    $validated = $request->validate([
        'date_from' => ['nullable', 'date'],
        'date_to' => ['nullable', 'date', 'after_or_equal:date_from'],
    ]);

    $dateFrom = $validated['date_from']
        ?? now()->startOfMonth()->toDateString();

    $dateTo = $validated['date_to']
        ?? now()->toDateString();

    $accounts = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->where('is_active', true)
        ->get();

    $accountIds = $accounts->pluck('id');

    // Income and expenditure for the selected period.
    $periodLines = DB::table('journal_entry_lines as lines')
        ->join('journal_entries as journals', 'journals.id', '=', 'lines.journal_entry_id')
        ->where('journals.school_id', $schoolId)
        ->where('journals.status', 'posted')
        ->whereIn('lines.account_id', $accountIds)
        ->whereDate('journals.entry_date', '>=', $dateFrom)
        ->whereDate('journals.entry_date', '<=', $dateTo)
        ->select(
            'lines.account_id',
            DB::raw('SUM(lines.debit) as total_debit'),
            DB::raw('SUM(lines.credit) as total_credit')
        )
        ->groupBy('lines.account_id')
        ->get()
        ->keyBy('account_id');

    $totalIncome = 0;
    $totalExpenses = 0;

    foreach ($accounts as $account) {
        $activity = $periodLines->get($account->id);

        $debit = (float) ($activity->total_debit ?? 0);
        $credit = (float) ($activity->total_credit ?? 0);

        if (strtolower($account->account_type) === 'income') {
            $totalIncome += $credit - $debit;
        }

        if (strtolower($account->account_type) === 'expense') {
            $totalExpenses += $debit - $credit;
        }
    }

    $totalIncome = round($totalIncome, 2);
    $totalExpenses = round($totalExpenses, 2);
    $netSurplus = round($totalIncome - $totalExpenses, 2);

    // Assets, liabilities and equity up to the reporting end date.
    $positionLines = DB::table('journal_entry_lines as lines')
        ->join('journal_entries as journals', 'journals.id', '=', 'lines.journal_entry_id')
        ->where('journals.school_id', $schoolId)
        ->where('journals.status', 'posted')
        ->whereIn('lines.account_id', $accountIds)
        ->whereDate('journals.entry_date', '<=', $dateTo)
        ->select(
            'lines.account_id',
            DB::raw('SUM(lines.debit) as total_debit'),
            DB::raw('SUM(lines.credit) as total_credit')
        )
        ->groupBy('lines.account_id')
        ->get()
        ->keyBy('account_id');

    $totalAssets = 0;
    $totalLiabilities = 0;
    $totalEquity = 0;

    foreach ($accounts as $account) {
        $type = strtolower($account->account_type);

        if (!in_array($type, ['asset', 'liability', 'equity'])) {
            continue;
        }

        $activity = $positionLines->get($account->id);

        $debit = (float) ($activity->total_debit ?? 0);
        $credit = (float) ($activity->total_credit ?? 0);

        $normalBalance = strtolower($account->normal_balance ?? 'debit');

        $balance = $normalBalance === 'credit'
            ? $credit - $debit
            : $debit - $credit;

        if ($type === 'asset') {
            $totalAssets += $balance;
        } elseif ($type === 'liability') {
            $totalLiabilities += $balance;
        } elseif ($type === 'equity') {
            $totalEquity += $balance;
        }
    }

    $totalAssets = round($totalAssets, 2);
    $totalLiabilities = round($totalLiabilities, 2);
    $totalEquity = round($totalEquity, 2);

    $totalLiabilitiesAndEquity = round(
        $totalLiabilities + $totalEquity,
        2
    );

    return view('accountant.reports.summary', compact(
        'dateFrom',
        'dateTo',
        'totalIncome',
        'totalExpenses',
        'netSurplus',
        'totalAssets',
        'totalLiabilities',
        'totalEquity',
        'totalLiabilitiesAndEquity'
    ));
}

}
