<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Fixes all audit findings for SEO, AEO, and GEO:
     * 1. Replaces '10 tahun' across all settings with dynamic experience ($yearsExp)
     * 2. Unifies postal code to 60292 everywhere
     * 3. Fixes business type (removes Electrician, uses GeneralContractor)
     * 4. Updates footer opening hours (Saturday closes at 13:00)
     * 5. Fixes sameAs to verified official social links only
     * 6. Updates footer service links to specific /product/{slug}
     * 7. Fixes Dry Air Generator description (removes PROSES caps and incomplete text)
     * 8. Replaces secondary phone 0822 with primary 081805890181
     * 9. Unifies stats (Years, Units Trafo, Klien Industri)
     */
    public function up(): void
    {
        $currentYear = (int) date('Y');
        $yearsExp = ($currentYear - 1982) . '+';

        // 1. Settings Map Updates
        $settingsToUpdate = [
            // Postal Code unification (Jl. Tenggilis Lama IV No. 54 Surabaya -> 60292)
            'address_postal'             => '60292',
            'address_postal_code'        => '60292',
            'address'                    => 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60292, Indonesia',
            'address_full'               => 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60292, Indonesia',
            'footer_contact_address'     => 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60292',

            // Operating Hours
            'footer_contact_hours'       => "Senin - Jumat: 08:00 - 17:00 WIB\nSabtu: 08:00 - 13:00 WIB",

            // Schema Business Types (Professional B2B Engineering Contractor, NOT Electrician)
            'seo_business_type'          => json_encode(['LocalBusiness', 'ProfessionalService', 'GeneralContractor']),
            'seo_area_served'            => 'Surabaya, Sidoarjo, Gresik, Jawa Timur, Indonesia',

            // Social Media (Official MSE only, NO wa.me or duplicates in sameAs)
            'seo_same_as_urls'           => "https://instagram.com/ptmardikasaranaengineering\nhttps://tiktok.com/@mardikasaranaengineering\nhttps://www.facebook.com/profile.php?id=100065040881949",

            // Titles and Headings (55-60 chars for high CTR)
            'meta_title_home'            => 'Jasa Maintenance & Purifikasi Oli Trafo Surabaya | PT MSE',
            'meta_desc_home'             => 'PT. Mardika Sarana Engineering (MSE) - spesialis jasa maintenance trafo, filtrasi minyak trafo online tanpa pemadaman, testing & commissioning gardu induk Surabaya sejak 1982.',
            'page_home_hero_title'       => "Solusi Jasa Maintenance Trafo\n& Purifikasi Oli Surabaya",
            'hero_headline'              => 'Solusi Perawatan Transformator & Purifikasi Oli Surabaya',
            'hero_model2_line1'          => 'Solusi Maintenance & Perawatan',
            'hero_model2_prefix'         => 'Transformator',
            'hero_model2_highlight'      => 'Surabaya',

            // Experience Text Consistency (Eliminate '10 tahun')
            'about_desc'                 => 'PT. Mardika Sarana Engineering menyediakan layanan perawatan dan pemeliharaan transformator berkualitas tinggi, berpengalaman lebih dari ' . $yearsExp . ' tahun melayani industri dan utilitas di seluruh Indonesia sejak 1982.',
            'page_home_hero_desc'        => 'PT. Mardika Sarana Engineering menyediakan layanan perawatan dan pemeliharaan transformator, uji lab oli trafo, purifikasi, overhaul, dan instalasi gardu listrik berpengalaman lebih dari ' . $yearsExp . ' tahun sejak 1982.',
            'hero_subheadline'           => 'PT. Mardika Sarana Engineering menyediakan layanan filtrasi minyak trafo online, testing & commissioning gardu induk, dan perawatan kelistrikan terintegrasi berpengalaman lebih dari ' . $yearsExp . ' tahun sejak 1982.',
            'page_about_hero_desc'       => 'PT. Mardika Sarana Engineering (MSE) adalah kontraktor kelistrikan dan spesialis pemeliharaan transformator berstandar industri sejak 1982.',
            'meta_desc_about'            => 'Profil PT. Mardika Sarana Engineering (MSE) - spesialis jasa perawatan transformator tenaga, purifikasi minyak oli trafo, dan instalasi gardu induk berpengalaman sejak 1982.',

            // Footer Bio & Description
            'footer_desc'                => 'Penyedia jasa konstruksi kelistrikan terintegrasi, filtrasi & uji minyak trafo online, serta testing & commissioning gardu induk berpengalaman sejak 1982.',
            'footer_brand_bio'           => 'Penyedia jasa konstruksi kelistrikan terintegrasi, filtrasi & uji minyak trafo online, serta testing & commissioning gardu induk berpengalaman sejak 1982.',

            // Footer Links directed to specific services
            'footer_col_1_title'         => 'Tautan Penting',
            'footer_col_1_links'         => "Tentang Kami | /about\nLayanan Spesialis | /product\nGaleri Proyek | /gallery\nPeralatan Kerja | /equipment\nArtikel & Berita | /articles\nHubungi Kami | /contact",
            'footer_col_2_title'         => 'Layanan Utama',
            'footer_col_2_links'         => "Jasa Purifikasi Oil Trafo | /product/jasa-purifikasi-oil-trafo-7073730\nJasa Treatment Trafo | /product/jasa-treatment-trafo-7044710\nJasa Maintenance Trafo | /product/jasa-maintenance-trafo-7044337\nJasa Perawatan Trafo | /product/jasa-perawatan-trafo-7247060\nDGA Mobile Test | /product/dga-dissolved-gas-analysis-mobile-test-7043184",

            // Stats Unification
            'stat_years'                 => $yearsExp,
            'about_stat1_val'            => $yearsExp,
            'about_stat1_label'          => 'Tahun Pengalaman',
            'about_stat2_val'            => '500+',
            'about_stat2_label'          => 'Unit Trafo Ditangani',
            'about_stat3_val'            => '459+',
            'about_stat3_label'          => 'Klien Industri',
            'stat_clients'               => '459+',
            'stat_products'              => '500+ Trafo',
        ];

        foreach ($settingsToUpdate as $key => $val) {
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

        // 2. Global replace of any remaining '10 tahun' occurrences in settings table
        $tenYearsRows = DB::table('settings')->where('value', 'like', '%10 tahun%')->get();
        foreach ($tenYearsRows as $row) {
            $replaced = str_ireplace(
                ['lebih dari 10 tahun', '10 tahun'],
                'lebih dari ' . $yearsExp . ' tahun',
                $row->value
            );
            DB::table('settings')->where('id', $row->id)->update([
                'value'      => $replaced,
                'updated_at' => now(),
            ]);
        }

        // 3. Clean any 0822 secondary phone occurrences from settings
        $phoneRows = DB::table('settings')->where('value', 'like', '%082241162788%')->orWhere('value', 'like', '%0822-4116-2788%')->get();
        foreach ($phoneRows as $row) {
            $replacedPhone = str_replace(
                ['0822-4116-2788', '082241162788'],
                ['0818-0589-0181', '081805890181'],
                $row->value
            );
            DB::table('settings')->where('id', $row->id)->update([
                'value'      => $replacedPhone,
                'updated_at' => now(),
            ]);
        }

        // 4. Update Dry Air Generator in services table (Professional copy, no 'PROSES' caps, complete text)
        DB::table('services')->where('slug', 'like', '%dry-air-generator%')->update([
            'short_desc'  => 'Unit Dry Air Generator menyuplai udara kering bertekanan bebas uap air saat manhole trafo dibuka untuk inspeksi internal, menjaga isolasi kertas dan kumparan tetap aman.',
            'description' => '<p style="margin-bottom:1rem;line-height:1.7;">Unit Dry Air Generator khusus dari PT. Mardika Sarana Engineering dirancang untuk menyuplai pasokan udara kering berkualitas tinggi (dew point rendah) ke dalam tangki transformator selama proses inspeksi internal dan pekerjaan mekanik. Saat penutup atau manhole dibuka, udara lingkungan yang lembap berisiko mengontaminasi kertas isolasi trafo. Penggunaan Dry Air Generator memastikan kelembapan udara di dalam tangki tetap terjaga pada level aman sesuai standar IEC dan SPLN sehingga keandalan dielektrik transformator terlindungi secara optimal.</p>',
            'meta_title'  => 'Dry Air Generator | Jasa Maintenance Trafo Surabaya',
            'meta_desc'   => 'Dry Air Generator PT. Mardika Sarana Engineering menyuplai udara kering bebas uap air saat inspeksi manhole & overhaul trafo di Surabaya dan seluruh Indonesia.',
            'updated_at'  => now(),
        ]);
    }

    public function down(): void
    {
        // No-op
    }
};
