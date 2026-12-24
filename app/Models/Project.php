<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class Project extends Model
{
    protected $fillable = [
        'title',
        'slug',
        'category',
        'year',
        'client',
        'location',
        'period',
        'status',
        'summary',
        'description',
        'highlights',
        'image',
        'meta_title',
        'meta_desc',
        'meta_keywords',
        'is_featured',
        'is_active',
        'order',
    ];

    protected $casts = [
        'highlights'  => 'array',
        'year'        => 'integer',
        'order'       => 'integer',
        'is_featured' => 'boolean',
        'is_active'   => 'boolean',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->slug)) {
                $base = Str::slug($model->title) ?: ('project-' . time());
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
            Cache::forget('home_projects_preview');
        });

        static::deleted(function () {
            Cache::forget('sitemap_xml_content');
            Cache::forget('home_projects_preview');
        });
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderByDesc('year')->orderBy('order')->orderBy('id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/' . ltrim($this->image, '/')) : null;
    }

    public function getPublicUrlAttribute(): string
    {
        return route('projects.show', $this->slug);
    }
}
