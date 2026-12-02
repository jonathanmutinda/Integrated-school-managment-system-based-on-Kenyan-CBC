<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('school_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->nullable()->unique()->constrained('students')->nullOnDelete();

            $table->string('application_number')->unique();
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('last_name');
            $table->date('date_of_birth')->nullable();
            $table->string('gender', 20)->nullable();

            $table->string('grade', 30);
            $table->string('stream', 50)->nullable();

            $table->string('guardian_name');
            $table->string('guardian_phone', 30);
            $table->string('guardian_email')->nullable();
            $table->text('guardian_address')->nullable();

            $table->string('previous_school')->nullable();
            $table->date('application_date');
            $table->string('status', 30)->default('pending');
            $table->text('remarks')->nullable();

            $table->timestamps();

            $table->index(['school_id', 'status']);
            $table->index(['school_id', 'application_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
