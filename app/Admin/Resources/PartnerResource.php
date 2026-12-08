<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Partner;

class PartnerResource extends Resource
{
    public static string $model = Partner::class;

    public static string $label = 'Partners';

    public static string $singular = 'Partner';

    public static string $icon = 'award';

    public static string $orderBy = 'sort_order';

    public static string $orderDir = 'asc';

    public static function columns(): array
    {
        return [
            ['name' => 'logo', 'label' => '', 'type' => 'image'],
            ['name' => 'name', 'label' => 'Name'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'bool'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'url', 'label' => 'Website', 'type' => 'url', 'rules' => 'nullable|url', 'col' => 6],
            ['name' => 'logo', 'label' => 'Logo', 'type' => 'image'],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => true, 'col' => 6],
        ];
    }
}
