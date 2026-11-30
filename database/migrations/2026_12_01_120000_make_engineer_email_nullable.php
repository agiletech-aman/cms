<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Email no longer captured for engineers
        DB::statement('ALTER TABLE engineers MODIFY email VARCHAR(255) NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE engineers MODIFY email VARCHAR(255) NOT NULL');
    }
};
