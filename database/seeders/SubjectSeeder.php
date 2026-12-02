<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\School;
use App\Models\Subject;

class SubjectSeeder extends Seeder
{
    public function run(): void
    {
        // Get the first school
        $school = School::first();

        if (!$school) {
            $this->command->error('No school found. Please create a school first.');
            return;
        }

        $subjects = [
            ['name' => 'English', 'code' => 'ENG'],
            ['name' => 'Kiswahili', 'code' => 'KIS'],
            ['name' => 'Mathematics', 'code' => 'MAT'],
            ['name' => 'Integrated Science', 'code' => 'SCI'],
            ['name' => 'Social Studies', 'code' => 'SST'],
            ['name' => 'Religious Education', 'code' => 'CRE'],
            ['name' => 'Agriculture', 'code' => 'AGR'],
            ['name' => 'Creative Arts and Sports', 'code' => 'CAS'],
            ['name' => 'Pre-Technical Studies', 'code' => 'PTS'],
            ['name' => 'Computer Science', 'code' => 'COM'],
            ['name' => 'Business Studies', 'code' => 'BUS'],
        ];

        foreach ($subjects as $subject) {
            Subject::updateOrCreate(
                [
                    'school_id' => $school->id,
                    'code' => $subject['code'],
                ],
                [
                    'name' => $subject['name'],
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('Subjects successfully added.');
    }
}