<?php
<<<<<<< HEAD
namespace Database\Seeders;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\FeePaymentSeeder;
use Database\Seeders\FeeBalancesSeeder;
use Database\Seeders\LibrarySeeder;
class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

=======

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
>>>>>>> origin/main
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
<<<<<<< HEAD
        // User::factory(10)->create();

         $this->call([
            SchoolSeeder::class,
            SuperAdminSeeder::class,
            AdminSeeder::class,
            SubjectSeeder::class,
            TeacherSeeder::class,
            StaffUsersSeeder::class,
            LibrarySeeder::class,
            ChartOfAccountsSeeder::class,
             FeePaymentSeeder::class,
             FeeBalancesSeeder::class
        ]);
    }
}
=======
        // Create roles and permissions
        $this->call(RolePermissionSeeder::class);
         $this->call([
                  RolePermissionSeeder::class,
                   SuperAdminSeeder::class,
                     ]);

        // Create the test user
       
    }
}
>>>>>>> origin/main
