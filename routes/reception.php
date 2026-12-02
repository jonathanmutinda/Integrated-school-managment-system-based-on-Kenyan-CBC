<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Reception\DashboardController;
use App\Http\Controllers\Reception\PageController;
use App\Http\Controllers\Reception\StudentController;

use App\Http\Controllers\Shared\FeePaymentController;

use App\Http\Controllers\Accountant\FeeController;
use App\Http\Controllers\Accountant\FeeItemReportController;
use App\Http\Controllers\Accountant\FeeStatementController;

Route::middleware(['auth', 'role:receptionist'])
    ->prefix('reception')
    ->name('reception.')
    ->group(function () {

        // ==========================================
        // DASHBOARD
        // ==========================================

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // ==========================================
        // STUDENT ADMISSIONS
        // ==========================================

        Route::controller(StudentController::class)
            ->prefix('students')
            ->name('students.')
            ->group(function () {

                Route::get('/', 'index')->name('index');

                Route::get('/create', 'create')->name('create');

                Route::post('/', 'store')->name('store');

                Route::get('/recent', 'recent')->name('recent');

                Route::get('/admissions/records', 'admissionRecords')
                    ->name('admissions.records');
            });


        // ==========================================
        // FEE PAYMENT ENTRY
        // Shared controller for Admin and Reception
        // ==========================================

        Route::prefix('fees')
            ->name('fees.')
            ->controller(FeePaymentController::class)
            ->group(function () {

                Route::get('create', 'create')
                    ->name('create');

                Route::get('history', 'history')
                    ->name('history');

                Route::get('receipts', 'receipts')
                    ->name('receipts');

                Route::get('students/search', 'searchStudents')
                    ->name('students.search');

                Route::get('students/{student}/assignments', 'studentAssignments')
                    ->name('students.assignments');

                Route::post('create', 'store')
                    ->name('store');

                Route::get('receipts/{payment}', 'receipt')
                    ->name('receipt');

                Route::get('receipts/{payment}/print', 'printReceipt')
                    ->name('receipt.print');
            });


        // ==========================================
        // FEE BALANCES AND OUTSTANDING
        // Keep existing Accountant controller
        // ==========================================

        Route::prefix('fees')
            ->name('fees.')
            ->group(function () {

                Route::get('balances', [FeeController::class, 'balances'])
                    ->name('balances');

                Route::get('outstanding', [FeeController::class, 'outstanding'])
                    ->name('outstanding');


                // ==========================================
                // FEE CATEGORY REPORTS
                // ==========================================

                Route::get('items/category/{category}/print', [
                    FeeItemReportController::class,
                    'printCategory'
                ])->name('items.category.print');

                Route::get('items/category/{category}', [
                    FeeItemReportController::class,
                    'category'
                ])->name('items.category');


                // ==========================================
                // INDIVIDUAL FEE ITEM REPORTS
                // ==========================================

                Route::get('items/{feeItem}/print', [
                    FeeItemReportController::class,
                    'print'
                ])->whereNumber('feeItem')->name('items.print');

                Route::get('items/{feeItem}', [
                    FeeItemReportController::class,
                    'index'
                ])->whereNumber('feeItem')->name('items.show');


                // ==========================================
                // STUDENT FEE STATEMENTS
                // ==========================================

                Route::get('statements/{student}/print', [
                    FeeStatementController::class,
                    'print'
                ])->whereNumber('student')->name('statements.print');

                Route::get('statements/{student}', [
                    FeeStatementController::class,
                    'show'
                ])->whereNumber('student')->name('statements.show');

                Route::get('statements', [
                    FeeStatementController::class,
                    'index'
                ])->name('statements');
                
            });


        // ==========================================
        // PLACEHOLDER PAGES
        // ==========================================

        $placeholders = [
            'visitors/create' => ['visitors.create', 'New Visitor', 'VISITOR OPERATIONS'],
            'visitors' => ['visitors.index', 'Visitors', 'VISITOR OPERATIONS'],
            'appointments' => ['appointments.index', 'Appointments', 'VISITOR OPERATIONS'],
            'deliveries' => ['deliveries.index', 'Deliveries', 'VISITOR OPERATIONS'],
            'staff-directory' => ['staff.index', 'Staff Directory', 'VISITOR OPERATIONS'],
            'visitor-analytics' => ['visitors.analytics', 'Visitor Analytics', 'VISITOR OPERATIONS'],
            'settings' => ['settings', 'Reception Settings', 'VISITOR OPERATIONS'],

            'reports/admissions' => ['reports.admissions', 'Admission Reports', 'REPORTS'],
            'reports/fee-collection' => ['reports.fees', 'Fee Collection Reports', 'REPORTS'],
            
            'reports/students' => ['reports.students', 'Student Reports', 'REPORTS'],
            'reports/class-enrolment' => ['reports.enrolment', 'Class Enrolment Reports', 'REPORTS'],

            'directory' => ['directory', 'Student Directory', 'STUDENT SERVICES'],
            'guardians' => ['guardians', 'Parent/Guardian Information', 'STUDENT SERVICES'],
            'students/update' => ['students.update', 'Update Student Details', 'STUDENT SERVICES'],
            'documents' => ['documents', 'Student Documents', 'STUDENT SERVICES'],

            'notifications' => ['notifications', 'Notifications', 'COMMUNICATION'],
            'announcements' => ['announcements', 'Announcements', 'COMMUNICATION'],

            'profile' => ['profile', 'My Profile', 'ACCOUNT'],
            'password' => ['password', 'Change Password', 'ACCOUNT'],
        ];
        Route::get('reports/daily-payments', [
    \App\Http\Controllers\Shared\DailyPaymentReportController::class,
    'index'
])->name('reports.daily');

        foreach ($placeholders as $uri => [$name, $title, $section]) {
            Route::get($uri, [PageController::class, 'show'])
                ->defaults('title', $title)
                ->defaults('section', $section)
                ->name($name);
        }
    });
