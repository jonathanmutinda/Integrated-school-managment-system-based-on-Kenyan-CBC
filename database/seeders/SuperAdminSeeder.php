<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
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
