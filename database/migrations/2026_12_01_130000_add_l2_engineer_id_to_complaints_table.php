<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    // complaints.engineer_id = L1 engineer, complaints.l2_engineer_id = L2 engineer
    public function up(): void
    {
        if (!Schema::hasColumn('complaints', 'l2_engineer_id')) {
            Schema::table('complaints', function (Blueprint $table) {
                $table->unsignedBigInteger('l2_engineer_id')->nullable()->after('engineer_id');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('complaints', 'l2_engineer_id')) {
            Schema::table('complaints', function (Blueprint $table) {
                $table->dropColumn('l2_engineer_id');
            });
        }
    }
};
