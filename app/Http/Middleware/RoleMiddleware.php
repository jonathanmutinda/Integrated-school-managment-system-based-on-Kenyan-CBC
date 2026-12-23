<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
<<<<<<< HEAD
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
=======
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
       $user = $request->user();

        if (!$user) {
        return redirect()->route('login');
          }

         if (!$user->hasAnyRole($roles)) {
        abort(403, 'You are not authorized to access this page.');
           }

           return $next($request)
    }
}
>>>>>>> origin/main
