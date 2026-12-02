<?php

namespace App\Http\Controllers\Accountant;

use App\Models\ChartOfAccount;
use App\Models\JournalEntry;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Contracts\View\View;
use App\Services\Accountant\JournalPostingService;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Validation\Rule;

class AccountingController extends AccountantController
{


/**
 * Display the create account form.
 */
public function createAccount(): View
{
    $schoolId = $this->schoolId();

    $parentAccounts = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->where('is_control', true)
        ->where('is_active', true)
        ->orderBy('code')
        ->get();

    return $this->render('accountant.accounting.create-account', [
        'parentAccounts' => $parentAccounts,
    ]);
}

/**
 * Save a new chart of accounts entry.
 */
public function storeAccount(Request $request): RedirectResponse
{
    $schoolId = $this->schoolId();

    $validated = $request->validate([
        'code' => [
            'required',
            'string',
            'max:30',
            Rule::unique('chart_of_accounts', 'code')
                ->where('school_id', $schoolId),
        ],

        'name' => [
            'required',
            'string',
            'max:255',
        ],

        'account_type' => [
            'required',
            Rule::in([
                'asset',
                'liability',
                'equity',
                'income',
                'expense',
            ]),
        ],

        'sub_type' => [
            'nullable',
            'string',
            'max:50',
        ],

        'parent_id' => [
            'nullable',
            Rule::exists('chart_of_accounts', 'id')
                ->where('school_id', $schoolId)
                ->where('is_control', true),
        ],

        'description' => [
            'nullable',
            'string',
            'max:1000',
        ],
    ]);

    // A parent must have the same account type.
    if (!empty($validated['parent_id'])) {
        $parent = ChartOfAccount::query()
            ->where('school_id', $schoolId)
            ->findOrFail($validated['parent_id']);

        if ($parent->account_type !== $validated['account_type']) {
            return back()
                ->withInput()
                ->withErrors([
                    'parent_id' => 'The parent account must have the same account type.',
                ]);
        }
    }

    $normalBalance = in_array(
        $validated['account_type'],
        ['asset', 'expense'],
        true
    ) ? 'debit' : 'credit';

    ChartOfAccount::create([
        'school_id' => $schoolId,
        'code' => $validated['code'],
        'name' => $validated['name'],
        'account_type' => $validated['account_type'],
        'sub_type' => $validated['sub_type'] ?? null,
        'normal_balance' => $normalBalance,
        'parent_id' => $validated['parent_id'] ?? null,
        'description' => $validated['description'] ?? null,
        'is_control' => false,
        'allow_manual_entries' => true,
        'is_active' => true,
    ]);

    return redirect()
        ->route('accountant.accounting.chart')
        ->with('success', 'Account created successfully.');
}

    public function chartOfAccounts(Request $request): View
    {
        $schoolId = $this->schoolId();

        $query = ChartOfAccount::query()
            ->where('school_id', $schoolId)
            ->with('parent')
            ->withCount('children');

        if ($request->filled('search')) {
            $search = $request->input('search');

            $query->where(function ($q) use ($search) {
                $q->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type')) {
            $query->where('account_type', $request->input('type'));
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->input('status'));
        }

        $accounts = $query
            ->orderBy('code')
            ->paginate(15)
            ->withQueryString();

        $summary = ChartOfAccount::query()
            ->where('school_id', $schoolId)
            ->selectRaw('account_type, COUNT(*) as total')
            ->groupBy('account_type')
            ->pluck('total', 'account_type');

        return $this->render('accountant.accounting.chart-of-accounts', [
            'accounts' => $accounts,
            'summary' => $summary,
            'totalAccounts' => ChartOfAccount::where('school_id', $schoolId)->count(),
            'activeAccounts' => ChartOfAccount::where('school_id', $schoolId)
                ->where('is_active', true)->count(),
            'inactiveAccounts' => ChartOfAccount::where('school_id', $schoolId)
                ->where('is_active', false)->count(),
        ]);
    }

/**
 * Display the edit account form.
 */
public function editAccount(int $account): View
{
    $schoolId = $this->schoolId();

    $account = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->findOrFail($account);

    $parentAccounts = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->where('account_type', $account->account_type)
        ->where('is_control', true)
        ->where('is_active', true)
        ->where('id', '!=', $account->id)
        ->orderBy('code')
        ->get();

    return $this->render('accountant.accounting.edit-account', [
        'account' => $account,
        'parentAccounts' => $parentAccounts,
    ]);
}

/**
 * Update an existing account.
 */
public function updateAccount(Request $request, int $account): RedirectResponse
{
    $schoolId = $this->schoolId();

    $account = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->findOrFail($account);

    $validated = $request->validate([
        'code' => [
            'required',
            'string',
            'max:30',
            Rule::unique('chart_of_accounts', 'code')
                ->where('school_id', $schoolId)
                ->ignore($account->id),
        ],

        'name' => ['required', 'string', 'max:255'],

        'account_type' => [
            'required',
            Rule::in(['asset', 'liability', 'equity', 'income', 'expense']),
        ],

        'sub_type' => ['nullable', 'string', 'max:50'],

        'parent_id' => [
            'nullable',
            Rule::exists('chart_of_accounts', 'id')
                ->where('school_id', $schoolId)
                ->where('is_control', true),
        ],

        'description' => ['nullable', 'string', 'max:1000'],
    ]);

    if (!empty($validated['parent_id'])) {
        if ((int) $validated['parent_id'] === (int) $account->id) {
            return back()->withInput()->withErrors([
                'parent_id' => 'An account cannot be its own parent.',
            ]);
        }

        $parent = ChartOfAccount::query()
            ->where('school_id', $schoolId)
            ->findOrFail($validated['parent_id']);

        if ($parent->account_type !== $validated['account_type']) {
            return back()->withInput()->withErrors([
                'parent_id' => 'The parent account must have the same account type.',
            ]);
        }
    }

    $hasChildren = $account->children()->exists();
    $hasJournalLines = $account->journalLines()
        ->whereHas('journalEntry', function ($query) {
            $query->where('status', 'posted');
        })
        ->exists();

    if (
        ($hasChildren || $hasJournalLines) &&
        $account->account_type !== $validated['account_type']
    ) {
        return back()->withInput()->withErrors([
            'account_type' => 'The account type cannot be changed because this account has subaccounts or posted transactions.',
        ]);
    }

    $normalBalance = in_array(
        $validated['account_type'],
        ['asset', 'expense'],
        true
    ) ? 'debit' : 'credit';

    $account->update([
        'code' => $validated['code'],
        'name' => $validated['name'],
        'account_type' => $validated['account_type'],
        'sub_type' => $validated['sub_type'] ?? null,
        'normal_balance' => $normalBalance,
        'parent_id' => $validated['parent_id'] ?? null,
        'description' => $validated['description'] ?? null,
    ]);

    return redirect()
        ->route('accountant.accounting.chart')
        ->with('success', 'Account updated successfully.');
}

/**
 * Activate or deactivate an account.
 */
public function toggleAccountStatus(int $account): RedirectResponse
{
    $schoolId = $this->schoolId();

    $account = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->findOrFail($account);

    if ($account->is_active && $account->children()->where('is_active', true)->exists()) {
        return back()->withErrors([
            'account' => 'Deactivate this account’s active subaccounts first.',
        ]);
    }

    $account->update([
        'is_active' => !$account->is_active,
    ]);

    $message = $account->is_active
        ? 'Account activated successfully.'
        : 'Account deactivated successfully.';

    return redirect()
        ->route('accountant.accounting.chart')
        ->with('success', $message);
}
/**
 * Display the create journal entry form.
 */
public function createJournal(): View
{
    $schoolId = $this->schoolId();

    $accounts = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->where('is_active', true)
        ->where('allow_manual_entries', true)
        ->orderBy('code')
        ->get();

    return $this->render('accountant.accounting.create-journal', [
        'accounts' => $accounts,
    ]);
}


/**
 * Save a new journal entry as a draft.
 */
public function storeJournal(Request $request): RedirectResponse
{
    $schoolId = $this->schoolId();

    $validated = $request->validate([
        'entry_date' => [
            'required',
            'date',
        ],

        'reference' => [
            'nullable',
            'string',
            'max:100',
        ],

        'description' => [
            'required',
            'string',
            'max:1000',
        ],

        'lines' => [
            'required',
            'array',
            'min:2',
        ],

        'lines.*.account_id' => [
            'required',
            'integer',
            Rule::exists('chart_of_accounts', 'id')
                ->where('school_id', $schoolId)
                ->where('is_active', true)
                ->where('allow_manual_entries', true),
        ],

        'lines.*.description' => [
            'nullable',
            'string',
            'max:255',
        ],

        'lines.*.debit' => [
            'required',
            'numeric',
            'min:0',
        ],

        'lines.*.credit' => [
            'required',
            'numeric',
            'min:0',
        ],
    ]);

    // Every line must contain either a debit or a credit, not both.
    $totalDebits = 0;
    $totalCredits = 0;

    foreach ($validated['lines'] as $index => $line) {
        $debit = (int) round((float) $line['debit'] * 100);
        $credit = (int) round((float) $line['credit'] * 100);

        if (
            ($debit <= 0 && $credit <= 0) ||
            ($debit > 0 && $credit > 0)
        ) {
            return back()
                ->withInput()
                ->withErrors([
                    "lines.{$index}.debit" =>
                        'Each journal line must have either a debit or a credit amount, but not both.',
                ]);
        }

        $totalDebits += $debit;
        $totalCredits += $credit;
    }

    // The journal must balance before it can be saved.
    if ($totalDebits !== $totalCredits) {
        return back()
            ->withInput()
            ->withErrors([
                'lines' => 'The journal is not balanced. Total debits must equal total credits.',
            ]);
    }

    try {
        $journal = DB::transaction(function () use (
            $validated,
            $schoolId
        ) {
            $journal = JournalEntry::create([
                'school_id' => $schoolId,
                'entry_number' => 'JE-' . now()->format('Ymd') . '-' . Str::upper(Str::random(6)),
                'entry_date' => $validated['entry_date'],
                'reference' => $validated['reference'] ?? null,
                'description' => $validated['description'],
                'status' => 'draft',
                'created_by' => auth()->id(),
            ]);

            $lines = [];

            foreach ($validated['lines'] as $line) {
                $lines[] = [
                    'account_id' => $line['account_id'],
                    'description' => $line['description'] ?? null,
                    'debit' => $line['debit'],
                    'credit' => $line['credit'],
                ];
            }

            $journal->lines()->createMany($lines);

            return $journal;
        });
    } catch (\Illuminate\Database\QueryException $exception) {
        report($exception);

        return back()
            ->withInput()
            ->withErrors([
                'journal' => 'The journal could not be saved. Please try again.',
            ]);
    }

    return redirect()
        ->route('accountant.accounting.journals')
        ->with('success', 'Journal entry ' . $journal->entry_number . ' saved successfully as a draft.');
}


   /**
 * Display journal entries for the current school.
 */
public function journalEntries(Request $request): View
{
    $schoolId = $this->schoolId();

    $query = JournalEntry::query()
        ->where('school_id', $schoolId)
        ->with(['creator', 'poster'])
        ->withCount('lines')
        ->withSum('lines as total_debits', 'debit')
        ->withSum('lines as total_credits', 'credit');

    if ($request->filled('search')) {
        $search = $request->input('search');

        $query->where(function ($q) use ($search) {
            $q->where('entry_number', 'like', "%{$search}%")
                ->orWhere('reference', 'like', "%{$search}%")
                ->orWhere('description', 'like', "%{$search}%");
        });
    }

    if ($request->filled('status')) {
        $query->where('status', $request->input('status'));
    }

    $journals = $query
        ->orderByDesc('entry_date')
        ->orderByDesc('id')
        ->paginate(15)
        ->withQueryString();

    return $this->render('accountant.accounting.journal-entries', [
        'journals' => $journals,
        'totalJournals' => JournalEntry::where('school_id', $schoolId)->count(),
        'draftJournals' => JournalEntry::where('school_id', $schoolId)
            ->where('status', 'draft')
            ->count(),
        'postedJournals' => JournalEntry::where('school_id', $schoolId)
            ->where('status', 'posted')
            ->count(),
    ]);
}

/**
 * Post a draft journal entry.
 */
public function postJournal(
    int $journal,
    JournalPostingService $postingService
): RedirectResponse {
    $schoolId = $this->schoolId();

    $entry = JournalEntry::query()
        ->where('school_id', $schoolId)
        ->findOrFail($journal);

    $postingService->post(
        $entry,
        $schoolId,
        (int) auth()->id()
    );

    return redirect()
        ->route('accountant.accounting.journals')
        ->with(
            'success',
            'Journal entry ' . $entry->entry_number . ' posted successfully.'
        );
}

/**
 * Display a journal entry for review.
 */
public function showJournal(int $journal): View
{
    $schoolId = $this->schoolId();

    $entry = JournalEntry::query()
        ->where('school_id', $schoolId)
        ->with([
            'lines.account',
            'creator',
            'poster',
        ])
        ->findOrFail($journal);

    $totalDebit = $entry->lines->sum(
        fn ($line) => (float) $line->debit
    );

    $totalCredit = $entry->lines->sum(
        fn ($line) => (float) $line->credit
    );

    return view('accountant.accounting.show-journal', [
        'journal' => $entry,
        'totalDebit' => $totalDebit,
        'totalCredit' => $totalCredit,
    ]);
}
   

public function generalLedger(Request $request): View
{
    $schoolId = $this->schoolId();

    $accounts = ChartOfAccount::query()
        ->where('school_id', $schoolId)
        ->where('is_active', true)
        ->orderBy('code')
        ->get();

    // Base query: posted journals belonging to this school.
    $baseQuery = JournalEntry::query()
        ->where('school_id', $schoolId)
        ->where('status', 'posted')
        ->with([
            'lines.account',
            'creator',
            'poster',
        ])
        ->whereHas('lines.account', function ($accountQuery) use ($schoolId) {
            $accountQuery->where('school_id', $schoolId);
        });

    // Apply account filter.
    if ($request->filled('account_id')) {
        $baseQuery->whereHas('lines', function ($lineQuery) use ($request, $schoolId) {
            $lineQuery
                ->where('account_id', $request->integer('account_id'))
                ->whereHas('account', function ($accountQuery) use ($schoolId) {
                    $accountQuery->where('school_id', $schoolId);
                });
        });
    }

    /*
    |--------------------------------------------------------------------------
    | Opening balances
    |--------------------------------------------------------------------------
    */

    $openingTotals = [];

    if ($request->filled('date_from')) {
        $openingJournals = (clone $baseQuery)
            ->whereDate('entry_date', '<', $request->date_from)
            ->orderBy('entry_date')
            ->orderBy('id')
            ->get();

        foreach ($openingJournals as $journal) {
            foreach ($journal->lines as $line) {
                $accountId = $line->account_id;

                if (!isset($openingTotals[$accountId])) {
                    $openingTotals[$accountId] = [
                        'debit' => 0,
                        'credit' => 0,
                        'normal_balance' => strtolower(
                            $line->account->normal_balance ?? 'debit'
                        ),
                        'account_code' => $line->account->code,
                        'account_name' => $line->account->name,
                    ];
                }

                $openingTotals[$accountId]['debit'] += (float) $line->debit;
                $openingTotals[$accountId]['credit'] += (float) $line->credit;
            }
        }
    }

    // Convert opening totals into normal account balances.
    $openingBalances = [];

    foreach ($openingTotals as $accountId => $totals) {
        $balance = $totals['normal_balance'] === 'credit'
            ? $totals['credit'] - $totals['debit']
            : $totals['debit'] - $totals['credit'];

        $openingBalances[$accountId] = [
            'account_code' => $totals['account_code'],
            'account_name' => $totals['account_name'],
            'debit' => $totals['debit'],
            'credit' => $totals['credit'],
            'balance' => $balance,
            'normal_balance' => $totals['normal_balance'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Transactions within selected date range
    |--------------------------------------------------------------------------
    */

    $query = clone $baseQuery;

    if ($request->filled('date_from')) {
        $query->whereDate('entry_date', '>=', $request->date_from);
    }

    if ($request->filled('date_to')) {
        $query->whereDate('entry_date', '<=', $request->date_to);
    }

    $journals = $query
        ->orderBy('entry_date')
        ->orderBy('id')
        ->get();

    $ledgerLines = $journals
        ->flatMap(function ($journal) {
            return $journal->lines->map(function ($line) use ($journal) {
                return [
                    'journal_id' => $journal->id,
                    'entry_number' => $journal->entry_number,
                    'entry_date' => $journal->entry_date,
                    'reference' => $journal->reference,
                    'journal_description' => $journal->description,
                    'account_id' => $line->account_id,
                    'account_code' => $line->account->code,
                    'account_name' => $line->account->name,
                    'normal_balance' => strtolower(
                        $line->account->normal_balance ?? 'debit'
                    ),
                    'description' => $line->description,
                    'debit' => (float) $line->debit,
                    'credit' => (float) $line->credit,
                ];
            });
        })
        ->when($request->filled('account_id'), function ($lines) use ($request) {
            return $lines->where(
                'account_id',
                $request->integer('account_id')
            );
        })
        ->sortBy(function ($line) {
            return $line['account_code'] . '|' .
                $line['entry_date']->format('Y-m-d') . '|' .
                $line['journal_id'];
        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | Running balances using each account's normal balance
    |--------------------------------------------------------------------------
    */

    $runningBalances = [];

    foreach ($openingBalances as $accountId => $opening) {
        $runningBalances[$accountId] = $opening['balance'];
    }

    $ledgerLines = $ledgerLines->map(function ($line) use (&$runningBalances) {
        $accountId = $line['account_id'];

        $runningBalances[$accountId] = ($runningBalances[$accountId] ?? 0)
            + (
                $line['normal_balance'] === 'credit'
                    ? $line['credit'] - $line['debit']
                    : $line['debit'] - $line['credit']
            );

        $line['running_balance'] = $runningBalances[$accountId];

        return $line;
    });

    $totalDebit = $ledgerLines->sum('debit');
    $totalCredit = $ledgerLines->sum('credit');

    return view('accountant.accounting.general-ledger', [
        'accounts' => $accounts,
        'ledgerLines' => $ledgerLines,
        'openingBalances' => $openingBalances,
        'totalDebit' => $totalDebit,
        'totalCredit' => $totalCredit,
        'selectedAccount' => $request->input('account_id'),
        'dateFrom' => $request->input('date_from'),
        'dateTo' => $request->input('date_to'),
    ]);
}


    public function bankReconciliation(): View
    {
        return $this->placeholder(
            'Bank Reconciliation',
            'Match bank and M-Pesa statements to the cash book.',
            'bi-bank'
        );
    }
}
