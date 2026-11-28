<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class News extends Model
{
    use HasFactory;

    protected $table = 'news';

    protected $fillable = [
        'title_en',
        'title_km',
        'slug',
        'body_en',
        'body_km',
        'image',
        'category_en',
        'category_km',
        'published_at',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'km' ? $this->title_km : $this->title_en,
        );
    }

    protected function body(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'km' ? $this->body_km : $this->body_en,
        );
    }

    protected function category(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'km' ? $this->category_km : $this->category_en,
        );
    }

    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function getExcerptAttribute(): string
    {
        return \Illuminate\Support\Str::limit(strip_tags($this->body), 140);
    }
}