<?php

namespace Database\Seeders;

use App\Models\School;
use Illuminate\Database\Seeder;

class SchoolSeeder extends Seeder
{
    public function run(): void
    {
        School::updateOrCreate(
            ['code' => 'NSS001'],
            [
                'name' => 'Nairobi Secondary School',
                'email' => 'info@nss.test',
                'phone' => '0700000000',
                'address' => 'Nairobi, Kenya',
                'is_active' => true,
            ]
        );
    }
}