<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::where('code', 'NSS001')->firstOrFail();

        User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'School Administrator',
                'password' => Hash::make('AdminPassword123!'),
                'school_id' => $school->id,
                'role' => 'admin',
                'is_active' => true,
            ]
        );
    }
}