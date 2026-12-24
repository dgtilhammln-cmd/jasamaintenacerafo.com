<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('settings')) {
            Setting::set('hero_model2_slide_1', 'pages/hero-slide-proyek-1.webp');
            Setting::set('hero_model2_slide_2', 'pages/hero-slide-proyek-2.webp');
            Setting::set('hero_featured_image', 'pages/hero-slide-proyek-1.webp');
            Setting::set('hero_bg_image_1', 'pages/hero-slide-proyek-2.webp');
        }

        Cache::forget('settings_all_array');
    }

    public function down(): void
    {
        // Non-destructive on rollback
    }
};
