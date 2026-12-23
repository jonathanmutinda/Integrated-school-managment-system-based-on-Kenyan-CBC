<<<<<<< HEAD

<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SuperAdminController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Librarian\DashboardController as LibrarianDashboardController;
use App\Http\Controllers\Accountant\DashboardController as AccountantDashboardController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('login');
});


/*
|--------------------------------------------------------------------------
| Authenticated Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [
        ProfileController::class,
        'edit'
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update'
    ])->name('profile.update');

    Route::delete('/profile', [
        ProfileController::class,
        'destroy'
    ])->name('profile.destroy');


    /*
    |--------------------------------------------------------------------------
    | Main Dashboard Redirect
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', [
        DashboardController::class,
        'redirect'
    ])->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | SUPER ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:super_admin')
        ->prefix('super-admin')
        ->name('super-admin.')
        ->group(function () {

            Route::get('/dashboard', [
                SuperAdminController::class,
                'dashboard'
            ])->name('dashboard');

        });


    /*
    |--------------------------------------------------------------------------
    | ADMIN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:admin')
        ->prefix('admin')
        ->name('admin.')
        ->group(function () {

            Route::get('/dashboard', [
                AdminDashboardController::class,
                'index'
            ])->name('dashboard');

        });


    /*
    |--------------------------------------------------------------------------
    | LIBRARIAN
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:librarian')
        ->prefix('librarian')
        ->name('librarian.')
        ->group(function () {

            Route::get('/dashboard', [
                LibrarianDashboardController::class,
                'index'
            ])->name('dashboard');

        });


    /*
    |--------------------------------------------------------------------------
    | ACCOUNTANT
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:accountant')
        ->prefix('accountant')
        ->name('accountant.')
        ->group(function () {

            Route::get('/dashboard', [
                AccountantDashboardController::class,
                'index'
            ])->name('dashboard');

        });


    /*
    |--------------------------------------------------------------------------
    | STAFF
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:staff')
        ->prefix('staff')
        ->name('staff.')
        ->group(function () {

            Route::get('/dashboard', [
                StaffDashboardController::class,
                'index'
            ])->name('dashboard');

        });

});


    /*
    |--------------------------------------------------------------------------
    | TEACHER
    |--------------------------------------------------------------------------
    */

    Route::middleware('role:teacher')
        ->prefix('teacher')
        ->name('teacher.')
        ->group(function () {

            Route::get('/dashboard', [
                TeacherDashboardController::class,
                'index'
            ])->name('dashboard');

        });

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
require __DIR__.'/admin.php';
require __DIR__.'/Librarian.php';
require __DIR__.'/reception.php';
require __DIR__.'/accountant.php';
=======
<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Teacher\DashboardController as TeacherDashboardController;
use App\Http\Controllers\Staff\DashboardController as StaffDashboardController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin,super_admin'])
            ->prefix('admin')
            ->name('admin.')
            ->group(function () {
    Route::get('/dashboard', [
        AdminDashboardController::class,
        'index'
    ])->name('dashboard');
});
Route::middleware(['auth', 'role:teacher'])
        ->prefix('teacher')
        ->name('teacher.')
      ->group(function () {
    Route::get('/dashboard', [
        TeacherDashboardController::class,
        'index'
    ])->name('dashboard');
});
Route::middleware(['auth', 'role:staff'])
        ->prefix('staff')
        ->name('staff.')
        ->group(function () {
     Route::get('/dashboard', [
        StaffDashboardController::class,
        'index'
    ])->name('dashboard');
});

Route::middleware('auth')->get('/dashboard',[DashboardController::class, 'index']
)->name('dashboard');


require __DIR__.'/auth.php';
>>>>>>> origin/main
