<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('payment_plan_installments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('payment_plan_id')
                ->constrained('payment_plans')
                ->cascadeOnDelete();

            $table->unsignedInteger('installment_number');

            $table->date('due_date');

            $table->decimal('amount_due', 12, 2);

            $table->decimal('amount_paid', 12, 2)->default(0);

            $table->enum('status', [
                'pending',
                'partial',
                'paid',
                'overdue',
            ])->default('pending');

            $table->dateTime('paid_at')->nullable();

            $table->timestamps();

           $table->unique(
    ['payment_plan_id', 'installment_number'],
    'plan_installment_unique'
);
            $table->index(['due_date', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payment_plan_installments');
    }
};
