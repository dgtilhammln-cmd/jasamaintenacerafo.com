<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Comprehensive fix based on audit-seo-aeo-geo-mse.md:
     * - Unifies founding year to 1982 and dynamically calculates years of experience
     * - Unifies client counter to 459+ across all sections
     * - Corrects Geo location to Surabaya, Jawa Timur (ID-JI) and coordinates
     * - Updates homepage SEO title (58 chars) & description for high CTR
     * - Replaces social media links with official MSE channels
     * - Sets Indonesian footer navigation columns and valid routes
     * - Purges any legacy ceramic/tableware leftover values
     */
    public function up(): void
    {
        $currentYear = (int) date('Y');
        $yearsExp = ($currentYear - 1982) . '+';

        // 1. Core SEO, AEO, and GEO Settings
        $seoSettings = [
            // Homepage Meta Title (58 chars - ideal 55-60)
            'meta_title_home'            => 'Jasa Maintenance & Purifikasi Oli Trafo Surabaya | PT MSE',
            'meta_desc_home'             => 'PT. Mardika Sarana Engineering (MSE) - spesialis jasa maintenance trafo, filtrasi minyak trafo online tanpa pemadaman, testing & commissioning gardu induk Surabaya sejak 1982.',

            // Geo & Location (Surabaya, Jawa Timur)
            'geo_region'                 => 'ID-JI',
            'geo_placename'              => 'Surabaya, Jawa Timur, Indonesia',
            'geo_latitude'               => '-7.3184288',
            'geo_longitude'              => '112.7540263',
            'address_street'             => 'Jl. Tenggilis Lama IV No. 54',
            'address_street_full'        => 'Jl. Tenggilis Lama IV No. 54',
            'address_city'               => 'Surabaya',
            'address_city_name'          => 'Surabaya',
            'address_province'           => 'Jawa Timur',
            'address_province_name'      => 'Jawa Timur',
            'address_postal'             => '60299',
            'address_postal_code'        => '60299',
            'address'                    => 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60299, Indonesia',
            'address_full'               => 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60299, Indonesia',

            // Organization & Entity
            'seo_founding_date'          => '1982',
            'founding_year'              => '1982',
            'seo_business_type'          => json_encode(['LocalBusiness', 'ProfessionalService', 'Electrician']),
            'seo_area_served'            => 'Surabaya, Sidoarjo, Gresik, Jawa Timur, Indonesia',

            // Counters & Fact Unification
            'stat_years'                 => $yearsExp,
            'about_stat1_val'            => $yearsExp,
            'about_stat1_label'          => 'Tahun Pengalaman',
            'about_stat2_val'            => '459+',
            'about_stat2_label'          => 'Proyek Selesai',
            'about_stat3_val'            => '459+',
            'about_stat3_label'          => 'Klien Industri',
            'about_stat4_val'            => '12+',
            'about_stat4_label'          => 'Proyek Berjalan',
            'about_stat5_val'            => '34+',
            'about_stat5_label'          => 'Kota Jangkauan',
            'stat_clients'               => '459+',

            // About section text
            'about_floating_badge_text'  => 'Layanan Trafo Terpercaya Sejak 1982',
            'about_desc'                 => 'PT. Mardika Sarana Engineering menyediakan layanan perawatan dan pemeliharaan transformator berkualitas tinggi, berpengalaman lebih dari ' . $yearsExp . ' tahun melayani industri dan utilitas di seluruh Indonesia.',

            // Section Jangkauan Kota
            'kota_stat_1_title'          => 'Berdiri Sejak 1982',
            'kota_stat_1_sub'            => 'Berpengalaman lebih dari ' . $yearsExp . ' tahun menjadi andalan perusahaan BUMN dan swasta.',
            'kota_stat_2_title'          => '459+ Klien Aktif',
            'kota_stat_2_sub'            => 'Dipercaya oleh ratusan perusahaan utilitas, pembangkit listrik, dan industri berat di seluruh Indonesia.',
            'kota_stat_3_title'          => 'Standar Mutu ISO & PLN',
            'kota_stat_3_sub'            => 'Seluruh pekerjaan maintenance mengacu pada standar keselamatan kerja, ISO 9001, serta standar PLN dan IEC 60422.',

            // Social Media Links (Official MSE)
            'social_instagram'           => 'https://instagram.com/ptmardikasaranaengineering',
            'social_tiktok'              => 'https://tiktok.com/@mardikasaranaengineering',
            'social_facebook'            => 'https://www.facebook.com/profile.php?id=100065040881949',
            'footer_social_ig'           => 'https://instagram.com/ptmardikasaranaengineering',
            'footer_social_tiktok'       => 'https://tiktok.com/@mardikasaranaengineering',
            'footer_social_fb'           => 'https://www.facebook.com/profile.php?id=100065040881949',
            'instagram'                  => 'https://instagram.com/ptmardikasaranaengineering',
            'tiktok'                     => 'https://tiktok.com/@mardikasaranaengineering',
            'facebook'                   => 'https://www.facebook.com/profile.php?id=100065040881949',
            'show_social_instagram'      => '1',
            'show_social_tiktok'         => '1',
            'show_social_facebook'       => '1',
            'seo_same_as_urls'           => "https://instagram.com/ptmardikasaranaengineering\nhttps://tiktok.com/@mardikasaranaengineering\nhttps://www.facebook.com/profile.php?id=100065040881949",

            // Footer Configuration (Indonesian labels & clean URLs)
            'footer_col_1_title'         => 'Tautan Penting',
            'footer_col_1_links'         => "Tentang Kami | /about\nLayanan Spesialis | /product\nGaleri Proyek | /gallery\nPeralatan Kerja | /equipment\nArtikel & Berita | /articles\nHubungi Kami | /contact",
            'footer_col_2_title'         => 'Layanan Utama',
            'footer_col_2_links'         => "Filtrasi Minyak Trafo Online | /product\nPurifikasi Oli Vakum Tinggi | /product\nTesting & Commissioning Gardu | /product\nOverhaul Transformator | /product\nUji Laboratorium Dielektrik | /product",
            'footer_col_3_title'         => 'Kontak & Lokasi',
            'footer_contact_address'     => 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60299',
            'footer_contact_hours'       => "Senin - Jumat: 08:00 - 17:00 WIB\nSabtu: 08:00 - 13:00 WIB",
            'footer_bottom_links'        => "Syarat & Ketentuan | /terms-and-conditions\nKebijakan Privasi | /privacy-policy\nHubungi Kami | /contact",
            'footer_copyright'           => '© 1982-' . $currentYear . ' PT. Mardika Sarana Engineering. All rights reserved.',
        ];

        foreach ($seoSettings as $key => $val) {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                [
                    'value'      => $val,
                    'type'       => 'text',
                    'group'      => 'general',
                    'updated_at' => now(),
                ]
            );
        }

        // 2. Clean any lingering legacy tableware/ceramic strings from settings
        $legacyKeys = DB::table('settings')
            ->where('value', 'like', '%tableware%')
            ->orWhere('value', 'like', '%piring%')
            ->orWhere('value', 'like', '%keramik%')
            ->orWhere('value', 'like', '%Garansi Pecah%')
            ->pluck('key');

        if ($legacyKeys->count() > 0) {
            DB::table('settings')->whereIn('key', $legacyKeys)->delete();
        }
    }

    public function down(): void
    {
        // No-op to avoid destructive rollback
    }
};
