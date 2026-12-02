<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Accountant\AccountingController;
use App\Http\Controllers\Accountant\DashboardController;
use App\Http\Controllers\Accountant\ExpenseController;
use App\Http\Controllers\Accountant\FeeController;
use App\Http\Controllers\Accountant\FeeItemReportController;
use App\Http\Controllers\Accountant\FeeStatementController;
use App\Http\Controllers\Accountant\PaymentController;
use App\Http\Controllers\Accountant\ProfileController;
use App\Http\Controllers\Accountant\ReportController;
use App\Http\Controllers\Accountant\StatementController;
use App\Http\Controllers\Accountant\SupplierController;
use App\Http\Controllers\Accountant\SupplierInvoiceController;


Route::middleware(['auth'])
    ->prefix('accountant')
    ->name('accountant.')
    ->group(function () {

        // ==========================================
        // MAIN DASHBOARD
        // ==========================================

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');

        Route::redirect('/dashboard', '/accountant');


        // ==========================================
        // FEE MANAGEMENT
        // ==========================================

        Route::prefix('fees')
            ->name('fees.')
            ->group(function () {

                // ----------------------------------
                // FEE STRUCTURES
                // ----------------------------------

                Route::controller(FeeController::class)
                    ->group(function () {

                        Route::get('structure', 'structure')
                            ->name('structure');

                        Route::get('structure/create', 'create')
                            ->name('structure.create');

                        Route::post('structure', 'store')
                            ->name('structure.store');

                        Route::get('structure/export', 'export')
                            ->name('structure.export');

                        Route::get('structure/{feeStructure}/edit', 'edit')
                            ->name('structure.edit');

                        Route::put('structure/{feeStructure}', 'update')
                            ->name('structure.update');

                        Route::get('structure/{feeStructure}/print', 'print')
                            ->name('structure.print');

                        Route::get('structure/{feeStructure}/assign', 'assignForm')
                            ->name('structure.assign');

                        Route::post('structure/{feeStructure}/assign', 'assign')
                            ->name('structure.assign.store');

                        Route::post('structure/{feeStructure}/duplicate', 'duplicate')
                            ->name('structure.duplicate');

                        Route::post('structure/{feeStructure}/publish', 'publish')
                            ->name('structure.publish');

                        Route::post('structure/{feeStructure}/archive', 'archive')
                            ->name('structure.archive');

                        Route::get('structure/{feeStructure}', 'show')
                            ->name('structure.show');

                        // Fee balances
                        Route::get('balances', 'balances')
                            ->name('balances');
                       

                        // Outstanding fees
                        Route::get('outstanding', 'outstanding')
                            ->name('outstanding');

                        // Payment plans
                        Route::get('payment-plans', 'plans')
                            ->name('plans');
                    });


                // ----------------------------------
                // STUDENT FEE STATEMENTS
                // ----------------------------------

                Route::controller(FeeStatementController::class)
                    ->group(function () {

                        Route::get('statements', 'index')
                            ->name('statements');

                        Route::get('statements/{student}/print', 'print')
                            ->name('statements.print');

                        Route::get('statements/{student}', 'show')
                            ->name('statements.show');
                    });


                // ----------------------------------
                // FEE ITEM AND CATEGORY REPORTS
                // ----------------------------------

                Route::controller(FeeItemReportController::class)
                    ->prefix('items')
                    ->name('items.')
                    ->group(function () {

                        // Category report
                        Route::get('category/{category}', 'category')
                            ->whereIn('category', [
                                'tuition',
                                'transport',
                                'food',
                                'remedial',
                            ])
                            ->name('category');

                        // Print category report
                        Route::get('category/{category}/print', 'printCategory')
                            ->whereIn('category', [
                                'tuition',
                                'transport',
                                'food',
                                'remedial',
                            ])
                            ->name('category.print');

                        // Individual fee item report
                        Route::get('{feeItem}', 'index')
                            ->whereNumber('feeItem')
                            ->name('report');

                        // Print individual fee item report
                        Route::get('{feeItem}/print', 'print')
                            ->whereNumber('feeItem')
                            ->name('print');
                    });

            });


        // ==========================================
        // PAYMENTS
        // ==========================================

        Route::prefix('payments')
            ->name('payments.')
            ->controller(PaymentController::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('record', 'create')
                    ->name('create');

                Route::get('students/search', 'searchStudents')
                    ->name('students.search');

                Route::get('students/{student}/assignments', 'studentAssignments')
                    ->name('students.assignments');

                Route::post('record', 'store')
                    ->name('store');

                Route::get('receipts/{payment}', 'receipt')
                    ->name('receipt');

                Route::get('receipts/{payment}/print', 'printReceipt')
                    ->name('receipt.print');
                
                Route::get('daily-report', [
    \App\Http\Controllers\Shared\DailyPaymentReportController::class,
    'index'
])->name('daily-report');

                Route::get('verification', 'verification')
                    ->name('verification');

                Route::get('receipts', 'receipts')
                    ->name('receipts');

                Route::get('refunds', 'refunds')
                    ->name('refunds');
            });


        // ==========================================
        // FINANCIAL REPORTS
        // ==========================================

        Route::prefix('reports')
            ->name('reports.')
            ->controller(ReportController::class)
            ->group(function () {

                Route::get('income', 'income')
                    ->name('income');

                Route::get('expenditure', 'expenditure')
                    ->name('expenditure');

                Route::get('fee-collection', 'feeCollection')
                    ->name('fee-collection');

                Route::get('summary', 'summary')
                    ->name('summary');
            });


        // ==========================================
        // ACCOUNTING
        // ==========================================

        Route::prefix('accounting')
            ->name('accounting.')
            ->controller(AccountingController::class)
            ->group(function () {

                Route::get('chart-of-accounts', 'chartOfAccounts')
                    ->name('chart');

                Route::get('chart-of-accounts/create', 'createAccount')
                    ->name('chart.create');

                Route::post('chart-of-accounts', 'storeAccount')
                    ->name('chart.store');

                Route::get('chart-of-accounts/{account}/edit', 'editAccount')
                    ->whereNumber('account')
                    ->name('chart.edit');

                Route::put('chart-of-accounts/{account}', 'updateAccount')
                    ->whereNumber('account')
                    ->name('chart.update');

                Route::patch('chart-of-accounts/{account}/status', 'toggleAccountStatus')
                    ->whereNumber('account')
                    ->name('chart.status');

                Route::get('journal-entries', 'journalEntries')
                    ->name('journals');

                Route::get('journal-entries/{journal}', 'showJournal')
                    ->whereNumber('journal')
                    ->name('journals.show');

                Route::get('journal-entries/create', 'createJournal')
                    ->name('journals.create');

                Route::post('journal-entries', 'storeJournal')
                    ->name('journals.store');

                Route::patch('journal-entries/{journal}/post', 'postJournal')
                    ->whereNumber('journal')
                    ->name('journals.post');

                Route::get('general-ledger', 'generalLedger')
                    ->name('ledger');

                Route::get('bank-reconciliation', 'bankReconciliation')
                    ->name('reconciliation');
            });


        // ==========================================
        // FINANCIAL STATEMENTS
        // ==========================================

        Route::prefix('statements')
            ->name('statements.')
            ->controller(StatementController::class)
            ->group(function () {

                Route::get('balance-sheet', 'balanceSheet')
                    ->name('balance-sheet');

                Route::get('income-statement', 'incomeStatement')
                    ->name('income-statement');

                Route::get('cash-flow', 'cashFlow')
                    ->name('cash-flow');

                Route::get('trial-balance', 'trialBalance')
                    ->name('trial-balance');

                Route::get('accounts-receivable', 'receivable')
                    ->name('receivable');

                Route::get('accounts-payable', 'payable')
                    ->name('payable');
            });


        // ==========================================
        // EXPENSE MANAGEMENT
        // ==========================================

        Route::prefix('expenses')
            ->name('expenses.')
            ->controller(ExpenseController::class)
            ->group(function () {

                Route::get('create', 'create')
                    ->name('create');

                Route::post('/', 'store')
                    ->name('store');

                Route::get('categories', 'categories')
                    ->name('categories');

                Route::get('history', 'history')
                    ->name('history');
            });


        // ==========================================
        // SUPPLIER MANAGEMENT
        // ==========================================

        Route::prefix('suppliers')
            ->name('suppliers.')
            ->controller(SupplierController::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('create', 'create')
                    ->name('create');

                Route::post('/', 'store')
                    ->name('store');

                Route::get('{id}/edit', 'edit')
                    ->whereNumber('id')
                    ->name('edit');

                Route::put('{id}', 'update')
                    ->whereNumber('id')
                    ->name('update');

                Route::patch('{id}/status', 'toggleStatus')
                    ->whereNumber('id')
                    ->name('status');
            });


        // ==========================================
        // SUPPLIER INVOICES
        // ==========================================

        Route::prefix('supplier-invoices')
            ->name('supplier-invoices.')
            ->controller(SupplierInvoiceController::class)
            ->group(function () {

                Route::get('/', 'index')
                    ->name('index');

                Route::get('create', 'create')
                    ->name('create');

                Route::post('/', 'store')
                    ->name('store');

                Route::get('{id}', 'show')
                    ->whereNumber('id')
                    ->name('show');
            });


        // ==========================================
        // ACCOUNT PROFILE AND SETTINGS
        // ==========================================

        Route::controller(ProfileController::class)
            ->group(function () {

                Route::get('profile', 'show')
                    ->name('profile');

                Route::get('settings', 'settings')
                    ->name('settings');

                Route::post('logout', 'logout')
                    ->name('logout');
            });

    });
