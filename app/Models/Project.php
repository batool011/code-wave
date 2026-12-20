<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    protected $fillable = [
        'slug', 'title', 'category', 'device', 'client', 'year', 'image',
        'color_from', 'color_to', 'summary', 'description', 'tech', 'features',
        'is_featured', 'is_published', 'sort_order',
    ];

    protected $casts = [
        'tech'         => 'array',
        'features'     => 'array',
        'is_featured'  => 'boolean',
        'is_published' => 'boolean',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderByDesc('id');
    }

    /** [from, to] gradient colours used by the mockup visual. */
    protected function colors(): Attribute
    {
        return Attribute::get(fn () => [$this->color_from ?: '#1e5bff', $this->color_to ?: '#00d4ff']);
    }

    protected function categoryLabel(): Attribute
    {
        return Attribute::get(fn () => setting('categories.' . $this->category, ucfirst((string) $this->category)));
    }
}
