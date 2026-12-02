<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\StudentController;
use App\Http\Controllers\Admin\TeacherController;
use App\Http\Controllers\Admin\SchoolClassController;

use App\Http\Controllers\Admin\AdmissionController;
use App\Http\Controllers\Admin\AcademicYearController;
use App\Http\Controllers\Admin\TermController;
use App\Http\Controllers\Admin\SubjectController;
use App\Http\Controllers\Admin\SchoolUserController;
use App\Http\Controllers\Admin\RolePermissionController;
use App\Http\Controllers\Librarian\LibraryReportController;
use App\Http\Controllers\Accountant\FeeController;
use App\Http\Controllers\Accountant\FeeItemReportController;
use App\Http\Controllers\Accountant\FeeStatementController;
use App\Http\Controllers\Shared\DailyPaymentReportController;
use App\Http\Controllers\Shared\AdmissionReportController;
use App\Http\Controllers\Shared\FeePaymentController as SharedFeePaymentController;

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Students
        |--------------------------------------------------------------------------
        */

        Route::get('students/export', [StudentController::class, 'export'])
            ->name('students.export');

        Route::get('students/import/template', [
            StudentController::class,
            'downloadImportTemplate',
        ])->name('students.import.template');

        Route::get('students/import', [
            StudentController::class,
            'importForm',
        ])->name('students.import');

        Route::post('students/import', [
            StudentController::class,
            'importStudents',
        ])->name('students.import.store');

        Route::resource('students', StudentController::class);

        /*
|--------------------------------------------------------------------------
| School Users
|--------------------------------------------------------------------------
*/

Route::resource('users', SchoolUserController::class)
    ->except(['show']);

Route::patch('users/{user}/status', [
    SchoolUserController::class,
    'updateStatus',
])->name('users.status');


        /*
        |--------------------------------------------------------------------------
        | Teachers
        |--------------------------------------------------------------------------
        */

        Route::resource('teachers', TeacherController::class);


        /*
        |--------------------------------------------------------------------------
        | Academic Management
        |--------------------------------------------------------------------------
        */

        Route::resource('academic-years', AcademicYearController::class);

        Route::resource('terms', TermController::class);

        Route::resource('subjects', SubjectController::class);

        Route::get('users/roles', [RolePermissionController::class, 'index'])
       ->name('users.roles');


        /*
        |--------------------------------------------------------------------------
        | Classes
        |--------------------------------------------------------------------------
        */

        Route::get('classes/export', [
            SchoolClassController::class,
            'export',
        ])->name('classes.export');

        Route::resource('classes', SchoolClassController::class);


        /*
        |--------------------------------------------------------------------------
        | Fee Payments
        |--------------------------------------------------------------------------
        */

      /*
|--------------------------------------------------------------------------
| Fee Payments — Shared Payment Controller
|--------------------------------------------------------------------------
*/

Route::prefix('fee-payments')->name('fee-payments.')->group(function () {

    Route::get('/create', [
        SharedFeePaymentController::class,
        'create'
    ])->name('create');

    Route::post('/', [
        SharedFeePaymentController::class,
        'store'
    ])->name('store');

    Route::get('/search-students', [
        SharedFeePaymentController::class,
        'searchStudents'
    ])->name('search-students');

    Route::get('/students/{student}/assignments', [
        SharedFeePaymentController::class,
        'studentAssignments'
    ])->name('student-assignments');

    Route::get('/{payment}/receipt', [
        SharedFeePaymentController::class,
        'receipt'
    ])->whereNumber('payment')->name('receipt');

    Route::get('/history', [SharedFeePaymentController::class, 'history'])
    ->name('history');

});


        /*
        |--------------------------------------------------------------------------
        | Admissions
        |--------------------------------------------------------------------------
        */

        Route::get('admissions/chart-data', [
            AdmissionController::class,
            'chartData',
        ])->name('admissions.chart-data');

        Route::resource('admissions', AdmissionController::class);

        Route::patch('admissions/{admission}/status', [
            AdmissionController::class,
            'updateStatus',
        ])->name('admissions.status');

        Route::post('admissions/{admission}/enroll', [
            AdmissionController::class,
            'enroll',
        ])->name('admissions.enroll');
       
        Route::get('/admissions', [AdmissionReportController::class, 'index'])
    ->name('admissions');

        Route::resource('terms', TermController::class);

           // Library Reports — shared with Librarian
        Route::prefix('reports')->name('reports.')->group(function () {

            Route::get('/daily-payments', [
    DailyPaymentReportController::class,
    'index'])->name('daily-payments');

            Route::get('/admissions', [AdmissionReportController::class, 'index'])
    ->name('admissions');
            Route::get('/inventory', [LibraryReportController::class, 'inventory'])
                ->name('inventory');

            Route::get('/inventory/pdf', [LibraryReportController::class, 'inventoryPdf'])
                ->name('inventory.pdf');

            Route::get('/inventory/excel', [LibraryReportController::class, 'inventoryExcel'])
                ->name('inventory.excel');

            Route::get('/issued', [LibraryReportController::class, 'issued'])
                ->name('issued');

            Route::get('/returned', [LibraryReportController::class, 'returned'])
                ->name('returned');

            Route::get('/overdue', [LibraryReportController::class, 'overdue'])
                ->name('overdue');

            Route::get('/lost', [LibraryReportController::class, 'lost'])
                ->name('lost');

            Route::get('/borrowing-history', [LibraryReportController::class, 'borrowingHistory'])
                ->name('borrowing-history');
        });

        /*
|--------------------------------------------------------------------------
| Fee Reports
|--------------------------------------------------------------------------
| Read-only fee reports for the Admin dashboard.
| These reuse the Accountant controllers and existing database records.
*/

Route::prefix('fees')
    ->name('fees.')
    ->group(function () {

        // Fee balances and outstanding fees
        Route::get('balances', [FeeController::class, 'balances'])
            ->name('balances');

        Route::get('outstanding', [FeeController::class, 'outstanding'])
            ->name('outstanding');

        // Fee category reports
        Route::get('items/category/{category}/print', [
            FeeItemReportController::class,
            'printCategory'
        ])->name('items.category.print');

        Route::get('items/category/{category}', [
            FeeItemReportController::class,
            'category'
        ])->name('items.category');

        // Individual fee-item reports
        Route::get('items/{feeItem}/print', [
            FeeItemReportController::class,
            'print'
        ])->whereNumber('feeItem')->name('items.print');

        Route::get('items/{feeItem}', [
            FeeItemReportController::class,
            'index'
        ])->whereNumber('feeItem')->name('items.show');

        // Student fee statements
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

    });
   