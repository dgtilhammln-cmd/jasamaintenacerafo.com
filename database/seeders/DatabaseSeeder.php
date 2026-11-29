<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Setting;
use App\Models\Service;
use App\Models\GalleryProject;
use App\Models\Article;
use App\Models\Client;
use App\Models\Testimonial;
use App\Models\WaSetting;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Call Other Seeders ──────────────────────────────────────
        $this->call([
            AdminUserSeeder::class,
            HeroSlideSeeder::class,
            SeoSeeder::class,
            TrafoProductSeeder::class,
            EquipmentSeeder::class,
            MSEArticleSeeder::class,
        ]);

        // ── Admin user ──────────────────────────────────────────────
        User::updateOrCreate(['email' => 'superadmin@jasamaintenancetrafo.com'], [
            'name'        => 'Super Admin',
            'password'    => Hash::make('Jasamaintenancetrafo123!'),
            'role'        => 'superadmin',
            'permissions' => null,
            'is_active'   => true,
        ]);
        User::updateOrCreate(['email' => 'admin@jasamaintenancetrafo.com'], [
            'name'        => 'Super Admin',
            'password'    => Hash::make('Jasamaintenancetrafo123!'),
            'role'        => 'superadmin',
            'permissions' => null,
            'is_active'   => true,
        ]);

        // ── WA Settings ─────────────────────────────────────────────
        if (\App\Models\WaSetting::count() === 0) {
            WaSetting::insert([
                ['label'=>'WA Utama','nomor_wa'=>'081805890181','template_pesan'=>'Halo Pusat Piring Keramik, saya ingin menanyakan produk [produk]. Mohon informasi harga dan ketersediaannya. Terima kasih.','is_active'=>1,'is_primary'=>1,'order'=>1,'created_at'=>now(),'updated_at'=>now()],
            ]);
        }

        // ── Site Settings ────────────────────────────────────────────
        $settings = [
            // Company
            ['key'=>'company_name',     'value'=>'Jasa Maintenance Trafo',                     'type'=>'text','group'=>'general','label'=>'Nama Perusahaan'],
            ['key'=>'app_name',         'value'=>'Jasa Maintenance Trafo',                     'type'=>'text','group'=>'seo','label'=>'Nama Aplikasi'],
            ['key'=>'app_url',          'value'=>'https://jasamaintenancetrafo.hvmdigital.id', 'type'=>'text','group'=>'seo','label'=>'URL Domain'],
            ['key'=>'company_phone',    'value'=>'0818-0589-0181',                              'type'=>'text','group'=>'contact','label'=>'Telepon / WA Utama'],
            // Hero
            ['key'=>'hero_headline',    'value'=>'Distributor Piring Keramik & Tableware Premium #1', 'type'=>'text','group'=>'hero','label'=>'Hero Headline'],
            ['key'=>'hero_subheadline', 'value'=>'Pusat Piring Keramik - distributor resmi piring keramik, mangkuk, piranti porselen, dan stainless steel terpercaya untuk HORECA, catering, dan grosir di seluruh Indonesia.','type'=>'text','group'=>'hero','label'=>'Hero Sub-headline'],
            ['key'=>'hero_cta_primary', 'value'=>'Hubungi WhatsApp',                           'type'=>'text','group'=>'hero','label'=>'CTA Primary Text'],
            ['key'=>'hero_cta_secondary','value'=>'Lihat Katalog Produk',                     'type'=>'text','group'=>'hero','label'=>'CTA Secondary Text'],
            // Section 1: KEUNGGULAN
            ['key'=>'value_section_label', 'value'=>'KEUNGGULAN',                              'type'=>'text','group'=>'section','label'=>'Label Keunggulan'],
            ['key'=>'value_section_title', 'value'=>'Mengapa Pilih Pusat Piring Keramik?',      'type'=>'text','group'=>'section','label'=>'Judul Keunggulan'],
            ['key'=>'value_section_desc',  'value'=>'Solusi suplai tableware dan piring keramik berkualitas tinggi untuk kebutuhan restoran, hotel, catering, dan bisnis F&B di seluruh Indonesia.','type'=>'text','group'=>'section','label'=>'Deskripsi Keunggulan'],
            // Section 2: APLIKASI
            ['key'=>'aplikasi_section_label', 'value'=>'APLIKASI',                             'type'=>'text','group'=>'section','label'=>'Label Aplikasi'],
            ['key'=>'aplikasi_section_title', 'value'=>"Cocok untuk\nBerbagai Industri",        'type'=>'text','group'=>'section','label'=>'Judul Aplikasi'],
            ['key'=>'aplikasi_section_desc',  'value'=>'Pusat Piring Keramik menyediakan perlengkapan meja makan dan tableware premium yang dirancang khusus untuk memenuhi standar operasional berbagai sektor bisnis F&B.','type'=>'text','group'=>'section','label'=>'Deskripsi Aplikasi'],
            // Section 3: JANGKAUAN KOTA
            ['key'=>'kota_section_title', 'value'=>'Melayani seluruh Indonesia dengan jangkauan 50+ Kota.', 'type'=>'text','group'=>'section','label'=>'Judul Jangkauan Kota'],
            ['key'=>'kota_section_desc',  'value'=>'Pusat Piring Keramik bermitra dengan layanan ekspedisi kargo terpercaya untuk mendistribusikan produk piring keramik dan tableware berkualitas ke seluruh penjuru Nusantara secara cepat dan aman.','type'=>'text','group'=>'section','label'=>'Deskripsi Jangkauan Kota'],
            // About
            ['key'=>'about_heading',    'value'=>'Distributor Piring Keramik<br>Berstandar Restoran & Hotel',  'type'=>'text','group'=>'about','label'=>'About Heading'],
            ['key'=>'about_text',       'value'=>'Pusat Piring Keramik adalah supplier dan distributor tableware keramik berkualitas tinggi. Kami menyediakan ribuan pilihan piring keramik, mangkuk, cangkir, dan perlengkapan meja makan untuk hotel, restoran, kafe, catering, dan bisnis F&B di seluruh Indonesia.','type'=>'text','group'=>'about','label'=>'About Text'],
            ['key'=>'visi',             'value'=>'Menjadi distributor piring keramik dan tableware HORECA terpercaya #1 di Indonesia yang berorientasi pada kepuasan pelanggan, kualitas produk food-grade, dan kecepatan pengiriman.','type'=>'text','group'=>'about','label'=>'Visi'],
            ['key'=>'misi',             'value'=>'Menyediakan produk piring keramik dan perlengkapan makan berkualitas tinggi dengan layanan cepat, harga grosir kompetitif, serta pengiriman aman ke seluruh wilayah Indonesia.','type'=>'text','group'=>'about','label'=>'Misi'],
            // Stats
            ['key'=>'stat_years',    'value'=>'10+',                'type'=>'text','group'=>'stats','label'=>'Tahun Pengalaman'],
            ['key'=>'stat_clients',  'value'=>'500+',               'type'=>'text','group'=>'stats','label'=>'Klien Aktif'],
            ['key'=>'stat_products', 'value'=>'1.000+',             'type'=>'text','group'=>'stats','label'=>'SKU Produk'],
            ['key'=>'stat_coverage', 'value'=>'50+ Kota Indonesia', 'type'=>'text','group'=>'stats','label'=>'Jangkauan Kota'],
            // Contact
            ['key'=>'phone',    'value'=>'0818-0589-0181',                                          'type'=>'text','group'=>'contact','label'=>'Telepon'],
            ['key'=>'wa1',      'value'=>'081805890181',                                            'type'=>'text','group'=>'contact','label'=>'WhatsApp Utama'],
            ['key'=>'email',    'value'=>'admin@pusatpiringkeramik.com',                            'type'=>'text','group'=>'contact','label'=>'Email'],
            ['key'=>'address',  'value'=>'Pusat Piring Keramik - Semarang, Jawa Tengah, Indonesia', 'type'=>'text','group'=>'contact','label'=>'Alamat'],
            // Footer
            ['key'=>'footer_desc', 'value'=>'Distributor piring keramik dan tableware premium terpercaya. Melayani kebutuhan hotel, restoran, catering, dan grosir seluruh Indonesia.','type'=>'text','group'=>'footer','label'=>'Footer Description'],
            ['key'=>'copyright',   'value'=>'© 2016-2026 Pusat Piring Keramik. All rights reserved.','type'=>'text','group'=>'footer','label'=>'Copyright'],
            // Page Heroes (About, Product, Article, Contact)
            ['key'=>'page_about_hero_label',  'value'=>'PROFIL PERUSAHAAN', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Label'],
            ['key'=>'page_about_hero_title',  'value'=>'Mitra Solusi Tableware & Piring Keramik Terpercaya', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Title'],
            ['key'=>'page_about_hero_desc',   'value'=>'UD. Sukses Makmur (Pusat Piring Keramik) hadir untuk menjawab kebutuhan produk piring keramik, porselen, dan tableware berkualitas tinggi di seluruh wilayah Indonesia dengan standar terbaik.', 'type'=>'text','group'=>'page_hero','label'=>'About Hero Description'],

            ['key'=>'page_product_hero_label','value'=>'KATALOG PRODUK', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Label'],
            ['key'=>'page_product_hero_title','value'=>'Katalog Piring Keramik & Tableware Berkualitas', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Title'],
            ['key'=>'page_product_hero_desc', 'value'=>'Jelajahi koleksi piring keramik, mangkuk, cangkir, dan perlengkapan meja makan dari UD. Sukses Makmur untuk resto, hotel, cafe, dan rumah tangga.', 'type'=>'text','group'=>'page_hero','label'=>'Product Hero Description'],

            ['key'=>'page_article_hero_label','value'=>'INFORMASI & TEKNIS', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Label'],
            ['key'=>'page_article_hero_title','value'=>'Wawasan & Artikel Maintenance Transformator', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Title'],
            ['key'=>'page_article_hero_desc', 'value'=>'Pelajari panduan teknis purifikasi oli trafo, prosedur testing & commissioning gardu induk, standar pengujian laboratorium, dan K3 kelistrikan dari PT. Mardika Sarana Engineering.', 'type'=>'text','group'=>'page_hero','label'=>'Article Hero Description'],

            // Article Side Card & Bottom CTA settings
            ['key'=>'page_articles_side_card_label', 'value'=>'KONSULTASI TEKNIS', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Label'],
            ['key'=>'page_articles_side_card_title', 'value'=>'Butuh Layanan Maintenance Trafo?', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Title'],
            ['key'=>'page_articles_side_card_desc',  'value'=>'Tim engineer PT. Mardika Sarana Engineering siap membantu perawatan, filtrasi oli trafo online tanpa downtime, dan pengujian gardu induk di lokasi Anda.', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Description'],
            ['key'=>'page_articles_side_card_btn_text', 'value'=>'Hubungi Tim Engineering', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Button Text'],
            ['key'=>'page_articles_side_card_btn_url',  'value'=>'/contact', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Button URL'],
            ['key'=>'page_articles_side_card_bg_start','value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Start Color'],
            ['key'=>'page_articles_side_card_bg_end',  'value'=>'#1E293B', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card End Color'],
            ['key'=>'page_articles_side_card_bg_dir',  'value'=>'135deg', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Angle'],
            ['key'=>'page_articles_side_card_text_color','value'=>'#FFFFFF', 'type'=>'text','group'=>'page_hero','label'=>'Article Side Card Text Color'],

            ['key'=>'page_articles_cta_label',  'value'=>'KONSULTASI GRATIS', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Label'],
            ['key'=>'page_articles_cta_title',  'value'=>'Optimalkan Keandalan Trafo & Gardu Induk Fasilitas Anda', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Title'],
            ['key'=>'page_articles_cta_desc',   'value'=>'Hubungi teknisi spesialis PT. Mardika Sarana Engineering untuk survei lapangan, pengujian minyak trafo, atau estimasi biaya perawatan komprehensif.', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Description'],
            ['key'=>'page_articles_cta_bg_start','value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Start Color'],
            ['key'=>'page_articles_cta_bg_end',  'value'=>'#0F172A', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA End Color'],
            ['key'=>'page_articles_cta_text_color','value'=>'#FFFFFF', 'type'=>'text','group'=>'page_hero','label'=>'Article Bottom CTA Text Color'],

            ['key'=>'page_contact_hero_label','value'=>'KONTAK KAMI', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Label'],
            ['key'=>'page_contact_hero_title','value'=>'Hubungi UD. Sukses Makmur / Pusat Piring Keramik', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Title'],
            ['key'=>'page_contact_hero_desc', 'value'=>'Tim UD. Sukses Makmur siap membantu menemukan produk piring dan keramik terbaik untuk kebutuhan Anda. Hubungi kami sekarang - respon cepat!', 'type'=>'text','group'=>'page_hero','label'=>'Contact Hero Description'],
            // SEO
            ['key'=>'meta_title_home','value'=>'Pusat Piring Keramik - Distributor Piring Keramik & Tableware HORECA #1',  'type'=>'text','group'=>'seo','label'=>'Meta Title Home'],
            ['key'=>'meta_desc_home', 'value'=>'Distributor resmi piring keramik, mangkuk, dan tableware restoran & hotel. Melayani grosir & eceran seluruh Indonesia. Hubungi WA: 0818-0589-0181.','type'=>'text','group'=>'seo','label'=>'Meta Desc Home'],
        ];
        foreach ($settings as $s) {
            Setting::updateOrCreate(['key' => $s['key']], array_merge($s, ['created_at'=>now(),'updated_at'=>now()]));
        }

        // ── Gallery Projects (Cleared so gallery auto-hides until real images are uploaded) ───────────
        GalleryProject::query()->delete();

        // ── Articles are seeded via MSEArticleSeeder (called at top) ────────────────

        // ── Clients ──────────────────────────────────────────────────
        $clients = [
            ['name'=>'PT. Hotel Indonesia Natour',      'city'=>'Jakarta',      'order'=>1],
            ['name'=>'PT. Aerofood Indonesia',         'city'=>'Jakarta',      'order'=>2],
            ['name'=>'PT. Sari Reksa Restora',          'city'=>'Surabaya',     'order'=>3],
            ['name'=>'PT. Boga Group Indonesia',       'city'=>'Jakarta',      'order'=>4],
        ];
        foreach ($clients as $c) {
            Client::updateOrCreate(['name'=>$c['name']], array_merge($c, [
                'is_active'=>true,'created_at'=>now(),'updated_at'=>now()
            ]));
        }

        // ── Testimonials ─────────────────────────────────────────────
        if (\App\Models\Testimonial::count() === 0) {
            Testimonial::insert([
                [
                    'name'=>'Bambang Sutrisno',
                    'company'=>'Hotel Grand Surabaya',
                    'position'=>'Executive Chef',
                    'content'=>'Pusat Piring Keramik membuktikan diri sebagai supplier tableware keramik yang sangat profesional. Produk piring dan mangkuk berstandar bintang lima yang mereka suplai sangat kokoh, tebal, dan memiliki glazuur mengkilap tahan gores.',
                    'rating'=>5,'is_active'=>1,'order'=>1,'created_at'=>now(),'updated_at'=>now()
                ],
                [
                    'name'=>'Hendra Wijaya',
                    'company'=>'Resto Nusantara Bistro',
                    'position'=>'Operational Manager',
                    'content'=>'Sudah 3 tahun kami mempercayakan suplai piring keramik dan cangkir porselen ke Pusat Piring Keramik. Kualitas barang konsisten, kemasan peti kayu sangat aman, dan harga grosirnya terbaik untuk bisnis F&B.',
                    'rating'=>5,'is_active'=>1,'order'=>2,'created_at'=>now(),'updated_at'=>now()
                ],
                [
                    'name'=>'Agus Firmansyah',
                    'company'=>'Berkah Catering Surabaya',
                    'position'=>'Owner',
                    'content'=>'Pengadaan piranti makan untuk catering pernikahan kami dilayani dengan sangat cepat oleh Pusat Piring Keramik. Piringnya food-grade, tahan bentur, dan tampilan meja prasmanan jadi sangat berkelas.',
                    'rating'=>5,'is_active'=>1,'order'=>3,'created_at'=>now(),'updated_at'=>now()
                ],
            ]);
        }
    }
}

