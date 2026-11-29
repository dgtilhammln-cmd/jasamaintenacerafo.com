<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        // 1. Fetch equipments safely with auto-seed & fallback
        try {
            if (Schema::hasTable('equipments')) {
                // Auto seed if table is completely empty
                if (Equipment::count() === 0) {
                    try {
                        $seeder = new \Database\Seeders\EquipmentSeeder();
                        $seeder->run();
                    } catch (\Throwable $seederErr) {
                        // ignore seeder failure and proceed
                    }
                }

                $query = Equipment::where('is_active', true)->orderBy('order', 'asc');

                $search = trim($request->get('q', ''));
                if (!empty($search)) {
                    $query->where(function ($w) use ($search) {
                        $w->where('name', 'like', "%{$search}%")
                            ->orWhere('brand', 'like', "%{$search}%")
                            ->orWhere('model_type', 'like', "%{$search}%")
                            ->orWhere('category', 'like', "%{$search}%")
                            ->orWhere('specs', 'like', "%{$search}%")
                            ->orWhere('description', 'like', "%{$search}%");
                    });
                }

                $selectedCategory = trim($request->get('category', 'all'));
                if (!empty($selectedCategory) && $selectedCategory !== 'all') {
                    $query->where('category', $selectedCategory);
                }

                $selectedBrand = trim($request->get('brand', 'all'));
                if (!empty($selectedBrand) && $selectedBrand !== 'all') {
                    $query->where('brand', $selectedBrand);
                }

                $equipments = $query->get();

                if ($equipments->isEmpty() && empty($search) && $selectedCategory === 'all' && $selectedBrand === 'all') {
                    $equipments = Equipment::getStaticFallbackList();
                }
            } else {
                $equipments = Equipment::getStaticFallbackList();
            }
        } catch (\Throwable $e) {
            $equipments = Equipment::getStaticFallbackList();
        }

        // Apply filters to collection if fallback was used
        if ($equipments instanceof \Illuminate\Support\Collection) {
            $search = trim($request->get('q', ''));
            if (!empty($search)) {
                $s = strtolower($search);
                $equipments = $equipments->filter(function ($item) use ($s) {
                    return str_contains(strtolower($item->name ?? ''), $s)
                        || str_contains(strtolower($item->brand ?? ''), $s)
                        || str_contains(strtolower($item->model_type ?? ''), $s)
                        || str_contains(strtolower($item->category ?? ''), $s)
                        || str_contains(strtolower($item->specs ?? ''), $s)
                        || str_contains(strtolower($item->description ?? ''), $s);
                });
            }

            $selectedCategory = trim($request->get('category', 'all'));
            if (!empty($selectedCategory) && $selectedCategory !== 'all') {
                $equipments = $equipments->where('category', $selectedCategory);
            }

            $selectedBrand = trim($request->get('brand', 'all'));
            if (!empty($selectedBrand) && $selectedBrand !== 'all') {
                $equipments = $equipments->where('brand', $selectedBrand);
            }
        }

        // 2. Extract unique categories & brands for filter pills
        try {
            if (Schema::hasTable('equipments') && Equipment::count() > 0) {
                $categories = Equipment::where('is_active', true)->whereNotNull('category')->pluck('category')->unique()->filter()->values();
                $brands = Equipment::where('is_active', true)->whereNotNull('brand')->pluck('brand')->unique()->filter()->values();
            } else {
                $allEquipments = Equipment::getStaticFallbackList();
                $categories = $allEquipments->pluck('category')->unique()->filter()->values();
                $brands = $allEquipments->pluck('brand')->unique()->filter()->values();
            }
        } catch (\Throwable $e) {
            $allEquipments = Equipment::getStaticFallbackList();
            $categories = $allEquipments->pluck('category')->unique()->filter()->values();
            $brands = $allEquipments->pluck('brand')->unique()->filter()->values();
        }

        // 3. Settings & Meta
        $settings = Setting::getAllAsArray();
        $comp = Setting::get('company_name', config('app.name', 'PT. Mardika Sarana Engineering'));
        $pageTitle = 'Peralatan Modern & Terkalibrasi - ' . $comp;
        $pageDesc = 'Kami memiliki perangkat pengujian transformator milik sendiri yang terkalibrasi secara berkala untuk kecepatan, efisiensi biaya, dan hasil yang sangat akurat tanpa perlu menyewa alat.';

        $ogImg = asset('images/equipment/machine-12a_Eart_Tester_-_Constant_25ER.webp');
        if (!empty($settings['og_image_default'])) {
            $ogImg = asset('storage/' . $settings['og_image_default']);
        }

        $seo = [
            'title'       => $pageTitle,
            'description' => $pageDesc,
            'keywords'    => 'peralatan pengujian trafo, alat uji transformator, omicron, fluke, kyoritsu, megger, hioki, tettex, jasa maintenance trafo surabaya',
            'og_image'    => $ogImg,
            'canonical'   => route('equipment'),
        ];

        // Schema JSON-LD ItemList
        $schema = json_encode([
            '@context'        => 'https://schema.org',
            '@type'           => 'ItemList',
            'name'            => 'Peralatan Pengujian Transformator ' . $comp,
            'description'     => $pageDesc,
            'url'             => route('equipment'),
            'numberOfItems'   => $equipments->count(),
            'itemListElement' => $equipments->values()->map(function ($item, $idx) {
                return [
                    '@type'    => 'ListItem',
                    'position' => $idx + 1,
                    'name'     => ($item->brand ?? '') . ' - ' . ($item->name ?? '') . ' ' . ($item->model_type ?? ''),
                    'description' => Str::limit($item->description ?? $item->specs ?? 'Perangkat pengujian transformator terkalibrasi berkala', 150),
                ];
            })->toArray(),
        ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);

        return view('equipment.index', compact(
            'equipments',
            'categories',
            'brands',
            'settings',
            'seo',
            'schema',
            'pageTitle',
            'pageDesc'
        ));
    }
}
