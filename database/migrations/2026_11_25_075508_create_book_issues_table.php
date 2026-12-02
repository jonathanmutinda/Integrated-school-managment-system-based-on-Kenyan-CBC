<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('book_issues', function (Blueprint $table) {
            $table->id();

            $table->foreignId('school_id')
                ->constrained('schools')
                ->cascadeOnDelete();

            $table->foreignId('book_id')
                ->constrained('books')
                ->restrictOnDelete();

            // A book can be issued to either a student or a teacher.
            $table->foreignId('student_id')
                ->nullable()
                ->constrained('students')
                ->restrictOnDelete();

            $table->foreignId('teacher_id')
                ->nullable()
                ->constrained('teachers')
                ->restrictOnDelete();

            // Staff member who processed the issue.
            $table->foreignId('issued_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->date('issued_at');
            $table->date('due_date');
            $table->date('returned_at')->nullable();

            $table->string('status', 20)->default('issued');

            $table->text('notes')->nullable();

            $table->timestamps();

            $table->index(['school_id', 'status']);
            $table->index(['book_id', 'status']);
            $table->index(['student_id', 'status']);
            $table->index(['teacher_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('book_issues');
    }
};
