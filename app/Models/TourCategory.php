<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TourCategory extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function tours()
    {
        return $this->belongsToMany(Tour::class);
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }
}
