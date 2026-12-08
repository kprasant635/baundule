<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\TeamMember;

class TeamMemberResource extends Resource
{
    public static string $model = TeamMember::class;

    public static string $label = 'Team';

    public static string $singular = 'Team member';

    public static string $icon = 'users';

    public static string $orderBy = 'sort_order';

    public static string $orderDir = 'asc';

    public static function columns(): array
    {
        return [
            ['name' => 'photo', 'label' => '', 'type' => 'image'],
            ['name' => 'name', 'label' => 'Name'],
            ['name' => 'position', 'label' => 'Position'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'bool'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'position', 'label' => 'Position', 'col' => 6],
            ['name' => 'photo', 'label' => 'Photo', 'type' => 'image'],
            ['name' => 'facebook', 'label' => 'Facebook URL', 'col' => 4],
            ['name' => 'twitter', 'label' => 'Twitter URL', 'col' => 4],
            ['name' => 'linkedin', 'label' => 'LinkedIn URL', 'col' => 4],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => true, 'col' => 6],
        ];
    }
}
