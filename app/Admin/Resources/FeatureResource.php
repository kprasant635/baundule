<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Feature;

class FeatureResource extends Resource
{
    public static string $model = Feature::class;

    public static string $label = 'Why Choose Us';

    public static string $singular = 'Feature';

    public static string $icon = 'check';

    public static string $orderBy = 'sort_order';

    public static string $orderDir = 'asc';

    public static function columns(): array
    {
        return [
            ['name' => 'icon', 'label' => '', 'type' => 'image'],
            ['name' => 'title', 'label' => 'Title'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'bool'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'rules' => 'required|max:255'],
            ['name' => 'icon', 'label' => 'Icon', 'type' => 'image'],
            ['name' => 'description', 'label' => 'Description', 'type' => 'textarea'],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => true, 'col' => 6],
        ];
    }
}
