<?php

use App\Models\Setting;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Replace 5 corrupted equipment image paths with valid local WebP assets
        if (Schema::hasTable('equipments')) {
            $fixes = [
                'kato-5000-ltr-maintenance-supplies'   => 'images/equipment/machine-Vacumm_Kato.webp',
                'cb-timing-trip-testing-equipment'     => 'images/equipment/machine-28e_CB_Timing_Trip_-_Vanguard.webp',
                'primary-injection-testing-equipment'  => 'images/equipment/machine-29e_Primary_Injection_-_ISA.webp',
                'battery-load-test-testing-equipment'  => 'images/equipment/machine-33e_Battery_Load_Test_-_ISA.webp',
                'dga-kelman-testing-equipment'         => 'images/equipment/machine-37e_DGA_-_Kelman.webp',
            ];

            foreach ($fixes as $slug => $img) {
                DB::table('equipments')
                    ->where('slug', $slug)
                    ->update(['image' => $img, 'updated_at' => now()]);
            }

            Cache::forget('equipment_all');
        }

        // 2. Seed best large-project photos into About Us & Edukasi & Standar Teknis
        if (Schema::hasTable('settings')) {
            Setting::set('about_featured_image', 'pages/home-about-proyek-besar.webp');
            Setting::set('edukasi_center_image', 'images/home-edukasi-proyek-besar.webp');
        }

        Cache::forget('settings_all_array');
    }

    public function down(): void
    {
        // Non-destructive on rollback
    }
};
