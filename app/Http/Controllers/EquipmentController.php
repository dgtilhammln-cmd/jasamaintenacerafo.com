<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        // 1. Fetch equipments safely with fallback
        try {
            if (Schema::hasTable('equipments')) {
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
        $allEquipments = Equipment::getStaticFallbackList();
        $categories = $allEquipments->pluck('category')->unique()->filter()->values();
        $brands = $allEquipments->pluck('brand')->unique()->filter()->values();

        // 3. Settings & Meta
        $settings = Setting::getAllAsKeyValue();
        $pageTitle = 'Peralatan Modern & Terkalibrasi - PT. Mardika Sarana Engineering';
        $pageDesc = 'Kami memiliki perangkat pengujian & purifikasi transformator milik sendiri yang terkalibrasi secara berkala untuk kecepatan, efisiensi biaya, dan hasil sangat akurat tanpa sewa.';

        return view('equipment.index', compact(
            'equipments',
            'categories',
            'brands',
            'settings',
            'pageTitle',
            'pageDesc'
        ));
    }
}
