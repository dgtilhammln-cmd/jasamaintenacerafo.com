<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EquipmentSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = base_path('equipment_master_list.json');
        if (!file_exists($jsonPath) || !Schema::hasTable('equipments')) {
            return;
        }

        $raw = json_decode(file_get_contents($jsonPath), true);
        if (!is_array($raw)) {
            return;
        }

        $now = now();
        $usedSlugs = [];
        foreach ($raw as $idx => $item) {
            $name = trim((string) ($item['name'] ?? ''));
            if ($name === '') {
                continue;
            }
            $brand = trim((string) ($item['brand'] ?? ''));
            $modelType = trim((string) ($item['model_type'] ?? ''));
            $slug = trim((string) ($item['slug'] ?? ''));
            if ($slug === '') {
                $slug = Str::slug($brand . '-' . $name . '-' . $modelType);
            }
            $base = $slug;
            $n = 1;
            while (isset($usedSlugs[$slug])) {
                $slug = $base . '-' . $n++;
            }
            $usedSlugs[$slug] = true;

            $img = trim((string) ($item['image'] ?? ''));

            DB::table('equipments')->updateOrInsert(
                ['slug' => $slug],
                [
                    'name'               => $name,
                    'brand'              => $brand !== '' ? $brand : null,
                    'model_type'         => $modelType !== '' ? $modelType : null,
                    'category'           => trim((string) ($item['category'] ?? 'Alat Uji')),
                    'specs'              => !empty($item['specs']) ? trim((string) $item['specs']) : null,
                    'description'        => !empty($item['description']) ? trim((string) $item['description']) : null,
                    'image'              => $img !== '' ? $img : null,
                    'calibration_status' => 'Terkalibrasi Berkala',
                    'ownership'          => 'Milik Sendiri (In-House)',
                    'order'              => (int) ($item['order'] ?? ($idx + 1)),
                    'is_active'          => true,
                    'is_featured'        => ($idx < 8),
                    'created_at'         => $now,
                    'updated_at'         => $now,
                ]
            );
        }

        Cache::forget('equipment_all');
    }
}
