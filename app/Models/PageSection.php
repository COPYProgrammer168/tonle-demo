<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class PageSection extends Model
{
    public const PAGES = [
        'about',
        'businesses',
        'projects',
        'csr',
        'news',
        'careers',
        'contact',
        'privacy',
        'terms',
    ];

    public const SECTIONS = [
        'hero',
        'story',
        'feature',
    ];

    protected $fillable = [
        'page',
        'section',
        'title_en',
        'title_km',
        'subtitle_en',
        'subtitle_km',
        'image',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'km' ? $this->title_km : $this->title_en,
        );
    }

    protected function subtitle(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'km' ? $this->subtitle_km : $this->subtitle_en,
        );
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOnPage($query, string $page)
    {
        return $query->where('page', $page);
    }

    public function scopeSection($query, string $section)
    {
        return $query->where('section', $section);
    }

    public function getImageUrlAttribute(): ?string
    {
        if (! $this->image) {
            return null;
        }

        return \Illuminate\Support\Str::startsWith($this->image, ['http://', 'https://'])
            ? $this->image
            : asset(ltrim($this->image, '/'));
    }
}
