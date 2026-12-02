<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {

        if (! auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();

        if (! $user->is_active) {
            abort(403, 'Your account has been disabled.');
        }

        if (! in_array($user->role, $roles)) {
            abort(403, 'You are not authorized to access this area.');
        }

        return $next($request);
    }
}