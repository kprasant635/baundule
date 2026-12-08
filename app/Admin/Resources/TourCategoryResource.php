<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\TourCategory;

class TourCategoryResource extends Resource
{
    public static string $model = TourCategory::class;

    public static string $label = 'Tour Types';

    public static string $singular = 'Tour type';

    public static string $icon = 'tag';

    public static string $orderBy = 'sort_order';

    public static string $orderDir = 'asc';

    public static function columns(): array
    {
        return [
            ['name' => 'icon', 'label' => '', 'type' => 'image'],
            ['name' => 'name', 'label' => 'Name'],
            ['name' => 'sort_order', 'label' => 'Order'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'bool'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'slug', 'from' => 'name', 'rules' => 'nullable|alpha_dash|unique:tour_categories,slug', 'col' => 6],
            ['name' => 'icon', 'label' => 'Icon', 'type' => 'image'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => true, 'col' => 6],
        ];
    }
}
