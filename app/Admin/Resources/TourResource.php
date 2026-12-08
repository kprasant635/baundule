<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Destination;
use App\Models\Tour;
use App\Models\TourCategory;
use Illuminate\Database\Eloquent\Model;

class TourResource extends Resource
{
    public static string $model = Tour::class;

    public static string $label = 'Tours & Activities';

    public static string $singular = 'Tour';

    public static string $icon = 'map';

    public static array $searchable = ['title', 'location'];

    public static array $with = ['destination'];

    public static function filter(): ?array
    {
        return ['name' => 'kind', 'label' => 'Type', 'options' => ['tour' => 'Tours', 'activity' => 'Activities']];
    }

    public static function columns(): array
    {
        return [
            ['name' => 'image', 'label' => '', 'type' => 'image'],
            ['name' => 'title', 'label' => 'Title'],
            ['name' => 'destination.name', 'label' => 'Destination'],
            ['name' => 'kind', 'label' => 'Type', 'type' => 'badge'],
            ['name' => 'price', 'label' => 'Price', 'type' => 'money'],
            ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'bool'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'bool'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'rules' => 'required|max:255', 'col' => 8],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'slug', 'from' => 'title', 'rules' => 'nullable|alpha_dash|unique:tours,slug', 'col' => 4],
            ['name' => 'kind', 'label' => 'Type', 'type' => 'select', 'options' => ['tour' => 'Tour package', 'activity' => 'Activity'], 'rules' => 'required', 'col' => 4],
            ['name' => 'destination_id', 'label' => 'Destination', 'type' => 'select', 'options' => fn () => Destination::orderBy('name')->pluck('name', 'id'), 'rules' => 'nullable|exists:destinations,id', 'col' => 4],
            ['name' => 'location', 'label' => 'Location label (e.g. Budapest, Hungary)', 'col' => 4],
            ['name' => 'categories', 'label' => 'Tour types', 'type' => 'belongsToMany', 'options' => fn () => TourCategory::orderBy('sort_order')->pluck('name', 'id')],
            ['name' => 'price', 'label' => 'Adult price', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'col' => 4],
            ['name' => 'kid_price', 'label' => 'Kid price (12+), blank = adult price', 'type' => 'number', 'rules' => 'nullable|numeric|min:0', 'col' => 4],
            ['name' => 'child_price', 'label' => 'Child price (3+), blank = adult price', 'type' => 'number', 'rules' => 'nullable|numeric|min:0', 'col' => 4],
            ['name' => 'duration', 'label' => 'Duration (e.g. 7 days, Full Day)', 'col' => 4],
            ['name' => 'max_people', 'label' => 'Max people', 'type' => 'number', 'rules' => 'nullable|integer|min:1', 'col' => 4],
            ['name' => 'min_age', 'label' => 'Min age (e.g. 12+)', 'col' => 4],
            ['name' => 'image', 'label' => 'Cover image', 'type' => 'image', 'col' => 6],
            ['name' => 'video_url', 'label' => 'Video URL (YouTube)', 'type' => 'url', 'rules' => 'nullable|url', 'col' => 6],
            ['name' => 'gallery', 'label' => 'Gallery', 'type' => 'gallery'],
            ['name' => 'overview', 'label' => 'Overview', 'type' => 'editor'],
            ['name' => 'included', 'label' => 'Included (one per line)', 'type' => 'lines', 'col' => 6],
            ['name' => 'excluded', 'label' => 'Excluded (one per line)', 'type' => 'lines', 'col' => 6],
            ['name' => 'itinerary', 'label' => 'Tour plan (days)', 'type' => 'repeater', 'columns' => ['title' => 'Day title', 'description' => 'Description']],
            ['name' => 'available_times', 'label' => 'Start times (one per line, e.g. 09:00 AM)', 'type' => 'lines', 'col' => 6],
            ['name' => 'map_query', 'label' => 'Map location (address or Google Maps embed URL)', 'col' => 6],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 4],
            ['name' => 'is_featured', 'label' => 'Featured on home page', 'type' => 'checkbox', 'col' => 4],
            ['name' => 'is_active', 'label' => 'Published', 'type' => 'checkbox', 'default' => true, 'col' => 4],
        ];
    }

    public static function viewUrl(Model $model): ?string
    {
        return route('tours.show', $model);
    }
}
