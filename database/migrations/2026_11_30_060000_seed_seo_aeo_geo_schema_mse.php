<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Migration to seed SEO, AEO (AI Engine Optimization), and GEO Local Schema in settings table.
 * Replaces old plate/ceramic and Semarang data with PT. Mardika Sarana Engineering (MSE) Surabaya data.
 * ⚠️ SAFE: does NOT touch testimonials or other content tables.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('settings')) {
            return;
        }

        $set = function (string $key, string $value, string $type = 'text', string $group = 'seo'): void {
            DB::table('settings')->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'type' => $type, 'group' => $group, 'updated_at' => now()]
            );
        };

        // 1. GEO Precision Settings (Surabaya, Jawa Timur)
        $set('address_city_name', 'Surabaya');
        $set('address_province_name', 'Jawa Timur');
        $set('address_street_full', 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60299');
        $set('address_postal_code', '60292');
        $set('phone_international', '+6281805890181');
        $set('geo_latitude', '-7.3184288');
        $set('geo_longitude', '112.7540263');
        $set('google_maps_url', 'https://maps.app.goo.gl/B4bV2z6g4mX3uEsq5');

        // Address general fallbacks
        $set('address_city', 'Surabaya', 'text', 'general');
        $set('address_province', 'Jawa Timur', 'text', 'general');
        $set('address_full', 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60299', 'textarea', 'general');
        $set('address_street', 'Jl. Tenggilis Lama IV No. 54', 'text', 'general');
        $set('address_postal', '60292', 'text', 'general');

        // 2. AEO (AI Engine Optimization) & E-E-A-T Schema
        $sameAs = implode("\n", [
            'https://jasamaintenancetrafo.hvmdigital.id',
            'https://www.linkedin.com/company/pt-mardika-sarana-engineering',
            'https://www.instagram.com/pt.mardikasaranaengineering',
            'https://wa.me/6281805890181',
        ]);
        $set('seo_same_as_urls', $sameAs, 'textarea');

        $set('seo_business_type', '["LocalBusiness", "ProfessionalService", "Electrician"]');
        $set('seo_price_range', 'Rp1.500.000 - Rp150.000.000');
        $set('seo_area_served', 'Surabaya, Jawa Timur, Jakarta, Jawa Barat, Jawa Tengah, Seluruh Indonesia');
        $set('seo_slogan', 'Solusi Rekayasa Kelistrikan & Pemeliharaan Transformator Terpercaya');
        $set('seo_founding_date', '1982');
        $set('seo_founder_name', 'PT. Mardika Sarana Engineering');
        $set('company_legal_name', 'PT. Mardika Sarana Engineering', 'text', 'general');
        $set('company_name', 'PT. Mardika Sarana Engineering', 'text', 'general');

        $knowsAbout = 'Maintenance Trafo, Filtrasi Minyak Trafo Online, Purifikasi Oli Trafo, Gardu Induk GIS AIS, Testing Commissioning, Overhaul Trafo, Uji DGA & Breakdown Voltage, Pengujian Relai Proteksi, Konstruksi Kelistrikan Tegangan Tinggi';
        $set('seo_knows_about', $knowsAbout, 'textarea');

        $set('seo_rating_value', '4.9');
        $set('seo_rating_count', '128');
        $set('seo_opening_days', 'Monday,Tuesday,Wednesday,Thursday,Friday,Saturday');
        $set('seo_opening_time', '08:00');
        $set('seo_closing_time', '17:00');

        // 3. AEO FAQ Schema (Voice search, ChatGPT, Gemini, Perplexity, Google SGE)
        $faqs = [
            [
                'question' => 'Apa saja layanan utama PT. Mardika Sarana Engineering?',
                'answer'   => 'PT. Mardika Sarana Engineering melayani konstruksi gardu induk (GIS & AIS), filtrasi dan purifikasi minyak trafo online tanpa pemadaman listrik, testing & commissioning relai proteksi kelistrikan, overhaul dan rewinding trafo tenaga, serta pengujian laboratorium minyak isolasi (DGA & Breakdown Voltage).',
                'show'     => '1',
            ],
            [
                'question' => 'Apakah proses filtrasi minyak trafo dapat dilakukan saat pabrik tetap beroperasi?',
                'answer'   => 'Ya, menggunakan unit High Vacuum Oil Purifier modern dan metode treatment bersertifikasi, proses purifikasi, degasifikasi, dan dehidrasi minyak isolasi transformator dapat dilakukan secara online (live transformer) tanpa perlu memadamkan listrik sehingga operasional industri tidak mengalami downtime.',
                'show'     => '1',
            ],
            [
                'question' => 'Standar dan sertifikasi apa saja yang diterapkan PT. Mardika Sarana Engineering?',
                'answer'   => 'Seluruh pekerjaan kami dilaksanakan sesuai standar internasional IEC, IEEE, dan SNI, didukung oleh sistem manajemen mutu ISO 9001, keselamatan kerja ISO 45001, dan lingkungan ISO 14001, serta dikerjakan oleh tim engineer kelistrikan bersertifikasi keahlian tegangan tinggi.',
                'show'     => '1',
            ],
            [
                'question' => 'Apakah PT. Mardika Sarana Engineering melayani proyek di luar Jawa Timur?',
                'answer'   => 'Ya, tim teknis dan armada mobile equipment kami siap dimobilisasi ke seluruh wilayah Indonesia (Sumatera, Jawa, Kalimantan, Sulawesi, Bali, Nusa Tenggara, Maluku, hingga Papua) untuk pekerjaan preventif rutin maupun penanganan darurat (emergency maintenance).',
                'show'     => '1',
            ],
            [
                'question' => 'Bagaimana prosedur konsultasi teknis dan permintaan penawaran harga?',
                'answer'   => 'Untuk konsultasi teknis, survei lapangan, dan permintaan penawaran harga resmi (RAB), silakan klik tombol WhatsApp di pojok kanan bawah layar untuk terhubung langsung dengan tim engineer kami, atau kunjungi langsung <a href="/kontak" style="color:#DC2626;font-weight:700;text-decoration:underline;">Halaman Kontak</a> kami.',
                'show'     => '1',
            ],
        ];

        $faqJson = json_encode($faqs, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
        $set('seo_faq_json', $faqJson, 'textarea');
        $set('contact_faq_json', $faqJson, 'textarea');

        // 4. Meta Page Defaults
        $set('meta_title_home', 'PT. Mardika Sarana Engineering | Jasa Maintenance Trafo & Konstruksi Gardu Induk');
        $set('meta_desc_home', 'PT. Mardika Sarana Engineering - Spesialis pemeliharaan transformator tenaga, filtrasi minyak trafo online tanpa downtime, testing & commissioning gardu induk berstandar ISO sejak 1982.', 'textarea');
        $set('meta_keywords_home', 'maintenance trafo, jasa filtrasi minyak trafo, purifikasi oli trafo online, konstruksi gardu induk, testing commissioning gardu induk, treatment minyak isolasi, overhaul trafo surabaya, pt mardika sarana engineering');

        $set('meta_title_services', 'Layanan Maintenance Trafo & Gardu Induk | PT. Mardika Sarana Engineering');
        $set('meta_desc_services', 'Layanan komprehensif: filtrasi minyak transformator online tanpa pemadaman, testing commissioning relai proteksi, pengujian gas SF6, uji DGA laboratorium, dan overhaul trafo.', 'textarea');

        $set('meta_title_about', 'Tentang PT. Mardika Sarana Engineering | Kontraktor Kelistrikan & Trafo Sejak 1982');
        $set('meta_desc_about', 'Profil PT. Mardika Sarana Engineering, kontraktor spesialis rekayasa kelistrikan tegangan menengah dan tinggi serta pemeliharaan transformator terpercaya untuk utilitas dan industri nasional.', 'textarea');

        $set('meta_title_contact', 'Hubungi Kami - Konsultasi Teknis & Penawaran | PT. Mardika Sarana Engineering');
        $set('meta_desc_contact', 'Hubungi tim engineer PT. Mardika Sarana Engineering untuk konsultasi teknis gratis, survei lapangan, dan penawaran biaya perawatan trafo atau proyek kelistrikan Anda.', 'textarea');
    }

    public function down(): void
    {
    }
};
