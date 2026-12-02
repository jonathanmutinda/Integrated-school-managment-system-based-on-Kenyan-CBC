<?php

namespace App\Http\Controllers\Accountant;

use App\Models\ChartOfAccount;
use App\Models\Expense;
use App\Models\JournalEntry;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use App\Services\Accountant\JournalPostingService;

class ExpenseController extends AccountantController
{
    /**
     * Display the record expense form.
     */
    public function create(): View
    {
        $schoolId = auth()->user()->school_id;

        $categories = ChartOfAccount::query()
            ->where('school_id', $schoolId)
            ->where('account_type', 'expense')
            ->where('is_active', true)
            ->where('allow_manual_entries', true)
            ->orderBy('code')
            ->get();

        $paymentAccounts = ChartOfAccount::query()
            ->where('school_id', $schoolId)
            ->where('account_type', 'asset')
            ->where('is_active', true)
            ->where('allow_manual_entries', true)
            ->orderBy('code')
            ->get();

        return view('accountant.expenses.create', compact(
            'categories',
            'paymentAccounts'
        ));
    }

    /**
     * Save an expense and post its accounting journal.
     */
    public function store(
        Request $request,
        JournalPostingService $postingService
    ): RedirectResponse {
        $schoolId = auth()->user()->school_id;
        $userId = auth()->id();

        $validated = $request->validate([
            'expense_date' => [
                'required',
                'date',
                'before_or_equal:today',
            ],

            'category_account_id' => [
                'required',
                'integer',
                Rule::exists('chart_of_accounts', 'id')
                    ->where('school_id', $schoolId)
                    ->where('account_type', 'expense')
                    ->where('is_active', true)
                    ->where('allow_manual_entries', true),
            ],

            'payment_account_id' => [
                'required',
                'integer',
                Rule::exists('chart_of_accounts', 'id')
                    ->where('school_id', $schoolId)
                    ->where('account_type', 'asset')
                    ->where('is_active', true)
                    ->where('allow_manual_entries', true),
            ],

            'amount' => [
                'required',
                'numeric',
                'min:0.01',
                'max:999999999999.99',
            ],

            'payee' => [
                'nullable',
                'string',
                'max:150',
            ],

            'payment_method' => [
                'required',
                Rule::in(['cash', 'bank', 'mpesa']),
            ],

            'reference' => [
                'nullable',
                'string',
                'max:100',
            ],

            'description' => [
                'required',
                'string',
                'max:2000',
            ],
        ]);

        $expense = DB::transaction(function () use (
            $validated,
            $schoolId,
            $userId,
            $postingService
        ) {
            $amount = round((float) $validated['amount'], 2);

            // Generate a unique expense number for this school.
            do {
                $expenseNumber = 'EXP-'
                    . $schoolId . '-'
                    . now()->format('Ymd') . '-'
                    . strtoupper(bin2hex(random_bytes(4)));
            } while (
                Expense::where('school_id', $schoolId)
                    ->where('expense_number', $expenseNumber)
                    ->exists()
            );

            // Generate a unique journal number for this school.
            do {
                $entryNumber = 'JRN-'
                    . $schoolId . '-'
                    . now()->format('Ymd') . '-'
                    . strtoupper(bin2hex(random_bytes(4)));
            } while (
                JournalEntry::where('school_id', $schoolId)
                    ->where('entry_number', $entryNumber)
                    ->exists()
            );

            $category = ChartOfAccount::query()
                ->where('school_id', $schoolId)
                ->where('account_type', 'expense')
                ->where('is_active', true)
                ->where('allow_manual_entries', true)
                ->findOrFail($validated['category_account_id']);

            $paymentAccount = ChartOfAccount::query()
                ->where('school_id', $schoolId)
                ->where('account_type', 'asset')
                ->where('is_active', true)
                ->where('allow_manual_entries', true)
                ->findOrFail($validated['payment_account_id']);

            // Create the draft journal.
            $journal = JournalEntry::create([
                'school_id' => $schoolId,
                'entry_number' => $entryNumber,
                'entry_date' => $validated['expense_date'],
                'reference' => $validated['reference'] ?? $expenseNumber,
                'description' => $validated['description'],
                'status' => 'draft',
                'created_by' => $userId,
            ]);

            // Debit the expense category.
            $journal->lines()->create([
                'account_id' => $category->id,
                'description' => $validated['description'],
                'debit' => $amount,
                'credit' => 0,
            ]);

            // Credit the payment account.
            $journal->lines()->create([
                'account_id' => $paymentAccount->id,
                'description' => $validated['description'],
                'debit' => 0,
                'credit' => $amount,
            ]);

            // Post through the existing accounting service.
            $postingService->post(
                $journal,
                $schoolId,
                $userId
            );

            // Save the expense and its journal reference.
            return Expense::create([
                'school_id' => $schoolId,
                'expense_number' => $expenseNumber,
                'expense_date' => $validated['expense_date'],
                'category_account_id' => $category->id,
                'payment_account_id' => $paymentAccount->id,
                'amount' => $amount,
                'payee' => $validated['payee'] ?? null,
                'payment_method' => $validated['payment_method'],
                'reference' => $validated['reference'] ?? null,
                'description' => $validated['description'],
                'journal_entry_id' => $journal->id,
                'created_by' => $userId,
            ]);
        });

        return redirect()
            ->route('accountant.expenses.history')
            ->with(
                'success',
                'Expense ' . $expense->expense_number . ' recorded and posted successfully.'
            );
    }

    /**
     * Display expense categories.
     */
    public function categories(): View
    {
        $schoolId = auth()->user()->school_id;

        $categories = ChartOfAccount::query()
            ->where('school_id', $schoolId)
            ->where('account_type', 'expense')
            ->where('allow_manual_entries', true)
            ->withCount('journalLines')
            ->orderBy('code')
            ->get();

        return view('accountant.expenses.categories', compact(
            'categories'
        ));
    }

    /**
     * Display expense history.
     */
    public function history(Request $request): View
    {
        $schoolId = auth()->user()->school_id;

        $query = Expense::query()
            ->with([
                'category',
                'paymentAccount',
                'creator',
                'journalEntry',
            ])
            ->where('school_id', $schoolId);

        if ($request->filled('search')) {
            $search = trim($request->search);

            $query->where(function ($builder) use ($search) {
                $builder->where('expense_number', 'like', "%{$search}%")
                    ->orWhere('payee', 'like', "%{$search}%")
                    ->orWhere('reference', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_account_id')) {
            $query->where(
                'category_account_id',
                $request->category_account_id
            );
        }

        if ($request->filled('date_from')) {
            $query->whereDate(
                'expense_date',
                '>=',
                $request->date_from
            );
        }

        if ($request->filled('date_to')) {
            $query->whereDate(
                'expense_date',
                '<=',
                $request->date_to
            );
        }

        $totalExpenses = (clone $query)->sum('amount');
        $expenseCount = (clone $query)->count();

        $expenses = $query
            ->latest('expense_date')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $categories = ChartOfAccount::query()
            ->where('school_id', $schoolId)
            ->where('account_type', 'expense')
            ->where('allow_manual_entries', true)
            ->orderBy('code')
            ->get();

        return view('accountant.expenses.history', compact(
            'expenses',
            'categories',
            'totalExpenses',
            'expenseCount'
        ));
    }
}
