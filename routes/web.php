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
