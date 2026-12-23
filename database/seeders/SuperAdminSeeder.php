<?php

namespace Database\Seeders;

<<<<<<< HEAD
=======
use App\Models\Role;
>>>>>>> origin/main
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
<<<<<<< HEAD
    public function run(): void
    {
       User::updateOrCreate(
        ['email' => 'superadmin@example.com'],
        [
        'name' => 'System Administrator',
        'password' => Hash::make('ChangeThisPassword123!'),
        'school_id' => null,
        'role' => 'super_admin',
        'is_active' => true,
          ]
        );
    }
}
=======
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $role = Role::where('name', 'super_admin')->firstOrFail();
        User::updateOrCreate(
        [
            'email' => 'superadmin@example.com',
        ],
        [
            'name' => 'Super Administrator',
            'password' => Hash::make('ChangeMe123!'),
            'role_id' => $role->id,
        ]
    );
    }
}
>>>>>>> origin/main
