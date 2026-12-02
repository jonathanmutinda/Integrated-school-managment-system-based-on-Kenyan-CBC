<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('fee_structures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();

            $table->string('name');
            $table->string('academic_year');
            $table->string('term');
            $table->string('grade');
            $table->string('stream')->nullable();

            $table->enum('student_category', ['day', 'boarding', 'both'])
                ->default('day');

            $table->decimal('total_amount', 12, 2)->default(0);

            $table->enum('status', ['draft', 'published', 'archived'])
                ->default('draft');

            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->index(['school_id', 'academic_year', 'term', 'grade']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fee_structures');
    }
};