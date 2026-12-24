<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('quarterly_visits', function (Blueprint $table) {
            $table->string('phase')->default('Phase 1')->after('end_date');
        });

        // Existing records belong to Phase 1
        DB::table('quarterly_visits')->whereNull('phase')->orWhere('phase', '')->update(['phase' => 'Phase 1']);
    }

    public function down(): void
    {
        Schema::table('quarterly_visits', function (Blueprint $table) {
            $table->dropColumn('phase');
        });
    }
};
