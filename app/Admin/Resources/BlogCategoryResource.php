<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\BlogCategory;

class BlogCategoryResource extends Resource
{
    public static string $model = BlogCategory::class;

    public static string $label = 'Blog Categories';

    public static string $singular = 'Category';

    public static string $icon = 'folder';

    public static function columns(): array
    {
        return [['name' => 'name', 'label' => 'Name'], ['name' => 'slug', 'label' => 'Slug']];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'slug', 'from' => 'name', 'rules' => 'nullable|alpha_dash|unique:blog_categories,slug', 'col' => 6],
        ];
    }
}
