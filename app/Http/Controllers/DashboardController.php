<?php

namespace App\Http\Controllers;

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
