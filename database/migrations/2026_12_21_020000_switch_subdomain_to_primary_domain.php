<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Migrate all hardcoded staging subdomain URLs (jasamaintenancetrafo.hvmdigital.id)
 * in database settings and content tables to primary domain (jasamaintenancetrafo.com).
 */
return new class extends Migration
{
    public function up(): void
    {
        $oldHosts = [
            'https://www.jasamaintenancetrafo.hvmdigital.id',
            'http://www.jasamaintenancetrafo.hvmdigital.id',
            'https://jasamaintenancetrafo.hvmdigital.id',
            'http://jasamaintenancetrafo.hvmdigital.id',
            'www.jasamaintenancetrafo.hvmdigital.id',
            'jasamaintenancetrafo.hvmdigital.id',
        ];

        $replaceDomain = function (?string $text) use ($oldHosts): ?string {
            if ($text === null || $text === '') {
                return $text;
            }
            $result = $text;
            $result = str_replace(
                [
                    'https://www.jasamaintenancetrafo.hvmdigital.id',
                    'http://www.jasamaintenancetrafo.hvmdigital.id',
                    'https://jasamaintenancetrafo.hvmdigital.id',
                    'http://jasamaintenancetrafo.hvmdigital.id',
                ],
                'https://jasamaintenancetrafo.com',
                $result
            );
            $result = str_replace(
                ['www.jasamaintenancetrafo.hvmdigital.id', 'jasamaintenancetrafo.hvmdigital.id'],
                'jasamaintenancetrafo.com',
                $result
            );
            return $result;
        };

        $tablesAndCols = [
            'settings'           => ['value'],
            'articles'           => ['content', 'excerpt', 'meta_title', 'meta_desc', 'og_image'],
            'services'           => ['short_desc', 'description', 'specifications', 'faqs', 'meta_title', 'meta_desc'],
            'service_categories' => ['description'],
            'hero_slides'        => ['button_url', 'description'],
            'gallery_projects'   => ['description', 'content'],
        ];

        foreach ($tablesAndCols as $table => $cols) {
            if (!Schema::hasTable($table)) {
                continue;
            }
            $existingCols = array_values(array_filter($cols, fn($c) => Schema::hasColumn($table, $c)));
            if (empty($existingCols)) {
                continue;
            }

            foreach (DB::table($table)->get() as $row) {
                $updates = [];
                foreach ($existingCols as $col) {
                    $orig = $row->$col ?? null;
                    if (is_string($orig) && stripos($orig, 'jasamaintenancetrafo.hvmdigital.id') !== false) {
                        $replaced = $replaceDomain($orig);
                        if ($replaced !== $orig) {
                            $updates[$col] = $replaced;
                        }
                    }
                }
                if (!empty($updates)) {
                    if (Schema::hasColumn($table, 'updated_at')) {
                        $updates['updated_at'] = now();
                    }
                    DB::table($table)->where('id', $row->id)->update($updates);
                }
            }
        }
    }

    public function down(): void
    {
        // Forward-only domain migration
    }
};
