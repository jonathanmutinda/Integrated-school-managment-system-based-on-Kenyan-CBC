<?php
namespace Database\Seeders;

use App\Models\School;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TeacherSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::first();

        if (!$school) {
            $this->command->error('No school found. Create a school first.');
            return;
        }

        // Find subjects belonging to this school.
        $subjects = Subject::where('school_id', $school->id)
            ->where('is_active', true)
            ->get()
            ->keyBy('code');

        $teachers = [
            [
                'employee_number' => 'TCH001',
                'name' => 'John Kamau',
                'email' => 'john.kamau@example.com',
                'phone' => '0712345678',
                'gender' => 'Male',
                'specialization' => 'Mathematics',
                'assigned_class' => 'Grade 7',
                'hire_date' => '2024-01-15',
                'employment_status' => 'active',
                'subjects' => ['MAT', 'SCI'],
            ],
            [
                'employee_number' => 'TCH002',
                'name' => 'Mary Wanjiku',
                'email' => 'mary.wanjiku@example.com',
                'phone' => '0723456789',
                'gender' => 'Female',
                'specialization' => 'Languages',
                'assigned_class' => 'Grade 8',
                'hire_date' => '2023-05-10',
                'employment_status' => 'active',
                'subjects' => ['ENG', 'KIS'],
            ],
            [
                'employee_number' => 'TCH003',
                'name' => 'Peter Otieno',
                'email' => 'peter.otieno@example.com',
                'phone' => '0734567890',
                'gender' => 'Male',
                'specialization' => 'Science',
                'assigned_class' => 'Grade 9',
                'hire_date' => '2022-02-01',
                'employment_status' => 'active',
                'subjects' => ['SCI', 'MAT'],
            ],
            [
                'employee_number' => 'TCH004',
                'name' => 'Grace Achieng',
                'email' => 'grace.achieng@example.com',
                'phone' => '0745678901',
                'gender' => 'Female',
                'specialization' => 'Humanities',
                'assigned_class' => 'Grade 6',
                'hire_date' => '2024-03-20',
                'employment_status' => 'onleave',
                'subjects' => ['SST', 'CRE'],
            ],
        ];

        // Check that every required subject exists before inserting teachers.
        $requiredCodes = collect($teachers)
            ->flatMap(fn ($teacher) => $teacher['subjects'])
            ->unique()
            ->values()
            ->all();

        $missingCodes = array_diff($requiredCodes, $subjects->keys()->all());

        if (!empty($missingCodes)) {
            $this->command->error(
                'Missing subjects: ' . implode(', ', $missingCodes)
            );
            $this->command->error(
                'Run SubjectSeeder first or add these subjects to your school.'
            );
            return;
        }

        DB::transaction(function () use ($teachers, $school, $subjects) {
            foreach ($teachers as $data) {
                // Create or update the teacher's login account.
                $user = User::updateOrCreate(
                    ['email' => $data['email']],
                    [
                        'name' => $data['name'],
                        'school_id' => $school->id,
                        'role' => 'teacher',
                        'password' => 'Password123!',
                        'is_active' => $data['employment_status'] === 'active',
                    ]
                );

                // Create or update the teacher's staff record.
                $teacher = Teacher::updateOrCreate(
                    ['user_id' => $user->id],
                    [
                        'school_id' => $school->id,
                        'employee_number' => $data['employee_number'],
                        'phone' => $data['phone'],
                        'gender' => $data['gender'],
                        'specialization' => $data['specialization'],
                        'assigned_class' => $data['assigned_class'],
                        'hire_date' => $data['hire_date'],
                        'employment_status' => $data['employment_status'],
                    ]
                );

                // Allocate multiple subjects to each teacher.
                $subjectIds = collect($data['subjects'])
                    ->map(fn ($code) => $subjects[$code]->id)
                    ->all();

                $teacher->subjects()->sync($subjectIds);
            }
        });

        $this->command->info('Sample teachers and login accounts added successfully.');
    }
}
