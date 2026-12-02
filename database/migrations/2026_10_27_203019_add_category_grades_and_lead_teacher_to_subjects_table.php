
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->string('category')->default('core');
            $table->json('grades')->nullable();

            $table->foreignId('lead_teacher_id')
                ->nullable()
                ->constrained('teachers')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('subjects', function (Blueprint $table) {
            $table->dropForeign(['lead_teacher_id']);
            $table->dropColumn([
                'category',
                'grades',
                'lead_teacher_id',
            ]);
        });
    }
};

