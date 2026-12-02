<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chart_of_accounts', function (Blueprint $table) {
            $table->id();

            // School ownership
            $table->foreignId('school_id')
                ->constrained('schools')
                ->cascadeOnDelete();

            // Account identification
            $table->string('code', 30);
            $table->string('name');

            // asset, liability, equity, income, expense
            $table->string('account_type', 30);

            // Optional grouping, e.g. current_asset, fixed_asset
            $table->string('sub_type', 50)->nullable();

            // debit or credit
            $table->string('normal_balance', 10);

            // Supports parent accounts and subaccounts
            $table->foreignId('parent_id')
                ->nullable()
                ->constrained('chart_of_accounts')
                ->nullOnDelete();

            $table->text('description')->nullable();

            $table->boolean('is_control')->default(false);
            $table->boolean('allow_manual_entries')->default(true);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            // Account codes must be unique within each school
            $table->unique(
                ['school_id', 'code'],
                'chart_accounts_school_code_unique'
            );

            $table->index(['school_id', 'account_type']);
            $table->index(['school_id', 'is_active']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('chart_of_accounts');
    }
};