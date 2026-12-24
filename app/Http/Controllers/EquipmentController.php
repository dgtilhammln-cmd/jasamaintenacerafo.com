<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EquipmentController extends Controller
{
    private function fetchAllActive()
    {
        try {
            if (Schema::hasTable('equipments')) {
                if (Equipment::count() === 0) {
                    try {
                        (new \Database\Seeders\EquipmentSeeder())->run();
                    } catch (\Throwable $seederErr) {
                    }
                }
                $rows = Equipment::where('is_active', true)->orderBy('order', 'asc')->orderBy('id', 'asc')->get();
                if ($rows->isNotEmpty()) {
                    return $rows;
                }
            }
        } catch (\Throwable $e) {
        }

        return Equipment::getStaticFallbackList();
    }

    public function index(Request $request)
    {
        $allEquipments = $this->fetchAllActive();

        $search = trim((string) $request->get('q', ''));
        $selectedCategory = trim((string) $request->get('category', 'all'));
        $selectedBrand = trim((string) $request->get('brand', 'all'));

        // Category counts across all active items
        $categoryCounts = $allEquipments
            ->filter(fn($item) => !empty($item->category))
            ->groupBy('category')
            ->map(fn($group) => $group->count());

        $preferredOrder = [
            'Perlengkapan Perawatan',
            'Alat Uji',
            'Alat Kabel',
            'Transmisi',
            'Alat Perawatan',
            'Las',
            'Mesin Oli dan Vakum',
            'Tangki',
            'Genset',
        ];
        $categories = collect($preferredOrder)
            ->filter(fn($cat) => $categoryCounts->has($cat))
            ->merge($categoryCounts->keys()->diff($preferredOrder))
            ->map(fn($cat) => (object) ['name' => $cat, 'total' => $categoryCounts->get($cat)])
            ->values();

        // Filter items
        $equipments = $allEquipments;
        if ($search !== '') {
            $s = mb_strtolower($search);
            $equipments = $equipments->filter(function ($item) use ($s) {
                return str_contains(mb_strtolower((string) ($item->name ?? '')), $s)
                    || str_contains(mb_strtolower((string) ($item->brand ?? '')), $s)
                    || str_contains(mb_strtolower((string) ($item->model_type ?? '')), $s)
                    || str_contains(mb_strtolower((string) ($item->category ?? '')), $s)
                    || str_contains(mb_strtolower((string) ($item->specs ?? '')), $s)
                    || str_contains(mb_strtolower((string) ($item->description ?? '')), $s);
            });
        }
        if ($selectedCategory !== '' && strtolower($selectedCategory) !== 'all') {
            $equipments = $equipments->filter(fn($item) => strcasecmp((string) $item->category, $selectedCategory) === 0);
        }
        if ($selectedBrand !== '' && strtolower($selectedBrand) !== 'all') {
            $equipments = $equipments->filter(fn($item) => strcasecmp((string) $item->brand, $selectedBrand) === 0);
        }

        $equipments = $equipments->values();
        $cardItems  = $equipments->filter(fn($item) => !empty(trim((string) ($item->image ?? ''))))->values();
        $listItems  = $equipments->filter(fn($item) => empty(trim((string) ($item->image ?? ''))))->values();
        $totalAll   = $allEquipments->count();

        $settings  = Setting::getAllAsArray();
        $comp      = Setting::get('company_name', config('app.name', 'PT. Mardika Sarana Engineering'));
        $pageTitle = 'Peralatan Maintenance & Uji Trafo | ' . $comp;
        $pageDesc  = "Mesin pemurni oli trafo, alat uji trafo, dan alat uji proteksi milik {$comp} ({$totalAll} unit terkalibrasi berkala).";
        $firstImg  = optional($cardItems->first())->image;
        $ogImg     = $firstImg ? asset($firstImg) : asset('mse-icon.png');

        $seo = [
            'title'       => $pageTitle,
            'description' => $pageDesc,
            'keywords'    => 'peralatan pengujian trafo, alat uji transformator, pemurni oli trafo, kato klvc, megger, tettex midas, omicron, isa, ' . strtolower($comp),
            'og_image'    => $ogImg,
            'canonical'   => route('equipment'),
        ];

        $schema = json_encode([
            '@context'        => 'https://schema.org',
            '@type'           => 'ItemList',
            'name'            => 'Peralatan ' . $comp,
            'description'     => $pageDesc,
            'url'             => route('equipment'),
            'numberOfItems'   => $equipments->count(),
            'itemListElement' => $equipments->map(function ($item, $idx) {
                $el = [
                    '@type'       => 'ListItem',
                    'position'    => $idx + 1,
                    'name'        => $item->name,
                    'url'         => route('equipment.show', $item->slug),
                    'description' => Str::limit($item->description ?? $item->specs ?? 'Peralatan operasional milik MSE terkalibrasi berkala.', 160),
                ];
                if (!empty($item->image)) {
                    $el['image'] = asset($item->image);
                }
                return $el;
            })->toArray(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return view('equipment.index', compact(
            'equipments',
            'cardItems',
            'listItems',
            'categories',
            'totalAll',
            'search',
            'selectedCategory',
            'settings',
            'seo',
            'schema',
            'pageTitle',
            'pageDesc'
        ));
    }

    public function show(string $slug)
    {
        $allEquipments = $this->fetchAllActive();
        $equipment = $allEquipments->firstWhere('slug', $slug);
        if (!$equipment) {
            abort(404);
        }

        $related = $allEquipments
            ->filter(fn($item) => $item->slug !== $equipment->slug && !empty(trim((string) ($item->image ?? ''))))
            ->sortByDesc(fn($item) => strcasecmp((string) $item->category, (string) $equipment->category) === 0 ? 1 : 0)
            ->take(4)
            ->values();

        $comp   = Setting::get('company_name', 'PT. Mardika Sarana Engineering');
        $appUrl = rtrim(config('app.url', 'https://jasamaintenancetrafo.com'), '/');
        $imgUrl = !empty($equipment->image)
            ? (str_starts_with($equipment->image, 'http') ? $equipment->image : asset(str_starts_with($equipment->image, 'images/') || str_starts_with($equipment->image, 'storage/') ? $equipment->image : 'storage/' . $equipment->image))
            : asset('mse-icon.png');

        $seo = [
            'title'       => "{$equipment->name} | Peralatan {$comp}",
            'description' => Str::limit($equipment->description ?: "{$equipment->name} ({$equipment->specs}) milik {$comp}, siap mendukung proyek maintenance dan pengujian trafo.", 155),
            'canonical'   => route('equipment.show', $equipment->slug),
            'og_image'    => $imgUrl,
        ];

        $schema = json_encode([
            '@context' => 'https://schema.org',
            '@type'    => 'Product',
            'name'     => $equipment->name,
            'category' => $equipment->category,
            'image'    => $imgUrl,
            'brand'    => ['@type' => 'Brand', 'name' => $equipment->brand ?: 'MSE'],
            'description' => $seo['description'],
            'provider' => ['@type' => 'Organization', 'name' => $comp, 'url' => $appUrl],
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return view('equipment.show', compact('equipment', 'related', 'seo', 'schema', 'imgUrl'));
    }
}
