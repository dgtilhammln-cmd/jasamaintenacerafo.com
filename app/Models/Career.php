<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Career extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'division',
        'location',
        'employment_type',
        'summary',
        'responsibilities',
        'requirements',
        'closing_date',
        'closing_label',
        'apply_email',
        'meta_title',
        'meta_desc',
        'meta_keywords',
        'is_active',
        'order',
    ];

    protected $casts = [
        'responsibilities' => 'array',
        'requirements'     => 'array',
        'closing_date'     => 'date',
        'is_active'        => 'boolean',
        'order'            => 'integer',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $base = Str::slug($model->title) ?: ('karir-' . time());
                $slug = $base;
                $i = 1;
                while (static::where('slug', $slug)->exists()) {
                    $slug = $base . '-' . $i++;
                }
                $model->slug = $slug;
            }
        });

        static::saved(function () {
            Cache::forget('sitemap_xml_content');
        });

        static::deleted(function () {
            Cache::forget('sitemap_xml_content');
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('order')->orderBy('id');
    }
}
