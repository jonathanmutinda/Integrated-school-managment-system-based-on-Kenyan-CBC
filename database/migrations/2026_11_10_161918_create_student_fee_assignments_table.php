<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('student_fee_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('fee_structure_id')->constrained()->restrictOnDelete();

            $table->string('academic_year');
            $table->string('term');

            $table->decimal('total_amount', 12, 2);
            $table->decimal('balance_amount', 12, 2);

            $table->string('status')->default('unpaid');
            $table->timestamps();

            $table->unique(
                ['school_id', 'student_id', 'fee_structure_id'],
                'student_fee_assignment_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_fee_assignments');
    }
};