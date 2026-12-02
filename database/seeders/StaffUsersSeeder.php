<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class StaffUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Get the school assigned to an administrator.
        $admin = User::where('role', 'admin')
            ->whereNotNull('school_id')
            ->first();

        if (!$admin) {
            throw new \RuntimeException(
                'No administrator with an assigned school was found. Create or assign an administrator first.'
            );
        }

        $schoolId = $admin->school_id;

        // Shared temporary password for testing.
        $password = 'Staff@12345';

        $staffUsers = [
            // Accountant (1)
            [
                'name' => 'John Accountant',
                'email' => 'accountant@school.test',
                'role' => 'accountant',
            ],

            // Librarians (2)
            [
                'name' => 'Mary Librarian',
                'email' => 'librarian1@school.test',
                'role' => 'librarian',
            ],
            [
                'name' => 'Peter Librarian',
                'email' => 'librarian2@school.test',
                'role' => 'librarian',
            ],

            // Receptionists (3)
            [
                'name' => 'Grace Receptionist',
                'email' => 'reception1@school.test',
                'role' => 'receptionist',
            ],
            [
                'name' => 'Jane Receptionist',
                'email' => 'reception2@school.test',
                'role' => 'receptionist',
            ],
            [
                'name' => 'David Receptionist',
                'email' => 'reception3@school.test',
                'role' => 'receptionist',
            ],

            // Other staff (6)
            [
                'name' => 'Samuel Staff',
                'email' => 'staff1@school.test',
                'role' => 'staff',
            ],
            [
                'name' => 'Esther Staff',
                'email' => 'staff2@school.test',
                'role' => 'staff',
            ],
            [
                'name' => 'Michael Staff',
                'email' => 'staff3@school.test',
                'role' => 'staff',
            ],
            [
                'name' => 'Ruth Staff',
                'email' => 'staff4@school.test',
                'role' => 'staff',
            ],
            [
                'name' => 'Daniel Staff',
                'email' => 'staff5@school.test',
                'role' => 'staff',
            ],
            [
                'name' => 'Elizabeth Staff',
                'email' => 'staff6@school.test',
                'role' => 'staff',
            ],
        ];

        foreach ($staffUsers as $staff) {
            User::firstOrCreate(
                ['email' => $staff['email']],
                [
                    'school_id' => $schoolId,
                    'name' => $staff['name'],
                    'role' => $staff['role'],
                    'password' => $password,
                    'is_active' => true,
                ]
            );
        }

        $this->command->info('12 staff accounts have been created or already exist.');
    }
}
