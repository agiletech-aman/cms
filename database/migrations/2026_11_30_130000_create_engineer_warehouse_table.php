<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('engineer_warehouse')) {
            Schema::create('engineer_warehouse', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('engineer_id');
                $table->unsignedBigInteger('user_id'); // warehouse (WarehouseManager user)
                $table->unique(['engineer_id', 'user_id']);
                $table->index('user_id');
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('engineer_warehouse');
    }
};
