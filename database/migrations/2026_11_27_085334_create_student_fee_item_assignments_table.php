<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('student_fee_item_assignments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_fee_assignment_id')
                ->constrained('student_fee_assignments')
                ->cascadeOnDelete();

            $table->foreignId('fee_item_id')
                ->constrained('fee_items')
                ->restrictOnDelete();

            $table->decimal('amount_charged', 12, 2)->default(0);
            $table->decimal('amount_paid', 12, 2)->default(0);
            $table->decimal('balance_amount', 12, 2)->default(0);

            $table->timestamps();

            $table->unique(
                ['student_fee_assignment_id', 'fee_item_id'],
                'student_fee_item_assignment_unique'
            );

            $table->index('fee_item_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('student_fee_item_assignments');
    }
};
