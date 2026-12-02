
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fee_payment_schedules', function (Blueprint $table) {
            $table->string('term', 20)
                ->default('Term 1')
                ->after('fee_structure_id');
        });
    }

    public function down(): void
    {
        Schema::table('fee_payment_schedules', function (Blueprint $table) {
            $table->dropColumn('term');
        });
    }
};
