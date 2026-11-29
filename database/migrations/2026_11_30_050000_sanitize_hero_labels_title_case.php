<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Sanitize hero labels and titles in settings table to Title Case (NO CAPSLOCK, NO "Produk/Katalog").
 * ⚠️ SAFE: does NOT touch testimonials table.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        // Set to Title Case - NOT CAPSLOCK, purely "Layanan Kami"
        DB::table('settings')->updateOrInsert(
            ['key' => 'page_product_hero_label'],
            ['value' => 'Layanan Kami', 'updated_at' => now()]
        );

        DB::table('settings')->updateOrInsert(
            ['key' => 'page_product_hero_title'],
            ['value' => 'Layanan Maintenance & Rekayasa Kelistrikan', 'updated_at' => now()]
        );

        DB::table('settings')->updateOrInsert(
            ['key' => 'product_section_title'],
            ['value' => 'Layanan Kami', 'updated_at' => now()]
        );

        // Scan and replace old text in all settings rows
        $dirtyRows = DB::table('settings')
            ->where('value', 'like', '%PRODUK%')
            ->orWhere('value', 'like', '%katalog%')
            ->orWhere('value', 'like', '%LAYANAN & PRODUK%')
            ->get();

        foreach ($dirtyRows as $row) {
            $val = $row->value;
            $val = str_ireplace('LAYANAN & PRODUK', 'Layanan Kami', $val);
            $val = str_ireplace('Katalog Produk', 'Layanan Kami', $val);
            $val = str_ireplace('katalog', 'layanan', $val);
            DB::table('settings')->where('id', $row->id)->update(['value' => $val, 'updated_at' => now()]);
        }
    }

    public function down(): void
    {
    }
};
