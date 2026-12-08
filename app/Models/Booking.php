<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Booking extends Model
{
    protected $guarded = ['id'];

    public const STATUSES = ['pending' => 'Pending', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled'];

    protected static function booted(): void
    {
        static::creating(function (Booking $b) {
            if (! $b->reference) {
                do {
                    $ref = 'BK'.strtoupper(Str::random(7));
                } while (static::where('reference', $ref)->exists());
                $b->reference = $ref;
            }
        });
    }

    protected function casts(): array
    {
        return ['travel_date' => 'date'];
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
