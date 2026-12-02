<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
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