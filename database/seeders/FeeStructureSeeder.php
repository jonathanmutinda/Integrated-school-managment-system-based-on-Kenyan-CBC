<?php

namespace Database\Seeders;

use App\Models\FeeStructure;
use App\Models\FeeItem;
use App\Models\School;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class FeeStructureSeeder extends Seeder
{
    public function run(): void
    {
        $school = School::where('code', 'NSS001')->first();

        if (!$school) {
            throw new \RuntimeException(
                'School NSS001 was not found.'
            );
        }

        $academicYear = 2027;

        $terms = ['Term 1', 'Term 2', 'Term 3'];

        $feeItems = [
            [
                'name' => 'Tuition',
                'amount' => 5000,
            ],
            [
                'name' => 'Transport',
                'amount' => 3000,
            ],
            [
                'name' => 'Remedial',
                'amount' => 8000,
            ],
        ];

        DB::transaction(function () use (
            $school,
            $academicYear,
            $terms,
            $feeItems
        ) {
            for ($grade = 1; $grade <= 10; $grade++) {

                $gradeName = "Grade {$grade}";

                $structure = FeeStructure::where('school_id', $school->id)
                    ->where('academic_year', $academicYear)
                    ->where('grade', $gradeName)
                    ->where('student_category', 'day')
                    ->first();

                if (!$structure) {
                    $structure = new FeeStructure();

                    $structure->school_id = $school->id;
                    $structure->academic_year = $academicYear;
                    $structure->grade = $gradeName;
                    $structure->stream = null;
                    $structure->student_category = 'day';
                }

                $structure->name = "{$gradeName} - {$academicYear} Fee Structure";
                $structure->status = 'published';
                $structure->published_at = now();
                $structure->save();

                foreach ($terms as $term) {
                    foreach ($feeItems as $item) {

                        $feeItem = FeeItem::where(
                            'fee_structure_id',
                            $structure->id
                        )
                            ->where('term', $term)
                            ->where('name', $item['name'])
                            ->first();

                        if (!$feeItem) {
                            $feeItem = new FeeItem();
                            $feeItem->fee_structure_id = $structure->id;
                            $feeItem->term = $term;
                            $feeItem->name = $item['name'];
                        }

                        $feeItem->amount = $item['amount'];
                        $feeItem->is_optional = false;
                        $feeItem->save();
                    }
                }

                $structure->recalculateTotal();

                $this->command->info(
                    "{$gradeName}: KSh "
                    . number_format((float) $structure->total_amount, 2)
                    . " - successfully created/updated"
                );
            }
        });

        $this->command->info(
            'Fee structures for Grades 1–10 completed successfully.'
        );
    }
}
