<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('student_fee_assignments', function (Blueprint $table) {
            // Keep a separate index for the school foreign key.
            $table->index(
                'school_id',
                'student_fee_assignments_school_id_index'
            );
        });

        Schema::table('student_fee_assignments', function (Blueprint $table) {
            // Replace the old unique constraint.
            $table->dropUnique('student_fee_assignment_unique');

            $table->unique(
                ['school_id', 'student_id', 'fee_structure_id', 'term'],
                'student_fee_assignment_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::table('student_fee_assignments', function (Blueprint $table) {
            $table->dropUnique('student_fee_assignment_unique');

            $table->unique(
                ['school_id', 'student_id', 'fee_structure_id'],
                'student_fee_assignment_unique'
            );

            $table->dropIndex('student_fee_assignments_school_id_index');
        });
    }
};
