<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class RolePermissionController extends Controller
{
    public function index(): View
    {
        $roles = [
            [
                'name' => 'Admin',
                'slug' => 'admin',
                'description' => 'Manages school operations and staff.',
            ],
            [
                'name' => 'Teacher',
                'slug' => 'teacher',
                'description' => 'Manages assigned classes and assessments.',
            ],
            [
                'name' => 'Receptionist',
                'slug' => 'receptionist',
                'description' => 'Manages admissions and fee payments.',
            ],
            [
                'name' => 'Accountant',
                'slug' => 'accountant',
                'description' => 'Manages school finances.',
            ],
            [
                'name' => 'Librarian',
                'slug' => 'librarian',
                'description' => 'Manages library resources.',
            ],
            [
                'name' => 'Staff',
                'slug' => 'staff',
                'description' => 'General school staff access.',
            ],
        ];

        return view('admin.users.roles', compact('roles'));
    }
}