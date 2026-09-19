<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Seed roles and permissions.
     */
    public function run(): void
    {
        // Permissions available in the system
        $permissions = [
            'manage_users',
            'manage_teachers',
            'manage_students',
            'manage_classes',
            'manage_subjects',
            'assign_subjects',
            'enter_marks',
            'view_marks',
            'edit_marks',
            'view_teacher_activities',
            'manage_staff',
            'manage_settings',
        ];

        // Create permissions
        foreach ($permissions as $permission) {
            Permission::firstOrCreate(
                ['name' => $permission],
                [
                    'display_name' => ucwords(
                        str_replace('_', ' ', $permission)
                    ),
                ]
            );
        }

        // Create roles
        $superAdmin = Role::firstOrCreate(
            ['name' => 'super_admin'],
            ['display_name' => 'Super Administrator']
        );

        $admin = Role::firstOrCreate(
            ['name' => 'admin'],
            ['display_name' => 'Administrator']
        );

        $teacher = Role::firstOrCreate(
            ['name' => 'teacher'],
            ['display_name' => 'Teacher']
        );

        $staff = Role::firstOrCreate(
            ['name' => 'staff'],
            ['display_name' => 'Supporting Staff']
        );

        // Super Admin gets all permissions
        $superAdmin->permissions()->sync(
            Permission::pluck('id')
        );

        // Admin permissions
        $admin->permissions()->sync(
            Permission::whereIn('name', [
                'manage_teachers',
                'manage_students',
                'manage_classes',
                'manage_subjects',
                'assign_subjects',
                'view_marks',
                'view_teacher_activities',
                'manage_staff',
            ])->pluck('id')
        );

        // Teacher permissions
        $teacher->permissions()->sync(
            Permission::whereIn('name', [
                'enter_marks',
                'view_marks',
                'edit_marks',
            ])->pluck('id')
        );

        // Supporting staff starts with no permissions.
        // Permissions can be assigned later.
        $staff->permissions()->sync([]);
    }
}