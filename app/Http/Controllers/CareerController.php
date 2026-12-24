<?php

namespace App\Http\Controllers;

use App\Models\Career;
use App\Models\Setting;

class CareerController extends Controller
{
    public function index()
    {
        $careers  = Career::active()->ordered()->get();
        $settings = Setting::getAllAsArray();
        $comp     = Setting::get('company_name', 'PT. Mardika Sarana Engineering');
        $appUrl   = rtrim(config('app.url', 'https://jasamaintenancetrafo.com'), '/');

        $divisions = [
            ['name' => 'Teknik & Proyek', 'desc' => 'Pembangunan gardu induk dan GIS, transmisi, penarikan kabel, perawatan trafo, pengujian dan komisioning'],
            ['name' => 'Komersial & QHSE', 'desc' => 'Penawaran dan tender, dokumen mutu, serta keselamatan kerja'],
            ['name' => 'Pengadaan & Logistik', 'desc' => 'Pembelian barang, gudang, alat kerja, dan pengiriman ke lokasi proyek'],
            ['name' => 'Keuangan & Pajak', 'desc' => 'Pembukuan, penagihan, dan administrasi pajak'],
            ['name' => 'SDM & Umum', 'desc' => 'Administrasi karyawan, kendaraan, dan layanan kantor'],
        ];

        $faqs = [
            [
                'q' => 'Apakah lulusan nonteknik bisa melamar?',
                'a' => 'Bisa. Selain Teknik & Proyek, ada empat divisi yang membutuhkan kemampuan administrasi: Komersial & QHSE, Pengadaan & Logistik, Keuangan & Pajak, serta SDM & Umum.',
            ],
            [
                'q' => 'Apa saja pekerjaan tim teknik di MSE?',
                'a' => 'Tim teknik MSE menangani Gardu Induk & GIS (sipil, pemasangan peralatan, instalasi elektrikal), Transmisi & Kabel (saluran udara, penarikan kabel tanah & kabel laut), Pengujian & Komisioning, serta Trafo Tenaga (pemasangan, perawatan, pemurnian oli, dan pengujian).',
            ],
            [
                'q' => 'Apakah teknisi perlu sertifikat kompetensi?',
                'a' => 'Tenaga teknik yang bekerja pada usaha ketenagalistrikan wajib memiliki sertifikat kompetensi sesuai Peraturan Menteri ESDM Nomor 6 Tahun 2021. Bila Anda sudah memilikinya, tulis bidang dan jenjangnya di CV.',
            ],
            [
                'q' => 'Di mana lokasi kerjanya?',
                'a' => 'Kantor MSE berada di Surabaya, Jawa Timur. Pekerjaan lapangan mengikuti lokasi proyek maintenance dan uji kelistrikan di berbagai provinsi Indonesia.',
            ],
        ];

        $seo = [
            'title'       => "Karir Teknik dan Administrasi Kelistrikan | {$comp}",
            'description' => "Karir di {$comp} Surabaya: gardu induk, transmisi, kabel, trafo, dan pengujian, serta tender, pengadaan, keuangan, dan SDM. Lihat lowongan aktif dan cara mengirim CV.",
            'keywords'    => 'karir PT Mardika Sarana Engineering, lowongan kerja Surabaya kelistrikan, lowongan maintenance trafo, admin cost estimator, admin keuangan, driver proyek',
            'canonical'   => route('careers.index'),
            'og_image'    => asset('images/karir/gardu-induk.webp'),
        ];

        $jobPostings = [];
        foreach ($careers as $c) {
            $jobPostings[] = $this->buildJobSchema($c, $comp, $appUrl);
        }

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@graph'   => array_merge([
                [
                    '@type'       => 'WebPage',
                    '@id'         => $appUrl . '/karir#webpage',
                    'url'         => $appUrl . '/karir',
                    'name'        => $seo['title'],
                    'description' => $seo['description'],
                    'inLanguage'  => 'id-ID',
                ],
                [
                    '@type'      => 'FAQPage',
                    'mainEntity' => array_map(fn ($f) => [
                        '@type'          => 'Question',
                        'name'           => $f['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                    ], $faqs),
                ],
            ], $jobPostings),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Karir',   'url' => route('careers.index')],
        ];

        return view('careers.index', compact(
            'careers',
            'divisions',
            'faqs',
            'settings',
            'seo',
            'schema',
            'breadcrumbs'
        ));
    }

    public function show(string $slug)
    {
        $career   = Career::active()->where('slug', $slug)->firstOrFail();
        $others   = Career::active()->where('id', '!=', $career->id)->ordered()->get();
        $settings = Setting::getAllAsArray();
        $comp     = Setting::get('company_name', 'PT. Mardika Sarana Engineering');
        $appUrl   = rtrim(config('app.url', 'https://jasamaintenancetrafo.com'), '/');

        $seo = [
            'title'       => $career->meta_title ?: "{$career->title} di {$career->location} | {$comp}",
            'description' => $career->meta_desc ?: $career->summary,
            'keywords'    => $career->meta_keywords ?: "lowongan {$career->title}, karir {$comp}, {$career->location}",
            'canonical'   => route('careers.show', $career->slug),
            'og_image'    => asset('images/karir/gardu-induk.webp'),
        ];

        $schema = json_encode($this->buildJobSchema($career, $comp, $appUrl), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Karir',   'url' => route('careers.index')],
            ['name' => $career->title, 'url' => route('careers.show', $career->slug)],
        ];

        return view('careers.show', compact('career', 'others', 'settings', 'seo', 'schema', 'breadcrumbs'));
    }

    private function buildJobSchema(Career $career, string $comp, string $appUrl): array
    {
        $resHtml = '<p>' . e($career->summary) . '</p>';
        if (!empty($career->responsibilities)) {
            $resHtml .= '<p>Tugas</p><ul>' . implode('', array_map(fn ($r) => '<li>' . e($r) . '</li>', $career->responsibilities)) . '</ul>';
        }
        if (!empty($career->requirements)) {
            $resHtml .= '<p>Syarat</p><ul>' . implode('', array_map(fn ($r) => '<li>' . e($r) . '</li>', $career->requirements)) . '</ul>';
        }

        return [
            '@context'           => 'https://schema.org',
            '@type'              => 'JobPosting',
            'title'              => $career->title,
            'description'        => $resHtml,
            'datePosted'         => optional($career->created_at)->toDateString() ?: date('Y-m-d'),
            'validThrough'       => $career->closing_date ? $career->closing_date->format('Y-m-d') . 'T23:59:59+07:00' : null,
            'employmentType'     => $career->employment_type ?: 'FULL_TIME',
            'hiringOrganization' => [
                '@type'  => 'Organization',
                'name'   => $comp,
                'sameAs' => $appUrl,
                'logo'   => asset('mse-icon.png'),
            ],
            'jobLocation'        => [
                '@type'   => 'Place',
                'address' => [
                    '@type'           => 'PostalAddress',
                    'streetAddress'   => 'Jl. Tenggilis Lama IV No. 54',
                    'addressLocality' => 'Surabaya',
                    'addressRegion'   => 'Jawa Timur',
                    'postalCode'      => '60292',
                    'addressCountry'  => 'ID',
                ],
            ],
            'url'                => route('careers.show', $career->slug),
        ];
    }
}
