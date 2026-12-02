<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\Student;
use Illuminate\Database\Seeder;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first school in the database.
        $school = School::first();

        if (!$school) {
            $this->command->error('No school found. Please create a school first.');
            return;
        }

        $students = [
            [
                'admission_number' => 'STU001',
                'first_name' => 'Brian',
                'middle_name' => 'Kamau',
                'last_name' => 'Mwangi',
                'date_of_birth' => '2012-04-15',
                'gender' => 'Male',
                'is_active' => true,
            ],
            [
                'admission_number' => 'STU002',
                'first_name' => 'Faith',
                'middle_name' => 'Wanjiku',
                'last_name' => 'Njeri',
                'date_of_birth' => '2013-07-20',
                'gender' => 'Female',
                'is_active' => true,
            ],
            [
                'admission_number' => 'STU003',
                'first_name' => 'Kevin',
                'middle_name' => 'Otieno',
                'last_name' => 'Omondi',
                'date_of_birth' => '2011-11-08',
                'gender' => 'Male',
                'is_active' => true,
            ],
            [
                'admission_number' => 'STU004',
                'first_name' => 'Grace',
                'middle_name' => 'Achieng',
                'last_name' => 'Ochieng',
                'date_of_birth' => '2012-09-12',
                'gender' => 'Female',
                'is_active' => true,
            ],
            [
                'admission_number' => 'STU005',
                'first_name' => 'Daniel',
                'middle_name' => 'Maina',
                'last_name' => 'Kiptoo',
                'date_of_birth' => '2010-02-25',
                'gender' => 'Male',
                'is_active' => true,
            ],
            [
                'admission_number' => 'STU006',
                'first_name' => 'Mary',
                'middle_name' => 'Atieno',
                'last_name' => 'Adhiambo',
                'date_of_birth' => '2013-05-18',
                'gender' => 'Female',
                'is_active' => false,
            ],
            [
                'admission_number' => 'STU007',
                'first_name' => 'Samuel',
                'middle_name' => 'Kariuki',
                'last_name' => 'Mutua',
                'date_of_birth' => '2011-08-30',
                'gender' => 'Male',
                'is_active' => true,
            ],
            [
                'admission_number' => 'STU008',
                'first_name' => 'Esther',
                'middle_name' => 'Wambui',
                'last_name' => 'Chebet',
                'date_of_birth' => '2012-12-05',
                'gender' => 'Female',
                'is_active' => true,
            ],
        ];

        foreach ($students as $data) {
            Student::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'admission_number' => $data['admission_number'],
                ],
                $data
            );
        }

        $this->command->info('Sample students added successfully.');
    }
}