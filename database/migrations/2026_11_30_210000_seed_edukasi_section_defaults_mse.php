<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     * Seeds default settings for:
     * 1. Preloader Style Option (Option 1: Classic Minimal, Option 2: Engineering Telemetry HUD)
     * 2. Edukasi & Standar Teknis Showcase Section (matching reference card grid layout, sharp angles, red accents)
     */
    public function up(): void
    {
        $defaults = [
            'preloader_style'      => 'option_2',
            'section_show_edukasi' => '1',
            'edukasi_section_bg'   => '#F8FAFC',
            'edukasi_badge'        => 'Edukasi & Standar Teknis',
            'edukasi_title'        => 'Standar Keandalan & Edukasi Teknis Transformator',
            'edukasi_desc'         => 'Penerapan standar internasional IEC 60422, IEEE, dan SPLN PLN oleh teknisi bersertifikasi menjamin trafo daya Anda beroperasi aman tanpa resiko pemadaman tak terduga.',
            
            // Center Featured Hero Card
            'edukasi_center_image' => 'images/about-featured-default.jpg',
            'edukasi_center_badge' => 'IEC 60422 & SPLN',
            'edukasi_center_quote' => 'Purifikasi minyak trafo secara online menjaga kontinuitas listrik pabrik 24/7 dengan tegangan tembus minyak kembali optimal >60 kV.',
            'edukasi_center_name'  => 'Drs. Eko Prasetyo',
            'edukasi_center_role'  => 'Field Engineering Director',
            'edukasi_center_avatar'=> '',

            // Left Stack
            'edukasi_c1_quote'     => 'Uji dielektrik minyak trafo wajib dilakukan berkala untuk mendeteksi kontaminasi kelembapan dan partikel sebelum terjadi breakdown isolasi listrik.',
            'edukasi_c1_name'      => 'Ir. Hendra Kusuma',
            'edukasi_c1_role'      => 'Lead High Voltage Specialist',
            'edukasi_c1_avatar'    => '',

            'edukasi_c2_quote'     => 'Analisis Dissolved Gas Analysis (DGA) metode Duval Triangle membaca fenomena thermal fault dan partial discharge secara presisi tanpa memadamkan operasi.',
            'edukasi_c2_name'      => 'Bambang Sutrisno',
            'edukasi_c2_role'      => 'DGA Diagnostic Engineer',
            'edukasi_c2_avatar'    => '',

            // Right Stack
            'edukasi_c3_quote'     => 'Standar IEC 60422 menetapkan batas kritis kelembapan oli <15 ppm. Filtrasi vakum ganda kami mampu memurnikan kelembapan hingga level prima <10 ppm.',
            'edukasi_c3_name'      => 'Faisal Rahman',
            'edukasi_c3_role'      => 'Quality Assurance Tech',
            'edukasi_c3_avatar'    => '',

            'edukasi_c4_quote'     => 'Penggantian packing & gasket NBR anti-bocor berkualitas tinggi mencegah rembesan oli dan degradasi oksidasi udara luar secara permanen.',
            'edukasi_c4_name'      => 'Andi Wijaya, S.T.',
            'edukasi_c4_role'      => 'Transformer Overhaul Lead',
            'edukasi_c4_avatar'    => '',
        ];

        foreach ($defaults as $key => $val) {
            $exists = DB::table('settings')->where('key', $key)->exists();
            if (!$exists) {
                DB::table('settings')->insert([
                    'key'        => $key,
                    'value'      => $val,
                    'type'       => (str_contains($key, 'desc') || str_contains($key, 'quote')) ? 'textarea' : 'text',
                    'group'      => 'page_management',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No-op to preserve customer settings
    }
};
