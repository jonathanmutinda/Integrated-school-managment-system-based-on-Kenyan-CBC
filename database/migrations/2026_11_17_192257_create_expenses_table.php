<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->foreignId('school_id')
                ->constrained('schools')
                ->cascadeOnDelete();

            $table->string('expense_number', 60);

            $table->date('expense_date');

            $table->foreignId('category_account_id')
                ->constrained('chart_of_accounts')
                ->restrictOnDelete();

            $table->foreignId('payment_account_id')
                ->constrained('chart_of_accounts')
                ->restrictOnDelete();

            $table->decimal('amount', 14, 2);

            $table->string('payee', 150)->nullable();

            $table->string('payment_method', 30);

            $table->string('reference', 100)->nullable();

            $table->text('description')->nullable();

            $table->foreignId('journal_entry_id')
                ->nullable()
                ->constrained('journal_entries')
                ->nullOnDelete();

            $table->foreignId('created_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->unique(
                ['school_id', 'expense_number'],
                'expenses_school_number_unique'
            );

            $table->index(['school_id', 'expense_date']);
            $table->index(['school_id', 'category_account_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
