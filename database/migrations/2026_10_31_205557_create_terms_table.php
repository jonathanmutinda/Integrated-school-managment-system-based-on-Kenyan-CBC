<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('terms', function (Blueprint $table) {
            $table->id();

            $table->foreignId('school_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->foreignId('academic_year_id')
                ->constrained('academic_years')
                ->cascadeOnDelete();

            $table->string('name');
            $table->unsignedTinyInteger('term_number');

            $table->date('start_date');
            $table->date('end_date');

            $table->date('mid_term_start')->nullable();
            $table->date('mid_term_end')->nullable();

            $table->text('description')->nullable();

            $table->timestamps();

            $table->unique(
                ['school_id', 'academic_year_id', 'term_number'],
                'terms_school_year_number_unique'
            );

            $table->index(['school_id', 'start_date', 'end_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('terms');
    }
};
