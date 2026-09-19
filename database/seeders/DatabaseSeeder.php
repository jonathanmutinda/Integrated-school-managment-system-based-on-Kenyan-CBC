<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create roles and permissions
        $this->call(RolePermissionSeeder::class);
         $this->call([
                  RolePermissionSeeder::class,
                   SuperAdminSeeder::class,
                     ]);

        // Create the test user
       
    }
}