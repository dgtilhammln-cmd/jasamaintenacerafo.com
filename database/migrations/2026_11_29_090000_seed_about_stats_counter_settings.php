<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $defaults = [
            ['key' => 'about_stat1_val',   'value' => '44+',                 'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_stat1_label', 'value' => 'Years Experience',    'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_stat2_val',   'value' => '459+',                'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_stat2_label', 'value' => 'Projects Completed',  'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_stat3_val',   'value' => '173+',                'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_stat3_label', 'value' => 'Total Clients',       'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_stat4_val',   'value' => '0',                   'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_stat4_label', 'value' => 'Projects On Going',   'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_stat5_val',   'value' => '258+',                'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_stat5_label', 'value' => 'Total Locations',      'type' => 'text',  'group' => 'page_management'],
            ['key' => 'about_stats_hover_bg', 'value' => '',                 'type' => 'image', 'group' => 'page_management'],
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
            'about_stat1_val', 'about_stat1_label',
            'about_stat2_val', 'about_stat2_label',
            'about_stat3_val', 'about_stat3_label',
            'about_stat4_val', 'about_stat4_label',
            'about_stat5_val', 'about_stat5_label',
            'about_stats_hover_bg',
        ];
        DB::table('settings')->whereIn('key', $keys)->delete();
    }
};
