<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('analytics_events', function (Blueprint $table) {
            if (!Schema::hasColumn('analytics_events', 'page_path')) {
                $table->string('page_path', 500)->nullable()->after('page_url');
            }
            if (!Schema::hasColumn('analytics_events', 'visitor_hash')) {
                $table->string('visitor_hash', 64)->nullable()->after('device_type');
            }
        });

        // Add indexes safely
        try {
            Schema::table('analytics_events', function (Blueprint $table) {
                $table->index('visitor_hash', 'idx_analytics_visitor_hash');
                $table->index('page_path', 'idx_analytics_page_path');
                $table->index(['event_type', 'visitor_hash', 'created_at'], 'idx_analytics_type_visitor_date');
            });
        } catch (\Throwable $e) {
            // Index may already exist if re-run
        }

        // Backfill visitor_hash & page_path for existing rows
        DB::table('analytics_events')
            ->select(['id', 'ip_address', 'user_agent', 'page_url', 'visitor_hash', 'page_path'])
            ->where(function ($q) {
                $q->whereNull('visitor_hash')->orWhereNull('page_path');
            })
            ->orderBy('id')
            ->chunkById(500, function ($rows) {
                foreach ($rows as $row) {
                    $ip = trim((string) ($row->ip_address ?: 'unknown'));
                    $ua = strtolower(substr((string) ($row->user_agent ?? ''), 0, 250));
                    $hash = hash('sha256', $ip . '|' . $ua);

                    $rawPath = parse_url((string) ($row->page_url ?? ''), PHP_URL_PATH);
                    $normPath = '/' . ltrim((string) ($rawPath ?: '/'), '/');
                    if (strlen($normPath) > 1) {
                        $normPath = rtrim($normPath, '/');
                    }
                    $normPath = substr($normPath, 0, 500);

                    DB::table('analytics_events')
                        ->where('id', $row->id)
                        ->update([
                            'visitor_hash' => $row->visitor_hash ?: $hash,
                            'page_path'    => $row->page_path ?: $normPath,
                        ]);
                }
            });
    }

    public function down(): void
    {
        try {
            Schema::table('analytics_events', function (Blueprint $table) {
                $table->dropIndex('idx_analytics_visitor_hash');
                $table->dropIndex('idx_analytics_page_path');
                $table->dropIndex('idx_analytics_type_visitor_date');
            });
        } catch (\Throwable $e) {
        }

        Schema::table('analytics_events', function (Blueprint $table) {
            $cols = array_filter(['visitor_hash', 'page_path'], fn ($c) => Schema::hasColumn('analytics_events', $c));
            if ($cols) {
                $table->dropColumn(array_values($cols));
            }
        });
    }
};
