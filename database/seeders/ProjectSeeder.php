<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        $jsonPath = database_path('seeders/data/mse_projects.json');
        if (!file_exists($jsonPath)) {
            return;
        }

        $items = json_decode(file_get_contents($jsonPath), true);
        if (!is_array($items)) {
            return;
        }

        foreach ($items as $idx => $item) {
            if (empty($item['slug']) || empty($item['title'])) {
                continue;
            }

            Project::updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'title'         => mb_substr((string) $item['title'], 0, 255),
                    'category'      => mb_substr((string) ($item['category'] ?? 'Maintenance'), 0, 120),
                    'year'          => !empty($item['year']) ? (int) $item['year'] : null,
                    'client'        => !empty($item['client']) ? mb_substr((string) $item['client'], 0, 255) : null,
                    'location'      => !empty($item['location']) ? mb_substr((string) $item['location'], 0, 255) : null,
                    'period'        => !empty($item['period']) ? mb_substr((string) $item['period'], 0, 160) : null,
                    'status'        => mb_substr((string) ($item['status'] ?? 'Selesai'), 0, 80),
                    'summary'       => $item['summary'] ?? null,
                    'description'   => $item['description'] ?? null,
                    'highlights'    => is_array($item['highlights'] ?? null) ? $item['highlights'] : [],
                    'meta_title'    => !empty($item['meta_title']) ? mb_substr((string) $item['meta_title'], 0, 255) : null,
                    'meta_desc'     => $item['meta_desc'] ?? null,
                    'meta_keywords' => 'MSE, PT Mardika Sarana Engineering, ' . ($item['category'] ?? 'Maintenance') . ', ' . ($item['location'] ?? 'Indonesia') . ', Jasa Maintenance Trafo',
                    'is_featured'   => $idx < 6,
                    'is_active'     => in_array(strtolower(trim((string) ($item['category'] ?? ''))), ['maintenance', 'uji lab'], true),
                    'order'         => (int) ($item['order'] ?? ($idx + 1)),
                ]
            );
        }
    }
}
