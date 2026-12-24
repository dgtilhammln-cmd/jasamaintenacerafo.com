<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Setting;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $category = trim((string) $request->query('category', ''));
        $year     = trim((string) $request->query('year', ''));
        $search   = trim((string) $request->query('q', ''));

        $baseQuery = Project::active();

        $categories = Project::active()
            ->selectRaw('category, COUNT(*) as total')
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->groupBy('category')
            ->orderByDesc('total')
            ->get();

        $years = Project::active()
            ->selectRaw('year, COUNT(*) as total')
            ->whereNotNull('year')
            ->groupBy('year')
            ->orderByDesc('year')
            ->get();

        $query = clone $baseQuery;

        if ($category !== '' && strtolower($category) !== 'all') {
            $query->where('category', $category);
        }

        if ($year !== '' && strtolower($year) !== 'all' && is_numeric($year)) {
            $query->where('year', (int) $year);
        }

        if ($search !== '') {
            $like = '%' . $search . '%';
            $query->where(function ($sub) use ($like) {
                $sub->where('title', 'like', $like)
                    ->orWhere('client', 'like', $like)
                    ->orWhere('location', 'like', $like)
                    ->orWhere('summary', 'like', $like)
                    ->orWhere('category', 'like', $like);
            });
        }

        $projects = $query->ordered()->paginate(24)->withQueryString();
        $totalAll = Project::active()->count();
        $minYear  = Project::active()->whereNotNull('year')->min('year') ?: 1993;
        $maxYear  = Project::active()->whereNotNull('year')->max('year') ?: (int) date('Y');

        $clientCount = Project::active()
            ->whereNotNull('client')
            ->where('client', '!=', '')
            ->distinct('client')
            ->count('client');

        $provinceCount = Project::active()
            ->whereNotNull('location')
            ->where('location', '!=', '')
            ->pluck('location')
            ->map(function ($loc) {
                $parts = explode(',', (string) $loc);
                return strtoupper(trim((string) end($parts)));
            })
            ->filter()
            ->unique()
            ->count();

        $settings = Setting::getAllAsArray();
        $statsHoverBg = !empty($settings['about_stats_hover_bg'])
            ? asset('storage/' . $settings['about_stats_hover_bg'])
            : asset('images/stats-hover-bg-default.jpg');
        $comp     = Setting::get('company_name', 'PT. Mardika Sarana Engineering');
        $appUrl   = rtrim(config('app.url', 'https://jasamaintenancetrafo.com'), '/');

        $titleSuffix = [];
        if ($category !== '' && strtolower($category) !== 'all') {
            $titleSuffix[] = $category;
        }
        if ($year !== '' && strtolower($year) !== 'all') {
            $titleSuffix[] = 'Tahun ' . $year;
        }
        $suffixStr = !empty($titleSuffix) ? ' — ' . implode(' ', $titleSuffix) : '';

        $seo = [
            'title'       => "Portofolio & Track Record Proyek Kelistrikan{$suffixStr} | {$comp}",
            'description' => "Daftar lengkap {$totalAll}+ track record proyek {$comp} ({$minYear}–{$maxYear}): maintenance trafo, purifikasi oli online, testing & commissioning, gardu induk 150 kV / 500 kV di seluruh Indonesia.",
            'keywords'    => 'proyek maintenance trafo, portofolio PT Mardika Sarana Engineering, proyek gardu induk PLN, purifikasi oli trafo Indonesia, testing commissioning transformator',
            'canonical'   => route('projects.index'),
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/' . $settings['og_image_default']) : asset('images/about-featured-default.jpg'),
        ];

        $itemList = [];
        foreach ($projects as $idx => $proj) {
            $itemList[] = [
                '@type'    => 'ListItem',
                'position' => $idx + 1,
                'name'     => $proj->title,
                'url'      => route('projects.show', $proj->slug),
            ];
        }

        $faqs = [
            [
                'q' => 'Berapa total pengalaman proyek kelistrikan dan transformator PT. Mardika Sarana Engineering?',
                'a' => "Tercatat {$totalAll}+ proyek terlaksana secara terdokumentasi sejak tahun {$minYear} hingga {$maxYear}, mencakup maintenance trafo, filtrasi/purifikasi oli online, uji laboratorium DGA & BDV, konstruksi gardu induk, hingga testing & commissioning.",
            ],
            [
                'q' => 'Wilayah mana saja yang pernah ditangani dalam portofolio proyek MSE?',
                'a' => 'Tim engineer dan armada mobilisasi MSE menjangkau seluruh Indonesia — mulai dari Jawa Timur, Jawa Tengah, Jawa Barat, DKI Jakarta, Bali, Sumatera, Kalimantan, Sulawesi, Maluku, hingga Papua — untuk fasilitas PLN, PLTU/PLTGU, kawasan industri, dan pabrik.',
            ],
            [
                'q' => 'Apakah pekerjaan proyek mengacu pada standar keselamatan dan mutu internasional?',
                'a' => 'Ya. Setiap proyek dilaksanakan dengan mengacu pada sistem manajemen mutu ISO 9001, lingkungan ISO 14001, keselamatan kerja ISO 45001, standar SPLN/PLN, serta pedoman IEC 60422 & IEEE C57.',
            ],
        ];

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@graph'   => [
                [
                    '@type'       => 'CollectionPage',
                    '@id'         => $appUrl . '/projects#webpage',
                    'url'         => $appUrl . '/projects',
                    'name'        => $seo['title'],
                    'description' => $seo['description'],
                    'inLanguage'  => 'id-ID',
                    'about'       => [
                        '@type' => 'Organization',
                        'name'  => $comp,
                        'url'   => $appUrl,
                    ],
                ],
                [
                    '@type'           => 'ItemList',
                    'name'            => 'Track Record Proyek ' . $comp,
                    'numberOfItems'   => $projects->total(),
                    'itemListElement' => $itemList,
                ],
                [
                    '@type'      => 'FAQPage',
                    'mainEntity' => array_map(fn ($f) => [
                        '@type'          => 'Question',
                        'name'           => $f['q'],
                        'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
                    ], $faqs),
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Proyek',  'url' => route('projects.index')],
        ];

        return view('projects.index', compact(
            'projects',
            'categories',
            'years',
            'category',
            'year',
            'search',
            'totalAll',
            'clientCount',
            'provinceCount',
            'statsHoverBg',
            'minYear',
            'maxYear',
            'faqs',
            'settings',
            'seo',
            'schema',
            'breadcrumbs'
        ));
    }

    public function show(string $slug)
    {
        $project = Project::active()->where('slug', $slug)->firstOrFail();

        $related = Project::active()
            ->where('id', '!=', $project->id)
            ->where('category', $project->category)
            ->ordered()
            ->limit(6)
            ->get();

        if ($related->count() < 6) {
            $more = Project::active()
                ->where('id', '!=', $project->id)
                ->whereNotIn('id', $related->pluck('id'))
                ->ordered()
                ->limit(6 - $related->count())
                ->get();
            $related = $related->concat($more);
        }

        $settings = Setting::getAllAsArray();
        $comp     = Setting::get('company_name', 'PT. Mardika Sarana Engineering');
        $appUrl   = rtrim(config('app.url', 'https://jasamaintenancetrafo.com'), '/');

        $seoTitle = $project->meta_title ?: ($project->title . ' | Proyek ' . $comp);
        $seoDesc  = $project->meta_desc ?: ($project->description ?: "{$project->title} untuk {$project->client} di {$project->location}.");

        $seo = [
            'title'       => $seoTitle,
            'description' => $seoDesc,
            'keywords'    => $project->meta_keywords ?: "proyek {$project->category}, {$project->client}, {$project->location}, {$comp}",
            'canonical'   => route('projects.show', $project->slug),
            'og_type'     => 'article',
            'og_image'    => $project->image_url ?: (!empty($settings['og_image_default']) ? asset('storage/' . $settings['og_image_default']) : asset('images/about-featured-default.jpg')),
        ];

        $highlights = is_array($project->highlights) && !empty($project->highlights)
            ? $project->highlights
            : [
                'Pelaksanaan pekerjaan sesuai standar teknis K3, IEC, IEEE, dan SPLN',
                'Pengujian dan kalibrasi alat ukur tersertifikasi untuk keandalan aset listrik',
                'Laporan teknis lengkap, hasil uji, serta rekomendasi tindak lanjut',
            ];

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@graph'   => [
                [
                    '@type'           => 'CreativeWork',
                    '@id'             => route('projects.show', $project->slug) . '#project',
                    'name'            => $project->title,
                    'description'     => $seoDesc,
                    'url'             => route('projects.show', $project->slug),
                    'inLanguage'      => 'id-ID',
                    'about'           => $project->category,
                    'temporalCoverage'=> $project->year ? (string) $project->year : null,
                    'spatialCoverage' => [
                        '@type' => 'Place',
                        'name'  => $project->location ?: 'Indonesia',
                    ],
                    'provider'        => [
                        '@type' => 'Organization',
                        'name'  => $comp,
                        'url'   => $appUrl,
                    ],
                    'sponsor'         => $project->client ? [
                        '@type' => 'Organization',
                        'name'  => $project->client,
                    ] : null,
                ],
                [
                    '@type'           => 'Service',
                    'serviceType'     => $project->category,
                    'name'            => $project->title,
                    'provider'        => ['@type' => 'Organization', 'name' => $comp, 'url' => $appUrl],
                    'areaServed'      => ['@type' => 'Place', 'name' => $project->location ?: 'Indonesia'],
                ],
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Proyek',  'url' => route('projects.index')],
            ['name' => $project->title, 'url' => route('projects.show', $project->slug)],
        ];

        return view('projects.show', compact(
            'project',
            'highlights',
            'related',
            'settings',
            'seo',
            'schema',
            'breadcrumbs'
        ));
    }
}
