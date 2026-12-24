<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use App\Models\Service;
use App\Models\GalleryProject;
use App\Models\Project;
use App\Models\Article;
use App\Models\Client;
use App\Models\Testimonial;
use App\Models\WaSetting;
use App\Models\HeroSlide;

class HomeController extends Controller
{
    public function index()
    {
        $settings     = Setting::getAllAsArray();

        // Product Catalog custom display settings (rows, columns, latest vs manual)
        $displayType  = $settings['product_display_type'] ?? 'latest';
        $gridRows     = max(1, (int)($settings['product_grid_rows'] ?? 2));
        $gridCols     = max(1, (int)($settings['product_grid_cols'] ?? 4));
        $limit        = $gridRows * $gridCols;

        if ($displayType === 'manual' && !empty($settings['product_manual_ids'])) {
            $manualIds = is_array($settings['product_manual_ids'])
                ? $settings['product_manual_ids']
                : json_decode($settings['product_manual_ids'], true);

            if (!empty($manualIds) && is_array($manualIds)) {
                $products = Service::active()
                    ->whereIn('id', $manualIds)
                    ->get()
                    ->sortBy(function ($item) use ($manualIds) {
                        return array_search($item->id, $manualIds);
                    })
                    ->values()
                    ->take($limit);
            } else {
                $products = Service::active()->latest()->limit($limit)->get();
            }
        } else {
            $products = Service::active()->latest()->limit($limit)->get();
        }
        $gallery      = GalleryProject::active()->ordered()->limit(8)->get();
        $featuredProjects = \Illuminate\Support\Facades\Schema::hasTable('projects')
            ? Project::active()->ordered()->limit(6)->get()
            : collect();
        $totalProjectsCount = \Illuminate\Support\Facades\Schema::hasTable('projects')
            ? Project::active()->count()
            : 0;
        $articles     = Article::published()->latest()->limit(3)->get();
        $clients      = Client::active()->ordered()->get();
        $testimonials = Testimonial::active()->ordered()->get()->unique('name');
        $wa           = WaSetting::primary();
        $heroSlides   = HeroSlide::active()->ordered()->limit(5)->get();

        if ($heroSlides->count() === 0) {
            HeroSlide::create([
                'title'        => "Solusi Konstruksi & Maintenance\nTransformator Terpercaya",
                'subtitle'     => 'PT. Mardika Sarana Engineering',
                'description'  => 'Layanan konstruksi gardu induk, filtrasi & purifikasi minyak trafo, serta testing & commissioning berpengalaman sejak 1982.',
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
            ]);
            HeroSlide::create([
                'title'        => "Filtrasi & Purifikasi Minyak Trafo\nHigh Vacuum Oil Purifier",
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
            ]);
            HeroSlide::create([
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
            ]);
            $heroSlides = HeroSlide::active()->ordered()->limit(5)->get();
        }

        $comp    = Setting::get('company_name', config('app.name'));
        $tagline = Setting::get('company_tagline', '');
        $seo = [
            'title'       => $settings['meta_title_home'] ?? ($comp . ($tagline ? ' — ' . $tagline : '')),
            'description' => $settings['meta_desc_home']  ?? ($tagline ?: $comp),
            'keywords'    => $settings['meta_keywords_home'] ?? '',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('favicon.ico')),
            'canonical'   => route('home'),
        ];

        return view('home.index', compact('settings', 'products', 'gallery', 'featuredProjects', 'totalProjectsCount', 'articles', 'clients', 'testimonials', 'wa', 'seo', 'heroSlides'));
    }
}
