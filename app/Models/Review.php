<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_approved' => 'boolean'];
    }

    public const ASPECTS = ['services' => 'Services', 'locations' => 'Locations', 'amenities' => 'Amenities', 'prices' => 'Prices', 'comfort' => 'Room comfort and quality'];

    public static function averageOf(self $r): float
    {
        return round(collect(array_keys(self::ASPECTS))->avg(fn ($k) => (int) $r->$k), 1);
    }

    public function tour()
    {
        return $this->belongsTo(Tour::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
