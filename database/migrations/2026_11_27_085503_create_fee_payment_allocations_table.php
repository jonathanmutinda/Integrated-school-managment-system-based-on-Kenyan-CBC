<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fee_payment_allocations', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fee_payment_id')
                ->constrained('fee_payments')
                ->cascadeOnDelete();

            $table->foreignId('student_fee_item_assignment_id')
                ->constrained('student_fee_item_assignments')
                ->cascadeOnDelete();

            $table->decimal('amount_allocated', 12, 2);

            $table->timestamps();

            $table->unique(
                ['fee_payment_id', 'student_fee_item_assignment_id'],
                'fee_payment_item_allocation_unique'
            );

            $table->index('student_fee_item_assignment_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_payment_allocations');
    }
};
