<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;

class Equipment extends Model
{
    protected $table = 'equipments';

    protected $fillable = [
        'name',
        'slug',
        'brand',
        'model_type',
        'category',
        'specs',
        'description',
        'image',
        'calibration_status',
        'ownership',
        'order',
        'is_active',
        'is_featured',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'is_featured' => 'boolean',
        'order'       => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function ($model) {
            if (empty($model->slug)) {
                $base = Str::slug($model->brand . '-' . $model->name . '-' . $model->model_type);
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $model->slug = $slug;
            }
        });
    }

    /**
     * Fallback data in case migration hasn't been executed on live host
     */
    public static function getStaticFallbackList()
    {
        $jsonPath = base_path('equipment_master_list.json');
        if (file_exists($jsonPath)) {
            $raw = json_decode(file_get_contents($jsonPath), true);
            if (is_array($raw)) {
                return collect($raw)->map(function ($item, $idx) {
                    $eq = new static();
                    $eq->id = $idx + 1;
                    $eq->name = $item['name'] ?? '';
                    $eq->brand = $item['brand'] ?? '';
                    $eq->model_type = $item['model_type'] ?? '';
                    $eq->category = $item['category'] ?? 'Alat Uji';
                    $eq->specs = $item['specs'] ?? '';
                    $eq->description = $item['description'] ?? '';
                    $eq->image = $item['image'] ?? null;
                    $eq->calibration_status = 'Terkalibrasi Berkala';
                    $eq->ownership = 'Milik Sendiri (In-House)';
                    $eq->slug = !empty($item['slug'])
                        ? $item['slug']
                        : Str::slug(($item['brand'] ?? '') . '-' . ($item['name'] ?? '') . '-' . ($item['model_type'] ?? ''));
                    $eq->order = $item['order'] ?? ($idx + 1);
                    $eq->is_active = true;
                    return $eq;
                });
            }
        }
        return collect();
    }
}
