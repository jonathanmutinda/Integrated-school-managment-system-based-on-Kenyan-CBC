<?php

namespace Database\Seeders;

use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeeBalancesSeeder extends Seeder
{
    public function run(): void
    {
        $schoolId = 1;

        // Find the two published fee structures.
        $grade2Fees = DB::table('fee_structures')
            ->where('school_id', $schoolId)
            ->where('academic_year', '2027')
            ->where('grade', 'Grade 2')
            ->where('status', 'published')
            ->first();

        $pp2Fees = DB::table('fee_structures')
            ->where('school_id', $schoolId)
            ->where('academic_year', '2027')
            ->where('grade', 'PP2')
            ->where('status', 'published')
            ->first();

        if (!$grade2Fees || !$pp2Fees) {
            $this->command->error(
                'Both published Grade 2 and PP2 fee structures are required.'
            );
            return;
        }

        // Find the matching school classes.
        $grade2Class = DB::table('school_classes')
            ->where('school_id', $schoolId)
            ->where('academic_year', 2027)
            ->where('grade', 'Grade 2')
            ->where('stream', 'A')
            ->first();

        $pp2Class = DB::table('school_classes')
            ->where('school_id', $schoolId)
            ->where('academic_year', 2027)
            ->where('grade', 'PP2')
            ->where('stream', 'A')
            ->first();

        if (!$grade2Class || !$pp2Class) {
            $this->command->error('Required school classes were not found.');
            return;
        }

        // Get eight active learners.
        $students = Student::where('school_id', $schoolId)
            ->where('is_active', true)
            ->orderBy('id')
            ->take(8)
            ->get();

        if ($students->count() < 8) {
            $this->command->error(
                'Eight active learners are required. Found: ' . $students->count()
            );
            return;
        }

        $created = 0;
        $skipped = 0;

        DB::transaction(function () use (
            $students,
            $schoolId,
            $grade2Fees,
            $pp2Fees,
            $grade2Class,
            $pp2Class,
            &$created,
            &$skipped
        ) {
            foreach ($students as $index => $student) {

                // First four learners: Grade 2.
                // Remaining four learners: PP2.
                if ($index < 4) {
                    $feeStructure = $grade2Fees;
                    $schoolClass = $grade2Class;
                } else {
                    $feeStructure = $pp2Fees;
                    $schoolClass = $pp2Class;
                }

                // Avoid duplicate assignments.
                $existing = DB::table('student_fee_assignments')
                    ->where('school_id', $schoolId)
                    ->where('student_id', $student->id)
                    ->where('fee_structure_id', $feeStructure->id)
                    ->exists();

                if ($existing) {
                    $skipped++;
                    continue;
                }

                $totalFee = (float) $feeStructure->total_amount;

                // Payment scenarios: paid, partial and unpaid.
                $position = $index % 4;

                $paidAmount = match ($position) {
                    0, 3 => $totalFee,
                    1 => $totalFee / 2,
                    default => 0,
                };

                $balance = $totalFee - $paidAmount;

                $status = match (true) {
                    $balance <= 0 => 'paid',
                    $paidAmount > 0 => 'partial',
                    default => 'unpaid',
                };

                // Create fee assignment.
                $assignmentId = DB::table('student_fee_assignments')
                    ->insertGetId([
                        'school_id' => $schoolId,
                        'student_id' => $student->id,
                        'fee_structure_id' => $feeStructure->id,
                        'academic_year' => $feeStructure->academic_year,
                        'term' => $feeStructure->term,
                        'total_amount' => $totalFee,
                        'balance_amount' => $balance,
                        'status' => $status,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                // Create payment record where money has been received.
                if ($paidAmount > 0) {
                    DB::table('fee_payments')->insert([
                        'school_id' => $schoolId,
                        'student_id' => $student->id,
                        'student_fee_assignment_id' => $assignmentId,
                        'school_class_id' => $schoolClass->id,
                        'fee_type' => 'Tuition',
                        'amount_due' => $totalFee,
                        'amount_paid' => $paidAmount,
                        'payment_date' => now()->toDateString(),
                        'payment_method' => 'Cash',
                        'transaction_reference' => null,
                        'receipt_number' => 'SEED-FEE-' . $assignmentId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                $created++;
            }
        });

        $this->command->info('Fee balances seeding completed.');
        $this->command->info("Assignments created: {$created}");
        $this->command->info("Existing assignments skipped: {$skipped}");
    }
}
