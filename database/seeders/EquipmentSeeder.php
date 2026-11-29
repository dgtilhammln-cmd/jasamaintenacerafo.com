<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EquipmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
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
        foreach ($raw as $idx => $item) {
            $brand = $item['brand'] ?? '';
            $name = $item['name'] ?? '';
            $modelType = $item['model_type'] ?? '';
            $slug = Str::slug($brand . '-' . $name . '-' . $modelType);

            DB::table('equipments')->updateOrInsert(
                ['slug' => $slug],
                [
                    'name'               => $name,
                    'brand'              => $brand,
                    'model_type'         => $modelType,
                    'category'           => $item['category'] ?? 'Testing Equipment',
                    'specs'              => $item['specs'] ?? null,
                    'description'        => $item['description'] ?? null,
                    'image'              => $item['image'] ?? null,
                    'calibration_status' => 'Terkalibrasi Berkala',
                    'ownership'          => 'Milik Sendiri (In-House)',
                    'order'              => $idx + 1,
                    'is_active'          => true,
                    'is_featured'        => ($idx < 6),
                    'updated_at'         => $now,
                ]
            );
        }
    }
}
