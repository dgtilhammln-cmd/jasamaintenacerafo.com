<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Setting;

class SeoSeeder extends Seeder
{
    public function run(): void
    {
        $companyName = Setting::get('company_name', 'PT. Mardika Sarana Engineering');

        $seo = [
            'home' => [
                'title'    => $companyName . ' | Jasa Konstruksi Kelistrikan & Maintenance Trafo',
                'desc'     => 'PT. Mardika Sarana Engineering - penyedia jasa konstruksi gardu induk, filtrasi minyak trafo online, testing & commissioning, serta overhaul transformator daya berstandar ISO sejak 1982.',
                'keywords' => 'maintenance trafo, jasa filtrasi minyak trafo, purifikasi oli trafo online, konstruksi gardu induk, testing commissioning gardu induk, treatment minyak isolasi, overhaull trafo surabaya, pt mardika sarana engineering',
            ],
            'about' => [
                'title'    => 'Tentang ' . $companyName . ' | Kontraktor Kelistrikan & Trafo Sejak 1982',
                'desc'     => 'Profil PT. Mardika Sarana Engineering, perusahaan spesialis konstruksi kelistrikan tegangan menengah & tinggi serta pemeliharaan transformator terpercaya untuk PLN dan industri nasional.',
                'keywords' => 'profil pt mse, kontraktor gardu induk pln, perusahaan maintenance trafo surabaya, sejarah pt mardika sarana engineering, spesialis kelistrikan tegangan tinggi',
            ],
            'services' => [
                'title'    => 'Layanan Maintenance Trafo & Gardu Induk | ' . $companyName,
                'desc'     => 'Layanan komprehensif: filtrasi minyak transformator online, testing commissioning relai proteksi, gas SF6, pengujian laboratorium oli trafo, dan pengadaan komponen trafo.',
                'keywords' => 'layanan maintenance trafo, pemeliharaan gardu induk, pengujian oli trafo lab, dga test, breakdown voltage test trafo, sewa oil purifier, jasa purifikasi minyak trafo',
            ],
            'gallery' => [
                'title'    => 'Dokumentasi Proyek & Portofolio | ' . $companyName,
                'desc'     => 'Portofolio pelaksanaan proyek konstruksi gardu induk, komisioning GIS/AIS, dan pemeliharaan transformator tenaga untuk utilitas dan industri di seluruh Indonesia.',
                'keywords' => 'proyek gardu induk, dokumentasi maintenance trafo, portofolio pt mse, commissioning trafo pln, proyek filtrasi minyak trafo',
            ],
            'articles' => [
                'title'    => 'Wawasan Teknis Transformator & Gardu Induk | ' . $companyName,
                'desc'     => 'Artikel, panduan teknis purifikasi oli trafo, prosedur testing & commissioning gardu induk, standar pengujian laboratorium, dan K3 kelistrikan dari ' . $companyName . '.',
                'keywords' => 'artikel trafo, panduan purifikasi oli trafo, standar iec transformator, prosedur dga trafo, pengujian relai proteksi gardu induk, edukasi kelistrikan industri',
            ],
            'contact' => [
                'title'    => 'Hubungi Kami - Konsultasi Teknis & Penawaran | ' . $companyName,
                'desc'     => 'Hubungi tim engineer PT. Mardika Sarana Engineering untuk konsultasi teknis, survei lapangan, dan penawaran biaya perawatan trafo atau proyek kelistrikan Anda.',
                'keywords' => 'kontak pt mardika sarana engineering, alamat mse surabaya, no telp jasa maintenance trafo, wa teknisi trafo, email office mse, penawaran harga filtrasi trafo',
            ],
        ];

        foreach ($seo as $page => $data) {
            Setting::set('meta_title_'    . $page, $data['title'],    'text',     'seo');
            Setting::set('meta_desc_'     . $page, $data['desc'],     'textarea', 'seo');
            Setting::set('meta_keywords_' . $page, $data['keywords'], 'text',     'seo');
        }

        if ($this->command) {
            $this->command->info('SEO settings seeded untuk target market Hotel, Restoran, Kafe, dan Katering B2B.');
        }
    }
}
