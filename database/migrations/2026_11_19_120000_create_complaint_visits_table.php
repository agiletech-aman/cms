<?php

use Carbon\Carbon;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('complaint_visits')) {
            Schema::create('complaint_visits', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('complaint_id')->index();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->unsignedBigInteger('comment_id')->nullable();
                $table->dateTime('visit_date');
                $table->text('remark')->nullable();
                $table->timestamps();
            });
        }

        // Backfill (only once): existing single visit_date of each complaint becomes its first visit.
        // complaints.visit_date holds mixed formats (Y-m-d H:i:s and d-m-Y H:i:s), so parse in PHP.
        if (DB::table('complaint_visits')->exists()) {
            return;
        }

        $now = Carbon::now();
        DB::table('complaints')->whereNotNull('visit_date')->where('visit_date', '!=', '')
            ->orderBy('id')
            ->chunk(500, function ($rows) use ($now) {
                $insert = [];
                foreach ($rows as $row) {
                    $date = $this->parseDate($row->visit_date);
                    if (!$date) {
                        continue;
                    }
                    $insert[] = [
                        'complaint_id' => $row->id,
                        'user_id'      => $row->status_change_by,
                        'visit_date'   => $date,
                        'created_at'   => $now,
                        'updated_at'   => $now,
                    ];
                }
                if ($insert) {
                    DB::table('complaint_visits')->insert($insert);
                }
            });
    }

    private function parseDate($value): ?string
    {
        foreach (['Y-m-d H:i:s', 'd-m-Y H:i:s', 'Y-m-d H:i', 'd-m-Y H:i', 'Y-m-d', 'd-m-Y'] as $format) {
            try {
                $d = Carbon::createFromFormat($format, trim($value));
                if ($d !== false) {
                    return $d->format('Y-m-d H:i:s');
                }
            } catch (\Throwable $e) {
                // try next format
            }
        }
        try {
            return Carbon::parse($value)->format('Y-m-d H:i:s');
        } catch (\Throwable $e) {
            return null;
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('complaint_visits');
    }
};
