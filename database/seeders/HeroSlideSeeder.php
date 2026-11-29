<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\HeroSlide;

class HeroSlideSeeder extends Seeder
{
    /**
     * Seed 3 Hero Slides untuk homepage PT. Mardika Sarana Engineering.
     * Upload gambar via: Admin -> Page Management -> Tab "Hero Section" -> Edit slide.
     */
    public function run(): void
    {
        // Hapus data lama agar tidak duplikat jika dijalankan ulang
        HeroSlide::truncate();

        $slides = [
            [
                'title'        => "Solusi Konstruksi & Maintenance\nTransformator Terpercaya",
                'subtitle'     => 'PT. Mardika Sarana Engineering',
                'description'  => 'Layanan konstruksi gardu induk, filtrasi minyak trafo online tanpa downtime, serta testing & commissioning berpengalaman sejak 1982.',
                'tags'         => 'Maintenance Trafo, Filtrasi Minyak, Gardu Induk, Testing Commissioning, ISO Certified',
                'stat_1_value' => '40+',
                'stat_1_label' => 'Tahun Pengalaman',
                'stat_2_value' => '300+',
                'stat_2_label' => 'Klien Industri',
                'stat_3_value' => '500+',
                'stat_3_label' => 'Unit Trafo Ditangani',
                'order'        => 1,
                'is_active'    => true,
                'image'        => null,
            ],
            [
                'title'        => "Filtrasi Minyak Trafo Online\nTanpa Pemadaman Listrik",
                'subtitle'     => 'High Vacuum Oil Purifier',
                'description'  => 'Meningkatkan breakdown voltage dan keandalan dielektrik minyak trafo menggunakan unit degasifikasi vakum modern tanpa mengganggu operasional.',
                'tags'         => 'Purifikasi Minyak, Breakdown Voltage, Uji DGA, Treatment Oli, Live Trafo',
                'stat_1_value' => '100%',
                'stat_1_label' => 'Online Treatment',
                'stat_2_value' => '80 kV',
                'stat_2_label' => 'Tegangan Tembus',
                'stat_3_value' => '24/7',
                'stat_3_label' => 'Siap Mobilisasi',
                'order'        => 2,
                'is_active'    => true,
                'image'        => null,
            ],
            [
                'title'        => "Testing & Commissioning Gardu Induk\nStandar PLN & IEC",
                'subtitle'     => 'Spesialis Tegangan Tinggi TM/TT',
                'description'  => 'Pengujian relai proteksi, gas SF6, tahanan isolasi, dan komisioning gardu induk GIS/AIS untuk utilitas dan industri berat di seluruh Indonesia.',
                'tags'         => 'Gardu Induk GIS AIS, Relai Proteksi, Uji SF6, Tegangan Tinggi, Standar IEC',
                'stat_1_value' => '1982',
                'stat_1_label' => 'Tahun Berdiri',
                'stat_2_value' => 'ISO',
                'stat_2_label' => 'Sertifikasi K3 & Mutu',
                'stat_3_value' => 'Nasional',
                'stat_3_label' => 'Jangkauan Proyek',
                'order'        => 3,
                'is_active'    => true,
                'image'        => null,
            ],
        ];

        foreach ($slides as $data) {
            HeroSlide::create($data);
        }

        $this->command->info('[OK] HeroSlideSeeder: 3 slide hero MSE berhasil dibuat.');
        $this->command->info('     Upload gambar via Admin -> Page Management -> tab Hero Section.');
    }
}
