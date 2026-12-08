<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tour extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'gallery' => 'array',
            'included' => 'array',
            'excluded' => 'array',
            'itinerary' => 'array',
            'available_times' => 'array',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'price' => 'decimal:2',
            'kid_price' => 'decimal:2',
            'child_price' => 'decimal:2',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function categories()
    {
        return $this->belongsToMany(TourCategory::class);
    }

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews()
    {
        return $this->hasMany(Review::class)->where('is_approved', true);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeActive($q)
    {
        return $q->where('is_active', true);
    }

    /** Adds reviews_count and reviews_avg_rating for approved reviews. */
    public function scopeWithRating($q)
    {
        return $q->withCount('approvedReviews as reviews_count')
            ->withAvg('approvedReviews as reviews_avg_rating', 'rating');
    }

    public function ratingValue(): float
    {
        $avg = $this->reviews_avg_rating ?? $this->approvedReviews()->avg('rating');

        return round((float) ($avg ?: 0), 1);
    }

    public function kidPrice(): float
    {
        return (float) ($this->kid_price ?? $this->price);
    }

    public function childPrice(): float
    {
        return (float) ($this->child_price ?? $this->price);
    }
}
