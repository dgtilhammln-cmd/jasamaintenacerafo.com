<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Standardize NAP (WhatsApp/Phone, Postal Code 60292, Opening Hours Mon-Fri, Single Instagram handle),
 * factual claims (sejak 1982, 300+ perusahaan, safe online/offline filtration wording),
 * and fix invisible white-text heading in articles ("Mengapa Berkonsultasi dengan MSE?").
 */
return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('settings')) {
            $upsert = function (string $key, string $value, string $type = 'text', string $group = 'seo'): void {
                DB::table('settings')->updateOrInsert(
                    ['key' => $key],
                    ['value' => $value, 'type' => $type, 'group' => $group, 'updated_at' => now()]
                );
            };

            // 1. Canonical Postal Code (60292, fix 60299 mismatch)
            $upsert('address_full', 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60292', 'textarea', 'general');
            $upsert('address_street_full', 'Jl. Tenggilis Lama IV No. 54, Surabaya, Jawa Timur 60292', 'text', 'seo');
            $upsert('address_street', 'Jl. Tenggilis Lama IV No. 54', 'text', 'general');
            $upsert('address_postal', '60292', 'text', 'general');
            $upsert('address_postal_code', '60292', 'text', 'seo');

            // 2. Canonical Phone / WhatsApp (082241162788 across CTAs, socials, and schema)
            $upsert('phone', '6282241162788', 'text', 'general');
            $upsert('phone_number', '0822-4116-2788', 'text', 'general');
            $upsert('company_phone', '0822-4116-2788', 'text', 'general');
            $upsert('phone_international', '+6282241162788', 'text', 'seo');
            $upsert('footer_cta_phone', '+62 822-4116-2788', 'text', 'page_management');
            $upsert('footer_social_wa', '082241162788', 'text', 'page_management');
            $upsert('social_wa', '082241162788', 'text', 'general');
            $upsert('wa1', '082241162788', 'text', 'general');

            // 3. Canonical Opening Hours (Mon-Fri 08:00-17:00 WIB)
            $upsert('seo_opening_days', 'Monday,Tuesday,Wednesday,Thursday,Friday', 'text', 'seo');
            $upsert('seo_opening_time', '08:00', 'text', 'seo');
            $upsert('seo_closing_time', '17:00', 'text', 'seo');
            $upsert('footer_contact_hours', 'Senin - Jumat: 08:00 - 17:00 WIB', 'text', 'page_management');

            // 4. Canonical Single Instagram & sameAs
            $upsert('instagram', 'https://instagram.com/ptmardikasaranaengineering', 'text', 'general');
            $upsert('social_instagram', 'https://instagram.com/ptmardikasaranaengineering', 'text', 'general');
            $upsert('footer_social_ig', 'https://instagram.com/ptmardikasaranaengineering', 'text', 'page_management');
            $sameAs = implode("\n", [
                'https://instagram.com/ptmardikasaranaengineering',
                'https://tiktok.com/@mardikasaranaengineering',
                'https://www.facebook.com/profile.php?id=100065040881949',
                'https://www.linkedin.com/company/pt-mardika-sarana-engineering',
            ]);
            $upsert('seo_same_as_urls', $sameAs, 'textarea', 'seo');

            // 5. Factual Claims Alignment: 300+ clients & safer filtration wording
            $upsert('about_stat3_val', '300+', 'text', 'page_management');
            $upsert('kota_stat_2_title', '300+ Perusahaan Dilayani', 'text', 'page_management');
            $upsert('stat_clients', '300+', 'text', 'general');
            $upsert(
                'hero_subheadline',
                'PT. Mardika Sarana Engineering menyediakan layanan filtrasi minyak trafo (online maupun offline sesuai evaluasi teknis), testing & commissioning gardu induk, dan perawatan kelistrikan terintegrasi sejak 1982.',
                'textarea',
                'seo'
            );
            $upsert(
                'meta_desc_services',
                'Layanan komprehensif: filtrasi minyak transformator (online/offline sesuai evaluasi teknis), testing commissioning relai proteksi, pengujian gas SF6, uji DGA laboratorium, dan overhaul trafo.',
                'textarea',
                'seo'
            );
            $upsert(
                'page_articles_side_card_desc',
                'Tim engineer PT. Mardika Sarana Engineering siap membantu perawatan, filtrasi oli trafo sesuai evaluasi teknis, dan pengujian gardu induk di lokasi Anda.',
                'textarea',
                'page_management'
            );

            // Sync llms_txt setting if present
            $llms = DB::table('settings')->where('key', 'llms_txt')->value('value');
            if ($llms) {
                $llms = str_replace(['0818-0589-0181', '081805890181', '6281805890181'], ['0822-4116-2788', '082241162788', '6282241162788'], $llms);
                $upsert('llms_txt', $llms, 'textarea', 'seo');
            }

            // Update FAQs with safe conditional filtration claim
            $safeSeoFaqs = json_encode([
                [
                    'question' => 'Apa saja layanan utama PT. Mardika Sarana Engineering?',
                    'answer'   => 'PT. Mardika Sarana Engineering melayani konstruksi gardu induk (GIS & AIS), filtrasi dan purifikasi minyak trafo (metode online maupun offline ditentukan tim teknis setelah inspeksi), testing & commissioning relai proteksi kelistrikan, overhaul dan rewinding trafo tenaga, serta pengujian laboratorium minyak isolasi (DGA & Breakdown Voltage).',
                    'show'     => '1',
                ],
                [
                    'question' => 'Apakah proses filtrasi minyak trafo dapat dilakukan saat pabrik tetap beroperasi?',
                    'answer'   => 'Metode kerja — apakah filtrasi dapat dilakukan secara online (live transformer) menggunakan High Vacuum Oil Purifier atau memerlukan shutdown — ditentukan oleh tim teknis setelah mengevaluasi kondisi oli, trafo, dan aspek keselamatan di lokasi Anda.',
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
            ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
            $upsert('seo_faq_json', $safeSeoFaqs, 'textarea', 'seo');
            $upsert('contact_faq_json', $safeSeoFaqs, 'textarea', 'seo');
        }

        if (Schema::hasTable('hero_slides')) {
            DB::table('hero_slides')->where('order', 1)->update([
                'description' => 'Layanan konstruksi gardu induk, filtrasi & purifikasi minyak trafo, serta testing & commissioning berpengalaman sejak 1982.',
                'stat_2_value' => '300+',
                'updated_at' => now(),
            ]);
            DB::table('hero_slides')->where('order', 2)->update([
                'title' => "Filtrasi & Purifikasi Minyak Trafo\nHigh Vacuum Oil Purifier",
                'description' => 'Meningkatkan breakdown voltage dan keandalan dielektrik minyak trafo dengan unit degasifikasi vakum modern, metode kerja ditentukan tim teknis.',
                'updated_at' => now(),
            ]);
        }

        if (Schema::hasTable('articles')) {
            $articles = DB::table('articles')->get(['id', 'content']);
            foreach ($articles as $article) {
                $content = (string) $article->content;
                $updated = $content;

                // Fix white invisible span inside <p> -> visible <h2> (auto-included in TOC)
                $updated = preg_replace(
                    '/<p([^>]*)>(.*?)<span\b[^>]*style=["\'][^"\']*color\s*:\s*rgb\(\s*255\s*,\s*255\s*,\s*255\s*\)[^"\']*["\'][^>]*>(Mengapa Berkonsultasi dengan MSE\?)<\/span>\s*<\/p>/is',
                    '<p$1>$2</p><h2>$3</h2>',
                    $updated
                );

                // Standardize founding year to 1982 & client count to 300+ perusahaan
                $updated = str_replace(
                    [
                        'Sejak tahun 1995, <strong>PT. Mardika Sarana Engineering (MSE)</strong> telah melayani perawatan dan filtrasi lebih dari 500 unit transformator di 300 perusahaan ternama di seluruh Indonesia.',
                        'melayani perawatan transformator industri sejak 1995 dan berpengalaman sebagai kontraktor kelistrikan sejak 1982.',
                        'di 300 perusahaan di Indonesia.',
                        'di 300 perusahaan ternama di seluruh Indonesia.',
                        'menggunakan mesin purifikasi khusus bersistem isolasi terintegrasi, minyak trafo disirkulasikan keluar trafo, melalui tahapan pemanasan terkendali, ruang degassing vakum tinggi bertingkat, dan filter mikro mikronik, lalu dikembalikan ke trafo dalam keadaan kering dan murni—semuanya dilakukan saat trafo berbeban penuh tanpa interupsi aliran listrik.',
                    ],
                    [
                        'Sejak tahun 1982, <strong>PT. Mardika Sarana Engineering (MSE)</strong> telah melayani konstruksi kelistrikan, perawatan, dan filtrasi lebih dari 500 unit transformator di 300+ perusahaan ternama di seluruh Indonesia.',
                        'melayani konstruksi kelistrikan dan perawatan transformator industri sejak tahun 1982.',
                        'di 300+ perusahaan di Indonesia.',
                        'di 300+ perusahaan ternama di seluruh Indonesia.',
                        'menggunakan mesin purifikasi khusus bersistem isolasi terintegrasi, minyak trafo disirkulasikan melalui tahapan pemanasan terkendali, ruang degassing vakum tinggi bertingkat, dan filter mikronik. Kelayakan metode online saat trafo beroperasi ditentukan oleh tim teknis kami berdasarkan hasil inspeksi keselamatan dan kondisi trafo.',
                    ],
                    $updated
                );

                if ($updated !== $content) {
                    DB::table('articles')->where('id', $article->id)->update([
                        'content'    => $updated,
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Forward-only data standardization migration
    }
};
