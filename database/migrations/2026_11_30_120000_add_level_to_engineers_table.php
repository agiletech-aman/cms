<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('engineers', 'level')) {
            Schema::table('engineers', function (Blueprint $table) {
                $table->string('level', 5)->default('L1')->after('phone');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('engineers', 'level')) {
            Schema::table('engineers', function (Blueprint $table) {
                $table->dropColumn('level');
            });
        }
    }
};
