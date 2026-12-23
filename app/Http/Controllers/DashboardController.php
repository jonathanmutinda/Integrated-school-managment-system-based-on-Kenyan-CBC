<?php

namespace App\Http\Controllers;

<<<<<<< HEAD
class DashboardController extends Controller
{
    public function redirect()
    {
        $user = auth()->user();

        return match ($user->role) {

            'super_admin' => redirect()->route('super-admin.dashboard'),

            'admin' => redirect()->route('admin.dashboard'),

            'teacher' => redirect()->route('teacher.dashboard'),

            'librarian' => redirect()->route('librarian.dashboard'),

            'accountant' => redirect()->route('accountant.dashboard'),

            'staff' => redirect()->route('staff.dashboard'),

            default => abort(403),
        };
    }
}
=======
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(): RedirectResponse{
          $user = auth()->user();

            return match ($user->role?->name) {

                 'super_admin' => redirect()->route('admin.dashboard'),

                  'admin' => redirect()->route('admin.dashboard'),

                 'teacher' => redirect()->route('teacher.dashboard'),

                'staff' => redirect()->route('staff.dashboard'),

                 default => abort(403, 'No dashboard assigned to your account.'),
          };
    }
}
>>>>>>> origin/main
