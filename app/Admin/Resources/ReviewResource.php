<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Review;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

class ReviewResource extends Resource
{
    public static string $model = Review::class;

    public static string $label = 'Reviews';

    public static string $singular = 'Review';

    public static string $icon = 'star';

    public static array $searchable = ['name', 'email', 'comment'];

    public static array $with = ['tour'];

    public static function filter(): ?array
    {
        return ['name' => 'is_approved', 'label' => 'Status', 'options' => ['1' => 'Approved', '0' => 'Pending']];
    }

    public static function columns(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name'],
            ['name' => 'tour.title', 'label' => 'Tour'],
            ['name' => 'rating', 'label' => 'Rating'],
            ['name' => 'comment', 'label' => 'Comment'],
            ['name' => 'is_approved', 'label' => 'Approved', 'type' => 'bool'],
            ['name' => 'created_at', 'label' => 'Date', 'type' => 'date'],
        ];
    }

    public static function fields(): array
    {
        $stars = [5 => '5', 4 => '4', 3 => '3', 2 => '2', 1 => '1'];

        return [
            ['name' => 'tour_id', 'label' => 'Tour', 'type' => 'select', 'options' => fn () => Tour::orderBy('title')->pluck('title', 'id'), 'rules' => 'required|exists:tours,id'],
            ['name' => 'name', 'label' => 'Name', 'rules' => 'required', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'rules' => 'required|email', 'col' => 6],
            ['name' => 'services', 'label' => 'Services', 'type' => 'select', 'options' => $stars, 'col' => 2],
            ['name' => 'locations', 'label' => 'Locations', 'type' => 'select', 'options' => $stars, 'col' => 2],
            ['name' => 'amenities', 'label' => 'Amenities', 'type' => 'select', 'options' => $stars, 'col' => 2],
            ['name' => 'prices', 'label' => 'Prices', 'type' => 'select', 'options' => $stars, 'col' => 2],
            ['name' => 'comfort', 'label' => 'Room comfort', 'type' => 'select', 'options' => $stars, 'col' => 2],
            ['name' => 'comment', 'label' => 'Comment', 'type' => 'textarea', 'rules' => 'required'],
            ['name' => 'is_approved', 'label' => 'Approved (visible on site)', 'type' => 'checkbox', 'default' => true],
        ];
    }

    public static function saved(Model $model, Request $request, bool $created): void
    {
        $model->rating = Review::averageOf($model);
        $model->saveQuietly();
    }
}
