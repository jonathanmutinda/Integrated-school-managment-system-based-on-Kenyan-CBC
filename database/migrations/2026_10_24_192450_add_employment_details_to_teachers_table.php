
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('teachers', function (Blueprint $table) {
        if (! Schema::hasColumn('teachers', 'gender')) {
            $table->string('gender')->nullable();
        }

        if (! Schema::hasColumn('teachers', 'hire_date')) {
            $table->date('hire_date')->nullable();
        }

        if (! Schema::hasColumn('teachers', 'employment_status')) {
            $table->string('employment_status')->default('active');
        }

        if (! Schema::hasColumn('teachers', 'assigned_class')) {
            $table->string('assigned_class')->nullable();
        }
    });
}

public function down(): void
{
    Schema::table('teachers', function (Blueprint $table) {
        foreach ([
            'gender',
            'hire_date',
            'employment_status',
            'assigned_class',
        ] as $column) {
            if (Schema::hasColumn('teachers', $column)) {
                $table->dropColumn($column);
            }
        }
    });
}
};

