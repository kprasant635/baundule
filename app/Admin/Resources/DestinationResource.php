<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Destination;
use Illuminate\Database\Eloquent\Model;

class DestinationResource extends Resource
{
    public static string $model = Destination::class;

    public static string $label = 'Destinations';

    public static string $singular = 'Destination';

    public static string $icon = 'globe';

    public static string $orderBy = 'sort_order';

    public static string $orderDir = 'asc';

    public static function columns(): array
    {
        return [
            ['name' => 'image', 'label' => '', 'type' => 'image'],
            ['name' => 'name', 'label' => 'Name'],
            ['name' => 'continent', 'label' => 'Continent'],
            ['name' => 'travelers_count', 'label' => 'Travelers'],
            ['name' => 'is_featured', 'label' => 'Featured', 'type' => 'bool'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'bool'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'slug', 'from' => 'name', 'rules' => 'nullable|alpha_dash|unique:destinations,slug', 'col' => 6],
            ['name' => 'continent', 'label' => 'Continent', 'type' => 'select', 'options' => array_combine(Destination::CONTINENTS, Destination::CONTINENTS), 'col' => 6],
            ['name' => 'travelers_count', 'label' => 'Travelers count', 'type' => 'number', 'rules' => 'nullable|integer|min:0', 'col' => 6],
            ['name' => 'image', 'label' => 'Card image', 'type' => 'image', 'col' => 6],
            ['name' => 'banner_image', 'label' => 'Page banner image', 'type' => 'image', 'col' => 6],
            ['name' => 'gallery', 'label' => 'Gallery', 'type' => 'gallery'],
            ['name' => 'about', 'label' => 'About', 'type' => 'editor'],
            ['name' => 'basic_info', 'label' => 'Basic information', 'type' => 'repeater', 'columns' => ['label' => 'Label (e.g. Currency)', 'value' => 'Value']],
            ['name' => 'weather', 'label' => 'Weather', 'type' => 'repeater', 'columns' => ['period' => 'Period (e.g. Jan - Feb)', 'temp' => 'Temperature']],
            ['name' => 'map_query', 'label' => 'City map (address or Google Maps embed URL)'],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 4],
            ['name' => 'is_featured', 'label' => 'Featured (home page & footer)', 'type' => 'checkbox', 'col' => 4],
            ['name' => 'is_active', 'label' => 'Published', 'type' => 'checkbox', 'default' => true, 'col' => 4],
        ];
    }

    public static function viewUrl(Model $model): ?string
    {
        return route('destinations.show', $model);
    }
}
