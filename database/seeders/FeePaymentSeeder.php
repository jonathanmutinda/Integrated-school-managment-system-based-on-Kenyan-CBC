<?php

namespace Database\Seeders;

use App\Models\FeePayment;
use App\Models\Student;
use Illuminate\Database\Seeder;

class FeePaymentSeeder extends Seeder
{
    public function run(): void
    {
        // Get existing students from the school.
        $students = Student::query()
            ->where('school_id', 1)
            ->where('is_active', true)
            ->get();

        if ($students->isEmpty()) {
            $this->command->warn('No active students found. Please add students first.');
            return;
        }

        $methods = ['cash', 'mpesa', 'bank', 'cheque'];

        for ($i = 1; $i <= 10; $i++) {
            $student = $students[($i - 1) % $students->count()];

            // Prevent duplicate sample receipts when rerunning.
            $receiptNumber = 'RCT-1-SEED-' . str_pad($i, 3, '0', STR_PAD_LEFT);

            if (FeePayment::where('school_id', 1)
                ->where('receipt_number', $receiptNumber)
                ->exists()) {
                continue;
            }

            FeePayment::create([
                'school_id' => $student->school_id,
                'student_id' => $student->id,
                'student_fee_assignment_id' => null,
                'school_class_id' => null,
                'fee_type' => 'School Fees',
                'amount_due' => 20000,
                'amount_paid' => [5000, 7500, 10000, 12000, 15000][$i % 5],
                'payment_date' => now()->subDays($i - 1)->toDateString(),
                'payment_method' => $methods[($i - 1) % count($methods)],
                'transaction_reference' => 'SEED-TXN-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'receipt_number' => $receiptNumber,
            ]);
        }

        $this->command->info('Sample fee payments seeded successfully.');
    }
}
