<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Teacher\DashboardController;
use App\Http\Controllers\Teacher\ModuleController;
use App\Http\Controllers\Teacher\EnterMarksController;
use App\Http\Controllers\Teacher\AttendanceController;
use App\Http\Controllers\Teacher\ProfileController;

Route::middleware(['auth', 'role:teacher'])
    ->prefix('teacher')
    ->name('teacher.')
    ->group(function () {

        // Dashboard
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Academic Modules
        Route::get('/subjects', [ModuleController::class, 'subjects'])
            ->name('subjects.index');

        Route::get('/classes', [ModuleController::class, 'classes'])
            ->name('classes.index');

        Route::get('/students', [ModuleController::class, 'students'])
            ->name('students.index');

        // Assessments
        Route::get('/my-assessments', [ModuleController::class, 'assessments'])
            ->name('my-assessments.index');

        Route::get('/history', [ModuleController::class, 'history'])
            ->name('history.index');

        Route::get('/class-performance', [ModuleController::class, 'classPerformance'])
            ->name('class-performance.index');

        Route::get('/student-performance', [ModuleController::class, 'studentPerformance'])
            ->name('student-performance.index');

        Route::get('/cbc-progress', [ModuleController::class, 'cbcProgress'])
            ->name('cbc-progress.index');

        // Timetable
        Route::get('/timetable', [ModuleController::class, 'timetable'])
            ->name('timetable.index');

        // Notifications
        Route::get('/notifications', [ModuleController::class, 'notifications'])
            ->name('notifications.index');

        // Enter Marks
        Route::get('/enter-marks', [EnterMarksController::class, 'index'])
            ->name('enter-marks.index');

        Route::post('/enter-marks', [EnterMarksController::class, 'store'])
            ->name('enter-marks.store');

        // Attendance
        Route::get('/attendance', [AttendanceController::class, 'index'])
            ->name('attendance.index');

        Route::post('/attendance', [AttendanceController::class, 'store'])
            ->name('attendance.store');

        // Profile
        Route::get('/profile', [ProfileController::class, 'index'])
            ->name('profile.index');

        Route::put('/profile', [ProfileController::class, 'update'])
            ->name('profile.update');

    });