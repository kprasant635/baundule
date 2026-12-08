<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $guarded = ['id'];

    public const CONTINENTS = ['Africa', 'Americas', 'Asia', 'Europe', 'Oceania', 'Middle East'];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'basic_info' => 'array',
            'weather' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function tours()
    {
        return $this->hasMany(Tour::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }
}
