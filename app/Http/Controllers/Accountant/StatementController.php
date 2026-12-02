<?php

namespace App\Http\Controllers\Accountant;

use Illuminate\Contracts\View\View;
use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatementController extends AccountantController
{
   
public function balanceSheet(Request $request): View
{
    $schoolId = $this->schoolId();

    $asAt = $request->input('as_at', now()->toDateString());

    $accounts = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->where('is_active', true)
        ->orderBy('code')
        ->get();

    $postedJournals = JournalEntry::query()
        ->where('school_id', $schoolId)
        ->where('status', 'posted')
        ->whereDate('entry_date', '<=', $asAt)
        ->with('lines.account')
        ->get();

    $balances = [];

    foreach ($postedJournals as $journal) {
        foreach ($journal->lines as $line) {
            $accountId = $line->account_id;

            if (!isset($balances[$accountId])) {
                $balances[$accountId] = [
                    'debit' => 0,
                    'credit' => 0,
                ];
            }

            $balances[$accountId]['debit'] += (float) $line->debit;
            $balances[$accountId]['credit'] += (float) $line->credit;
        }
    }

    $assets = collect();
    $liabilities = collect();
    $equity = collect();

    foreach ($accounts as $account) {
        $totals = $balances[$account->id] ?? [
            'debit' => 0,
            'credit' => 0,
        ];

        $normalBalance = strtolower($account->normal_balance ?? 'debit');

        $balance = $normalBalance === 'credit'
            ? $totals['credit'] - $totals['debit']
            : $totals['debit'] - $totals['credit'];

        $account->ledger_balance = $balance;
        $account->debit_total = $totals['debit'];
        $account->credit_total = $totals['credit'];

        switch (strtolower($account->account_type)) {
            case 'asset':
                $assets->push($account);
                break;

            case 'liability':
                $liabilities->push($account);
                break;

            case 'equity':
                $equity->push($account);
                break;
        }
    }

    $totalAssets = $assets->sum('ledger_balance');
    $totalLiabilities = $liabilities->sum('ledger_balance');
    $totalEquity = $equity->sum('ledger_balance');

    $totalLiabilitiesAndEquity = $totalLiabilities + $totalEquity;

    return view('accountant.statements.balance-sheet', compact(
        'asAt',
        'assets',
        'liabilities',
        'equity',
        'totalAssets',
        'totalLiabilities',
        'totalEquity',
        'totalLiabilitiesAndEquity'
    ));
}


 
public function incomeStatement(Request $request): View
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

    // Get active income and expense accounts belonging to this school.
    $accounts = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->where('is_active', true)
        ->whereIn('account_type', ['income', 'expense'])
        ->orderBy('code')
        ->get();

    $accountIds = $accounts->pluck('id');

    // Get posted journal activity for the selected reporting period.
    $journalLines = DB::table('journal_entry_lines as lines')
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

    $income = collect();
    $expenses = collect();

    foreach ($accounts as $account) {

        $activity = $journalLines->get($account->id);

        $debit = (float) ($activity->total_debit ?? 0);
        $credit = (float) ($activity->total_credit ?? 0);

        if (strtolower($account->account_type) === 'income') {

            // Income normally has a credit balance.
            $account->statement_amount = round($credit - $debit, 2);

            $income->push($account);

        } elseif (strtolower($account->account_type) === 'expense') {

            // Expenses normally have a debit balance.
            $account->statement_amount = round($debit - $credit, 2);

            $expenses->push($account);
        }
    }

    $totalIncome = round($income->sum('statement_amount'), 2);

    $totalExpenses = round($expenses->sum('statement_amount'), 2);

    $netSurplus = round($totalIncome - $totalExpenses, 2);

    $incomeAccountCount = $income->count();

    $expenseAccountCount = $expenses->count();

    $hasIncomeActivity = $income->contains(
        fn ($account) => abs($account->statement_amount) >= 0.01
    );

    $hasExpenseActivity = $expenses->contains(
        fn ($account) => abs($account->statement_amount) >= 0.01
    );

    $hasTransactions = $hasIncomeActivity || $hasExpenseActivity;

   return view('accountant.statements.income-statement', compact(
    'dateFrom',
    'dateTo',
    'income',
    'expenses',
    'totalIncome',
    'totalExpenses',
    'netSurplus',
    'incomeAccountCount',
    'expenseAccountCount',
    'hasIncomeActivity',
    'hasExpenseActivity',
    'hasTransactions'
));
}
   public function cashFlow(Request $request): View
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

    // Cash and cash-equivalent accounts.
    $cashAccounts = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->where('account_type', 'asset')
        ->whereIn('sub_type', ['cash', 'bank', 'mobile_money'])
        ->orderBy('code')
        ->get();

    $cashAccountIds = $cashAccounts->pluck('id')->all();

    // Include all posted journals up to the report end date.
    $journals = JournalEntry::query()
        ->where('school_id', $schoolId)
        ->where('status', 'posted')
        ->whereDate('entry_date', '<=', $dateTo)
        ->with('lines.account')
        ->orderBy('entry_date')
        ->get();

    $openingCash = 0;

    $activities = [
        'operating' => [],
        'investing' => [],
        'financing' => [],
    ];

    foreach ($journals as $journal) {
        $journalDate = $journal->entry_date->toDateString();

        $cashDebit = 0;
        $cashCredit = 0;

        foreach ($journal->lines as $line) {
            if (
                in_array($line->account_id, $cashAccountIds)
                && $line->account
                && $line->account->school_id == $schoolId
            ) {
                $cashDebit += (float) $line->debit;
                $cashCredit += (float) $line->credit;
            }
        }

        $cashMovement = $cashDebit - $cashCredit;

        // Calculate the cash balance before the reporting period.
        if ($journalDate < $dateFrom) {
            $openingCash += $cashMovement;
            continue;
        }

        if ($journalDate > $dateTo || abs($cashMovement) < 0.01) {
            continue;
        }

        // Identify the non-cash accounts that explain the movement.
        $counterparts = [];
        $totalWeight = 0;

        foreach ($journal->lines as $line) {
            $account = $line->account;

            if (
                !$account
                || $account->school_id != $schoolId
                || in_array($line->account_id, $cashAccountIds)
            ) {
                continue;
            }

            $weight = abs((float) $line->debit - (float) $line->credit);

            if ($weight < 0.01) {
                continue;
            }

            $type = strtolower($account->account_type ?? '');
            $subType = strtolower($account->sub_type ?? '');

            // Classify the cash movement.
            if (
                $type === 'equity'
                || in_array($subType, ['loan', 'long_term_liability'])
            ) {
                $category = 'financing';
            } elseif (
                $subType === 'fixed_asset'
                || $subType === 'non_current_asset'
            ) {
                $category = 'investing';
            } else {
                $category = 'operating';
            }

            $counterparts[] = [
                'account_id' => $account->id,
                'name' => $account->name,
                'category' => $category,
                'weight' => $weight,
            ];

            $totalWeight += $weight;
        }

        // Keep unclassified movements visible rather than losing them.
        if ($totalWeight < 0.01) {
            $counterparts[] = [
                'account_id' => 0,
                'name' => 'Other / Unclassified Cash Movement',
                'category' => 'operating',
                'weight' => 1,
            ];

            $totalWeight = 1;
        }

        // Allocate the journal's net cash movement across its counterparts.
        foreach ($counterparts as $counterpart) {
            $allocatedAmount = abs($cashMovement)
                * ($counterpart['weight'] / $totalWeight);

            $category = $counterpart['category'];
            $accountId = $counterpart['account_id'];

            if (!isset($activities[$category][$accountId])) {
                $activities[$category][$accountId] = [
                    'name' => $counterpart['name'],
                    'inflow' => 0,
                    'outflow' => 0,
                ];
            }

            if ($cashMovement > 0) {
                $activities[$category][$accountId]['inflow'] += $allocatedAmount;
            } else {
                $activities[$category][$accountId]['outflow'] += $allocatedAmount;
            }
        }
    }

    // Convert activity arrays into collections for the Blade view.
    $operatingActivities = collect($activities['operating'])->values();
    $investingActivities = collect($activities['investing'])->values();
    $financingActivities = collect($activities['financing'])->values();

    $operatingInflow = $operatingActivities->sum('inflow');
    $operatingOutflow = $operatingActivities->sum('outflow');
    $netOperatingCash = $operatingInflow - $operatingOutflow;

    $investingInflow = $investingActivities->sum('inflow');
    $investingOutflow = $investingActivities->sum('outflow');
    $netInvestingCash = $investingInflow - $investingOutflow;

    $financingInflow = $financingActivities->sum('inflow');
    $financingOutflow = $financingActivities->sum('outflow');
    $netFinancingCash = $financingInflow - $financingOutflow;

    $netCashChange = $netOperatingCash
        + $netInvestingCash
        + $netFinancingCash;

    $closingCash = $openingCash + $netCashChange;

    return view('accountant.statements.cash-flow', compact(
        'dateFrom',
        'dateTo',
        'cashAccounts',
        'openingCash',
        'operatingActivities',
        'investingActivities',
        'financingActivities',
        'operatingInflow',
        'operatingOutflow',
        'netOperatingCash',
        'investingInflow',
        'investingOutflow',
        'netInvestingCash',
        'financingInflow',
        'financingOutflow',
        'netFinancingCash',
        'netCashChange',
        'closingCash'
    ));
}

public function trialBalance(Request $request): View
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

    // Include all accounts so historical balances are not omitted.
    $accounts = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->orderBy('code')
        ->get();

    $journals = JournalEntry::query()
        ->where('school_id', $schoolId)
        ->where('status', 'posted')
        ->whereDate('entry_date', '<=', $dateTo)
        ->with('lines.account')
        ->orderBy('entry_date')
        ->get();

    $accountTotals = [];

    foreach ($accounts as $account) {
        $accountTotals[$account->id] = [
            'opening_debit' => 0,
            'opening_credit' => 0,
            'period_debit' => 0,
            'period_credit' => 0,
        ];
    }

    foreach ($journals as $journal) {
        $entryDate = $journal->entry_date->toDateString();

        foreach ($journal->lines as $line) {
            $account = $line->account;

            if (
                !$account
                || $account->school_id != $schoolId
                || !isset($accountTotals[$account->id])
            ) {
                continue;
            }

            $debit = (float) $line->debit;
            $credit = (float) $line->credit;

            if ($entryDate < $dateFrom) {
                $accountTotals[$account->id]['opening_debit'] += $debit;
                $accountTotals[$account->id]['opening_credit'] += $credit;
            } else {
                $accountTotals[$account->id]['period_debit'] += $debit;
                $accountTotals[$account->id]['period_credit'] += $credit;
            }
        }
    }

    $trialBalance = collect();

    foreach ($accounts as $account) {
        $totals = $accountTotals[$account->id];

        // Opening balance: debit minus credit.
        $openingNet = $totals['opening_debit']
            - $totals['opening_credit'];

        $openingDebit = max($openingNet, 0);
        $openingCredit = max(-$openingNet, 0);

        // Closing balance includes the period's movements.
        $closingNet = $openingNet
            + $totals['period_debit']
            - $totals['period_credit'];

        $closingDebit = max($closingNet, 0);
        $closingCredit = max(-$closingNet, 0);

        $account->opening_debit = $openingDebit;
        $account->opening_credit = $openingCredit;
        $account->period_debit = $totals['period_debit'];
        $account->period_credit = $totals['period_credit'];
        $account->closing_debit = $closingDebit;
        $account->closing_credit = $closingCredit;

        $trialBalance->push($account);
    }

    $totalOpeningDebit = $trialBalance->sum('opening_debit');
    $totalOpeningCredit = $trialBalance->sum('opening_credit');

    $totalPeriodDebit = $trialBalance->sum('period_debit');
    $totalPeriodCredit = $trialBalance->sum('period_credit');

    $totalClosingDebit = $trialBalance->sum('closing_debit');
    $totalClosingCredit = $trialBalance->sum('closing_credit');

    $difference = $totalClosingDebit - $totalClosingCredit;

    $isBalanced = abs($difference) < 0.01;

    return view('accountant.statements.trial-balance', compact(
        'dateFrom',
        'dateTo',
        'trialBalance',
        'totalOpeningDebit',
        'totalOpeningCredit',
        'totalPeriodDebit',
        'totalPeriodCredit',
        'totalClosingDebit',
        'totalClosingCredit',
        'difference',
        'isBalanced'
    ));
}


    
public function receivable(Request $request): View
{
    $schoolId = $this->schoolId();

    $search = trim($request->input('search', ''));

    $query = DB::table('student_fee_assignments as assignments')
        ->join('students', function ($join) {
            $join->on('assignments.student_id', '=', 'students.id')
                 ->on('assignments.school_id', '=', 'students.school_id');
        })
        ->where('assignments.school_id', $schoolId)
        ->select(
            'assignments.id',
            'assignments.student_id',
            'assignments.fee_structure_id',
            'assignments.academic_year',
            'assignments.term',
            'assignments.total_amount',
            'assignments.balance_amount',
            'assignments.status',
            'students.admission_number',
            'students.first_name',
            'students.middle_name',
            'students.last_name',
            'students.grade',
            'students.stream'
        );

    if ($search !== '') {
        $query->where(function ($q) use ($search) {
            $q->where('students.admission_number', 'like', "%{$search}%")
              ->orWhere('students.first_name', 'like', "%{$search}%")
              ->orWhere('students.middle_name', 'like', "%{$search}%")
              ->orWhere('students.last_name', 'like', "%{$search}%");
        });
    }

    $assignments = $query
        ->orderBy('students.admission_number')
        ->orderBy('assignments.academic_year')
        ->orderBy('assignments.term')
        ->get();

    $totalAssigned = (float) $assignments->sum('total_amount');

    $totalOutstanding = (float) $assignments->sum('balance_amount');

    $totalPaid = $totalAssigned - $totalOutstanding;

    $studentCount = $assignments
        ->pluck('student_id')
        ->unique()
        ->count();

    return view('accountant.statements.receivable', compact(
        'assignments',
        'search',
        'totalAssigned',
        'totalPaid',
        'totalOutstanding',
        'studentCount'
    ));
}


    public function payable(): View
    {
        return $this->placeholder('Accounts Payable', 'Money the school owes suppliers.', 'bi-receipt');
    }
}
