<?php

use App\Models\AnalyticsEvent;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('analytics_events', function (Blueprint $table) {
            if (!Schema::hasColumn('analytics_events', 'utm_source')) {
                $table->string('utm_source')->nullable()->index()->after('referrer');
            }
            if (!Schema::hasColumn('analytics_events', 'ai_source')) {
                $table->string('ai_source')->nullable()->index()->after('utm_source');
            }
        });

        // Backfill historical pageview rows that already contain utm_source or AI referrer
        DB::table('analytics_events')
            ->where('event_type', 'pageview')
            ->whereNull('ai_source')
            ->orderBy('id')
            ->chunkById(500, function ($rows) {
                foreach ($rows as $row) {
                    $utm = AnalyticsEvent::extractUtmSource($row->page_url);
                    $ai  = AnalyticsEvent::detectAiSource($row->page_url, $row->referrer);
                    if ($utm !== null || $ai !== null) {
                        DB::table('analytics_events')
                            ->where('id', $row->id)
                            ->update([
                                'utm_source' => $utm,
                                'ai_source'  => $ai,
                            ]);
                    }
                }
            });
    }

    public function down(): void
    {
        Schema::table('analytics_events', function (Blueprint $table) {
            if (Schema::hasColumn('analytics_events', 'ai_source')) {
                $table->dropColumn('ai_source');
            }
            if (Schema::hasColumn('analytics_events', 'utm_source')) {
                $table->dropColumn('utm_source');
            }
        });
    }
};
