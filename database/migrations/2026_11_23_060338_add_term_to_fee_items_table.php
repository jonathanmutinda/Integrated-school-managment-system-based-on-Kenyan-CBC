<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('fee_items', function (Blueprint $table) {
            $table->string('term', 20)->default('Term 1')->after('fee_structure_id');
        });

        // Preserve the term from existing fee structures
        // when migrating their existing fee items.
        DB::table('fee_items')
            ->join('fee_structures', 'fee_items.fee_structure_id', '=', 'fee_structures.id')
            ->whereIn('fee_structures.term', ['Term 1', 'Term 2', 'Term 3'])
            ->update([
                'fee_items.term' => DB::raw('fee_structures.term'),
            ]);
    }

    public function down(): void
    {
        Schema::table('fee_items', function (Blueprint $table) {
            $table->dropColumn('term');
        });
    }
};
