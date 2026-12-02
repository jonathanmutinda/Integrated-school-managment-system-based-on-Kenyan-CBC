<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fee_payment_schedules', function (Blueprint $table) {
            $table->id();

            $table->foreignId('fee_structure_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->string('name');
            $table->decimal('percentage', 5, 2);
            $table->date('due_date')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_payment_schedules');
    }
};