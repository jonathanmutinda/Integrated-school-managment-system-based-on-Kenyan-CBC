<?php

use Illuminate\Foundation\Application;
<<<<<<< HEAD
use Illuminate\Support\Facades\Route;
=======
>>>>>>> origin/main
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
<<<<<<< HEAD
   ->withRouting(
    web: __DIR__.'/../routes/web.php',
    then: function () {
        Route::middleware('web')
            ->group(base_path('routes/Teacher.php'));
        Route::middleware('web')
            ->group(base_path('routes/Librarian.php'));

        Route::middleware('web')
            ->group(base_path('routes/admin.php'));
    },
    commands: __DIR__.'/../routes/console.php',
    health: '/up',
    )

    ->withMiddleware(function (Middleware $middleware): void {
=======
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
    })

   ->withMiddleware(function (Middleware $middleware) {
>>>>>>> origin/main
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
<<<<<<< HEAD
    })
    ->create();

   
=======
    })->create();
>>>>>>> origin/main
