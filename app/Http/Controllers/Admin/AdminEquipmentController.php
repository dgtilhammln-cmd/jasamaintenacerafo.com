<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class AdminEquipmentController extends Controller
{
    use HandlesImageUpload;

    public function index()
    {
        try {
            if (Schema::hasTable('equipments')) {
                if (Equipment::count() === 0) {
                    try {
                        $seeder = new \Database\Seeders\EquipmentSeeder();
                        $seeder->run();
                    } catch (\Throwable $seederErr) {
                        // ignore seeder failure
                    }
                }
                $items = Equipment::orderBy('order', 'asc')->orderBy('brand')->orderBy('name')->get();
                if ($items->isEmpty()) {
                    $items = Equipment::getStaticFallbackList();
                }
            } else {
                $items = Equipment::getStaticFallbackList();
            }
        } catch (\Throwable $e) {
            $items = Equipment::getStaticFallbackList();
        }

        return view('admin.equipment.index', compact('items'));
    }

    public function create()
    {
        $categories = $this->getCategories();
        return view('admin.equipment.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $v = $request->validate([
            'name'               => 'required|max:200',
            'brand'              => 'nullable|max:100',
            'model_type'         => 'nullable|max:100',
            'category'           => 'required|max:100',
            'specs'              => 'nullable|max:1000',
            'description'        => 'nullable|max:2000',
            'calibration_status' => 'nullable|max:100',
            'ownership'          => 'nullable|max:200',
            'order'              => 'nullable|integer|min:0',
            'is_active'          => 'boolean',
            'is_featured'        => 'boolean',
            'image'              => 'nullable|image|max:5120',
        ]);

        $v['is_active']   = $request->boolean('is_active', true);
        $v['is_featured'] = $request->boolean('is_featured', false);
        $v['order']       = $v['order'] ?? 0;
        $v['ownership']   = $v['ownership'] ?? 'Milik Sendiri';
        $v['calibration_status'] = $v['calibration_status'] ?? 'Terkalibrasi Berkala';

        // Generate slug
        $slug = Str::slug(trim($v['name'] . ' ' . ($v['brand'] ?? '')));
        $base = $slug; $i = 1;
        while (Equipment::where('slug', $slug)->exists()) { $slug = $base . '-' . $i++; }
        $v['slug'] = $slug;

        // Handle image upload with auto-WebP conversion
        if ($request->hasFile('image')) {
            $v['image'] = $this->storeWebP($request->file('image'), 'equipment', 1200, 900);
        }

        Equipment::create($v);
        Cache::forget('equipment_all');
        return redirect()->route('admin.equipment.index')->with('success', 'Peralatan berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment)
    {
        $categories = $this->getCategories();
        return view('admin.equipment.edit', compact('equipment', 'categories'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $v = $request->validate([
            'name'               => 'required|max:200',
            'brand'              => 'nullable|max:100',
            'model_type'         => 'nullable|max:100',
            'category'           => 'required|max:100',
            'specs'              => 'nullable|max:1000',
            'description'        => 'nullable|max:2000',
            'calibration_status' => 'nullable|max:100',
            'ownership'          => 'nullable|max:200',
            'order'              => 'nullable|integer|min:0',
            'is_active'          => 'boolean',
            'is_featured'        => 'boolean',
            'image'              => 'nullable|image|max:5120',
        ]);

        $v['is_active']   = $request->boolean('is_active', true);
        $v['is_featured'] = $request->boolean('is_featured', false);

        // Handle image replacement with auto-WebP conversion
        if ($request->hasFile('image')) {
            if (!empty($equipment->image) && !str_starts_with($equipment->image, 'images/')) {
                $this->deleteStorageFile($equipment->image);
            }
            $v['image'] = $this->storeWebP($request->file('image'), 'equipment', 1200, 900);
        }

        $equipment->update($v);
        Cache::forget('equipment_all');
        return redirect()->route('admin.equipment.index')->with('success', 'Peralatan berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment)
    {
        if (!empty($equipment->image) && !str_starts_with($equipment->image, 'images/')) {
            $this->deleteStorageFile($equipment->image);
        }
        $equipment->delete();
        Cache::forget('equipment_all');
        return back()->with('success', 'Peralatan berhasil dihapus.');
    }

    private function getCategories(): array
    {
        try {
            if (Schema::hasTable('equipments')) {
                $cats = Equipment::select('category')
                    ->distinct()
                    ->whereNotNull('category')
                    ->orderBy('category')
                    ->pluck('category')
                    ->toArray();
                if (!empty($cats)) {
                    return $cats;
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        return Equipment::getStaticFallbackList()->pluck('category')->unique()->filter()->values()->toArray();
    }
}
