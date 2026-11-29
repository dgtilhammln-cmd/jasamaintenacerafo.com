<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $defaults = [
            'maps_embed' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.3941443666324!2d112.7540263750005!3d-7.318428892689698!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fb10486c99c7%3A0xc39ba7ee06574a47!2sJl.%20Tenggilis%20Lama%20IV%20No.54%2C%20Tenggilis%20Mejoyo%2C%20Kec.%20Tenggilis%20Mejoyo%2C%20Surabaya%2C%20Jawa%20Timur%2060292!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid',
            'footer_maps_height' => '380',
            'footer_maps_filter' => 'grayscale',
            'footer_cta_title' => 'Hubungi Kami untuk Konsultasi dan Informasi Lebih Lanjut',
            'footer_cta_phone' => '+62 82241162788',
            'footer_cta_email' => 'office@mse.co.id',
            'footer_cta_wa_label' => 'WHATSAPP',
            'footer_cta_email_label' => 'EMAIL',
            'footer_cta_email_url' => 'mailto:office@mse.co.id',
            'footer_cta_bg' => '#DC2626',
            'footer_brand_bio' => "we're committed to elevating the construction experience for our clients. With a passion for innovation and quality craftsmanship,",
            'footer_engineer_show' => '1',
            'footer_engineer_image' => 'images/footer-engineer-transparent.png',
            'footer_col_1_title' => 'Useful Links',
            'footer_col_1_links' => "About Us | /tentang-kami\nOur Projects | /galeri\nOur Services | /produk\nOur Blogs | /artikel\nContact Us | /contact",
            'footer_col_2_title' => 'Quick Services',
            'footer_col_2_links' => "About Company | /tentang-kami\nOur Projects | /galeri\nLatest news | /artikel\nContact Us | /contact",
            'footer_col_3_title' => 'Contact info',
            'footer_contact_address' => 'Jl. Tenggilis Lama IV No 54, Surabaya.',
            'footer_contact_hours' => "Senin - Jumat: 08:00 - 17:00 WIB\nSabtu: 08:00 - 13:00 WIB",
            'footer_copyright' => '©2026 HVM Digital ID. All rights reserved.',
            'footer_bottom_links' => "Terms & Condition | #\nPrivacy Policy | #\nContact Us | /contact",
            'footer_bg_color' => '#0A0A0C',
            'footer_bottom_bg' => '#DC2626',
        ];

        foreach ($defaults as $key => $val) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value' => $val,
                    'type' => 'text',
                    'group' => 'page_management',
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep settings intact
    }
};
