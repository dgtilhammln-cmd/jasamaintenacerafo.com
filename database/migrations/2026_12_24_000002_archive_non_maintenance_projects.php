<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('projects')) {
            DB::table('projects')
                ->whereRaw("LOWER(TRIM(category)) NOT IN ('maintenance', 'uji lab')")
                ->update(['is_active' => false]);

            DB::table('projects')
                ->whereRaw("LOWER(TRIM(category)) IN ('maintenance', 'uji lab')")
                ->update(['is_active' => true]);

            Cache::forget('sitemap_xml_content');
            Cache::forget('home_projects_preview');
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('projects')) {
            DB::table('projects')->update(['is_active' => true]);
            Cache::forget('sitemap_xml_content');
            Cache::forget('home_projects_preview');
        }
    }
};
