<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('school_classes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('school_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->unsignedSmallInteger('academic_year');
            $table->string('grade', 30);
            $table->string('stream', 50);

            $table->foreignId('class_teacher_id')
                ->nullable()
                ->constrained('teachers')
                ->nullOnDelete();

            $table->unsignedSmallInteger('capacity')->default(40);
            $table->boolean('is_active')->default(true);

            $table->timestamps();

            $table->unique(
                ['school_id', 'academic_year', 'grade', 'stream'],
                'school_classes_school_year_grade_stream_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('school_classes');
    }
};
