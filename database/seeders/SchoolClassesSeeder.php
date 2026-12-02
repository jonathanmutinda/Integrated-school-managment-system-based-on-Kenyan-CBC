<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SchoolClassesSeeder extends Seeder
{
    public function run(): void
    {
        $schoolId = DB::table('schools')->value('id');

        if (!$schoolId) {
            $this->command->error('No school found.');
            return;
        }

        $academicYear = 2026;

        $students = Student::where('school_id', $schoolId)
            ->where('is_active', true)
            ->get();

        // Use existing student grades and streams where available.
        // Otherwise create one sample class: Grade 7, Stream A.
        $classGroups = $students
            ->filter(fn ($student) => $student->grade && $student->stream)
            ->map(fn ($student) => [
                'grade' => $student->grade,
                'stream' => $student->stream,
            ])
            ->unique(fn ($class) => $class['grade'] . '|' . $class['stream'])
            ->values();

        if ($classGroups->isEmpty()) {
            $classGroups->push([
                'grade' => 'Grade 7',
                'stream' => 'A',
            ]);
        }

        DB::transaction(function () use (
            $schoolId,
            $academicYear,
            $classGroups
        ) {
            foreach ($classGroups as $class) {
                DB::table('school_classes')->updateOrInsert(
                    [
                        'school_id' => $schoolId,
                        'academic_year' => $academicYear,
                        'grade' => $class['grade'],
                        'stream' => $class['stream'],
                    ],
                    [
                        'capacity' => 40,
                        'is_active' => true,
                        'updated_at' => now(),
                        'created_at' => now(),
                    ]
                );
            }
        });

        $this->command->info(
            $classGroups->count() . ' school class record(s) created or updated successfully.'
        );
    }
}
