<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\Setting;
use App\Models\WaSetting;
use App\Models\Testimonial;

class ServiceController extends Controller
{
    public function index()
    {
        $categories = ServiceCategory::all();
        $query = Service::active()->ordered();

        // 1. Search filter
        $search = trim(request('q', ''));
        if ($search !== '') {
            $query->where(function($w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                  ->orWhere('short_desc', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if (request()->has('category')) {
            $catSlug = request()->get('category');
            if ($catSlug !== 'all') {
                $categoryExists = ServiceCategory::where('slug', $catSlug)->exists();
                if ($categoryExists) {
                    return redirect()->route('products.category', array_merge(['slug' => $catSlug], request()->query()), 301);
                }
            }
        }

        $services = $query->paginate(12)->withQueryString();

        // AJAX / Infinite Scroll / Live Search response
        if (request()->ajax() || request()->wantsJson() || request('ajax') == '1') {
            return response()->json([
                'html'         => view('services._items', compact('services'))->render(),
                'hasMorePages' => $services->hasMorePages(),
                'nextPageUrl'  => $services->nextPageUrl(),
                'total'        => $services->total(),
                'countText'    => $services->total() > 0 
                    ? "Menampilkan <strong>" . ($services->firstItem() ?? 0) . "–" . ($services->lastItem() ?? 0) . "</strong> dari <strong>{$services->total()}</strong> layanan"
                    : "Tidak ada layanan ditemukan",
            ]);
        }

        $settings = Setting::getAllAsArray();

        $comp    = Setting::get('company_name', config('app.name'));
        $tagline = Setting::get('company_tagline', '');

        $seo = [
            'title'       => $settings['meta_title_services'] ?? ('Layanan Kami | ' . $comp),
            'description' => $settings['meta_desc_services'] ?? ($tagline ?: ('Layanan Maintenance & Rekayasa Trafo ' . $comp)),
            'keywords'    => $settings['meta_keywords_services'] ?? '',
            'og_image'    => !empty($settings['og_image_default']) ? asset('storage/'.$settings['og_image_default']) : (!empty($settings['logo']) ? asset('storage/'.$settings['logo']) : asset('images/og-default.jpg')),
            'canonical'   => route('products'),
        ];

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'ItemList',
            'name'     => 'Layanan ' . $comp,
            'url'      => route('products'),
            'itemListElement' => $services->map(function($s, $i) {
                return [
                    '@type'    => 'ListItem',
                    'position' => $i + 1,
                    'name'     => $s->name,
                    'url'      => route('products.show', $s->slug),
                ];
            })->toArray(),
        ]);

        return view('services.index', compact('services', 'categories', 'settings', 'seo', 'schema'));
    }

    public function category(string $slug)
    {
        $activeCategory = ServiceCategory::where('slug', $slug)->firstOrFail();
        $categories     = ServiceCategory::all();
        $query          = Service::active()->ordered()
            ->whereHas('category', function($q) use ($slug) {
                $q->where('slug', $slug);
            });

        // Search filter within category
        $search = trim(request('q', ''));
        if ($search !== '') {
            $query->where(function($w) use ($search) {
                $w->where('name', 'like', "%{$search}%")
                  ->orWhere('short_desc', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $services = $query->paginate(12)->withQueryString();

        // AJAX / Infinite Scroll / Live Search response
        if (request()->ajax() || request()->wantsJson() || request('ajax') == '1') {
            return response()->json([
                'html'         => view('services._items', compact('services'))->render(),
                'hasMorePages' => $services->hasMorePages(),
                'nextPageUrl'  => $services->nextPageUrl(),
                'total'        => $services->total(),
                'countText'    => $services->total() > 0 
                    ? "Menampilkan <strong>" . ($services->firstItem() ?? 0) . "–" . ($services->lastItem() ?? 0) . "</strong> dari <strong>{$services->total()}</strong> layanan"
                    : "Tidak ada layanan ditemukan",
            ]);
        }

        $settings = Setting::getAllAsArray();
        $comp     = Setting::get('company_name', config('app.name'));

        $rawCatImg = $activeCategory->image;
        if (!empty($rawCatImg)) {
            $catOgImage = str_starts_with($rawCatImg, 'http') ? $rawCatImg : asset('storage/' . ltrim($rawCatImg, '/'));
        } else {
            $catOgImage = !empty($settings['og_image_default']) ? asset('storage/' . ltrim($settings['og_image_default'], '/')) : (!empty($settings['logo']) ? asset('storage/' . ltrim($settings['logo'], '/')) : asset('images/footer-logo-mse.png'));
        }

        $seo = [
            'title'       => (!empty($activeCategory->meta_title) ? $activeCategory->meta_title : ($activeCategory->name . ' | ' . $comp)),
            'description' => (!empty($activeCategory->meta_desc) ? $activeCategory->meta_desc : ($activeCategory->description ?: ('Temukan layanan ' . $activeCategory->name . ' profesional dari ' . $comp))),
            'keywords'    => $activeCategory->meta_keywords ?? ($activeCategory->name . ', ' . $comp),
            'og_image'    => $catOgImage,
            'canonical'   => route('products.category', $slug),
        ];

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'ItemList',
            'name'     => 'Kategori ' . $activeCategory->name . ' - ' . $comp,
            'url'      => route('products.category', $slug),
            'itemListElement' => $services->map(function($s, $i) {
                return [
                    '@type'    => 'ListItem',
                    'position' => $i + 1,
                    'name'     => $s->name,
                    'url'      => route('products.show', $s->slug),
                ];
            })->toArray(),
        ]);

        return view('services.index', compact('services', 'categories', 'activeCategory', 'settings', 'seo', 'schema'));
    }

    public function show(string $slug)
    {
        // Check if the slug belongs to a category first to preserve legacy SEO URLs with 301 redirect
        $category = ServiceCategory::where('slug', $slug)->first();
        if ($category) {
            return redirect()->route('products.category', $slug, 301);
        }

        $service      = Service::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $settings     = Setting::getAllAsArray();
        $wa           = WaSetting::primary();
        $related      = Service::active()->ordered()->where('id', '!=', $service->id)->limit(4)->get();
        $testimonials = Testimonial::active()->ordered()->get()->unique('name');

        $rawServiceImg = !empty($service->og_image) ? $service->og_image : $service->image;
        if (!empty($rawServiceImg)) {
            $productOgImage = str_starts_with($rawServiceImg, 'http')
                ? $rawServiceImg
                : asset('storage/' . ltrim($rawServiceImg, '/'));
        } else {
            $productOgImage = $service->image_url;
        }

        $comp = Setting::get('company_name', config('app.name'));
        $seo = [
            'title'       => !empty(trim($service->meta_title ?? '')) ? trim($service->meta_title) : ($service->name . ' | Jasa Maintenance Trafo ' . $comp),
            'description' => !empty(trim($service->meta_desc ?? '')) ? trim($service->meta_desc) : strip_tags($service->short_desc ?: ($service->name . ' - Layanan spesialis pemeliharaan transformator dan rekayasa kelistrikan oleh ' . $comp)),
            'keywords'    => $service->meta_keywords ?? ($service->name . ', maintenance trafo, rekayasa kelistrikan'),
            'og_image'    => $productOgImage,
            'canonical'   => route('products.show', $slug),
        ];

        $faq = is_array($service->faqs) ? $service->faqs : [];

        $serviceImage = $productOgImage;

        $schema = json_encode([
            [
                '@context'    => 'https://schema.org',
                '@type'       => 'Product',
                'name'        => $service->name,
                'image'       => [$serviceImage],
                'description' => strip_tags($service->short_desc ?: $service->name . ' - ' . Setting::get('company_name', config('app.name'))),
                'sku'         => 'PRG-' . str_pad($service->id, 4, '0', STR_PAD_LEFT),
                'mpn'         => 'PRG-' . strtoupper(substr($service->slug, 0, 8)),
                'url'         => route('products.show', $slug),
                'brand'       => ['@type' => 'Brand', 'name' => Setting::get('company_name', config('app.name'))],
                'offers'      => [
                    '@type'         => 'AggregateOffer',
                    'priceCurrency' => 'IDR',
                    'lowPrice'      => '1500000',
                    'highPrice'     => '5000000',
                    'offerCount'    => '3',
                    'availability'  => 'https://schema.org/InStock',
                    'url'           => route('products.show', $slug),
                ],
                'aggregateRating' => (function() use ($testimonials) {
                    $count = $testimonials->count();
                    if ($count === 0) {
                        return ['@type' => 'AggregateRating', 'ratingValue' => '4.9', 'reviewCount' => '120', 'bestRating' => '5', 'worstRating' => '1'];
                    }
                    $avg = round($testimonials->avg('rating') ?? 5, 1);
                    return ['@type' => 'AggregateRating', 'ratingValue' => (string)$avg, 'reviewCount' => (string)$count, 'bestRating' => '5', 'worstRating' => '1'];
                })(),
                'review' => $testimonials->take(5)->map(fn($t) => [
                    '@type'        => 'Review',
                    'reviewRating' => ['@type' => 'Rating', 'ratingValue' => (string)($t->rating ?? 5), 'bestRating' => '5'],
                    'author'       => ['@type' => 'Person', 'name' => $t->name],
                    'reviewBody'   => $t->content,
                ])->toArray(),
            ],
            [
                '@context'   => 'https://schema.org',
                '@type'      => 'FAQPage',
                'mainEntity' => collect($faq)->map(fn($item) => [
                    '@type'          => 'Question',
                    'name'           => $item['q'] ?? '',
                    'acceptedAnswer' => ['@type' => 'Answer', 'text' => $item['a'] ?? ''],
                ])->toArray(),
            ],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        $breadcrumbs = [
            ['name' => 'Beranda', 'url' => route('home')],
            ['name' => 'Layanan', 'url' => route('products')],
            ['name' => $service->name, 'url' => route('products.show', $slug)],
        ];

        return view('services.show', compact('service', 'settings', 'related', 'wa', 'seo', 'schema', 'faq', 'breadcrumbs', 'testimonials'));
    }
}
