<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    public const TYPES = ['borey', 'condo', 'commercial'];

    public const STATUSES = ['completed', 'under_construction', 'planned'];

    protected $fillable = [
        'name_en',
        'name_km',
        'slug',
        'type',
        'location_en',
        'location_km',
        'status',
        'description_en',
        'description_km',
        'gallery',
        'image',
    ];

    protected $casts = [
        'gallery' => 'array',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'km' ? $this->name_km : $this->name_en,
        );
    }

    protected function location(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'km' ? $this->location_km : $this->location_en,
        );
    }

    protected function description(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'km' ? $this->description_km : $this->description_en,
        );
    }

    public function scopeFilter($query, array $filters)
    {
        $type = $filters['type'] ?? null;
        $status = $filters['status'] ?? null;
        $search = trim((string) ($filters['search'] ?? ''));

        if (in_array($type, self::TYPES, true)) {
            $query->where('type', $type);
        }

        if (in_array($status, self::STATUSES, true)) {
            $query->where('status', $status);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name_en', 'like', "%{$search}%")
                    ->orWhere('name_km', 'like', "%{$search}%")
                    ->orWhere('location_en', 'like', "%{$search}%")
                    ->orWhere('location_km', 'like', "%{$search}%");
            });
        }

        return $query;
    }
}