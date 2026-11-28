<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $defaults = [
            // ── Teks utama ──
            ['key' => 'about_badge_text',       'value' => 'Who We Are',                                   'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_heading_line1',    'value' => 'Solusi Maintenance',                            'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_heading_line2',    'value' => 'Transformator Profesional',                     'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_desc',             'value' => 'PT Mardika Sarana Engineering menyediakan layanan perawatan dan pemeliharaan transformator berkualitas tinggi, berpengalaman lebih dari 10 tahun melayani industri dan utilitas di seluruh Indonesia.', 'type' => 'text', 'group' => 'page_management'],
            ['key' => 'about_client_tagline',   'value' => 'Dipercaya ratusan klien industri dan utilitas di seluruh Indonesia', 'type' => 'text', 'group' => 'page_management'],
            ['key' => 'page_home_about_bg',     'value' => '#ffffff',                                       'type' => 'text',  'group' => 'page_management'],

            // ── Gambar featured ──
            ['key' => 'about_featured_image',       'value' => '',                                          'type' => 'image', 'group' => 'page_management'],
            ['key' => 'about_floating_badge_text',  'value' => 'Layanan Trafo Terpercaya Sejak 2013',       'type' => 'text',  'group' => 'page_management'],

            // ── Vision & Mission ──
            ['key' => 'about_vision_title',     'value' => 'Our Vision',                                    'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_vision_desc',      'value' => 'Menjadi penyedia jasa maintenance transformator terbaik dan terpercaya di Indonesia.', 'type' => 'text', 'group' => 'page_management'],
            ['key' => 'about_mission_title',    'value' => 'Our Mission',                                   'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_mission_desc',     'value' => 'Memberikan layanan perawatan trafo yang handal, tepat waktu, dan berstandar keselamatan tinggi.', 'type' => 'text', 'group' => 'page_management'],

            // ── Statistik & Direktur ──
            ['key' => 'about_stat_percent',         'value' => '98%',                                       'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_stat_label',           'value' => 'Client Satisfaction',                       'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_director_name',        'value' => 'Direktur Utama',                            'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_director_title',       'value' => 'Managing Director',                         'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_director_photo',       'value' => '',                                          'type' => 'image', 'group' => 'page_management'],
            ['key' => 'about_director_signature',   'value' => '',                                          'type' => 'image', 'group' => 'page_management'],
        ];

        foreach ($defaults as $item) {
            $exists = DB::table('settings')->where('key', $item['key'])->exists();
            if (!$exists) {
                DB::table('settings')->insert([
                    'key'        => $item['key'],
                    'value'      => $item['value'],
                    'type'       => $item['type'],
                    'group'      => $item['group'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        $keys = [
            'about_badge_text', 'about_heading_line1', 'about_heading_line2',
            'about_desc', 'about_client_tagline', 'page_home_about_bg',
            'about_featured_image', 'about_floating_badge_text',
            'about_vision_title', 'about_vision_desc',
            'about_mission_title', 'about_mission_desc',
            'about_stat_percent', 'about_stat_label',
            'about_director_name', 'about_director_title',
            'about_director_photo', 'about_director_signature',
        ];
        DB::table('settings')->whereIn('key', $keys)->delete();
    }
};
