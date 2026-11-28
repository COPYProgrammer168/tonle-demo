<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Job extends Model
{
    use HasFactory;

    protected $table = 'job_openings';

    public const DEPARTMENTS = ['it', 'engineering', 'sales'];

    public const TYPES = ['internship', 'full_time'];

    protected $fillable = [
        'title_en',
        'title_km',
        'slug',
        'department',
        'location_en',
        'location_km',
        'type',
        'description_en',
        'description_km',
        'responsibilities_en',
        'responsibilities_km',
        'requirements_en',
        'requirements_km',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function applications(): HasMany
    {
        return $this->hasMany(JobApplication::class);
    }

    protected function title(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'km' ? $this->title_km : $this->title_en,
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

    protected function responsibilities(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'km' ? $this->responsibilities_km : $this->responsibilities_en,
        );
    }

    protected function requirements(): Attribute
    {
        return Attribute::make(
            get: fn () => app()->getLocale() === 'km' ? $this->requirements_km : $this->requirements_en,
        );
    }

    public function scopeFilter($query, array $filters)
    {
        $department = $filters['department'] ?? null;
        $location = $filters['location'] ?? null;

        if (in_array($department, self::DEPARTMENTS, true)) {
            $query->where('department', $department);
        }

        if ($location !== null && $location !== '') {
            $query->where('location_en', $location);
        }

        return $query;
    }
}