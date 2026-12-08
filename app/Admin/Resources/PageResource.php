<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Page;
use Illuminate\Database\Eloquent\Model;

class PageResource extends Resource
{
    public static string $model = Page::class;

    public static string $label = 'Pages';

    public static string $singular = 'Page';

    public static string $icon = 'doc';

    public static array $searchable = ['title'];

    public static string $orderBy = 'sort_order';

    public static string $orderDir = 'asc';

    public static function columns(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title'],
            ['name' => 'slug', 'label' => 'Slug'],
            ['name' => 'show_in_menu', 'label' => 'In "Pages" menu', 'type' => 'bool'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'bool'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'rules' => 'required|max:255', 'col' => 8],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'slug', 'from' => 'title', 'rules' => 'nullable|alpha_dash|unique:pages,slug', 'col' => 4],
            ['name' => 'banner_image', 'label' => 'Banner image', 'type' => 'image'],
            ['name' => 'body', 'label' => 'Content', 'type' => 'editor'],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 4],
            ['name' => 'show_in_menu', 'label' => 'Show in "Pages" menu', 'type' => 'checkbox', 'default' => true, 'col' => 4],
            ['name' => 'is_active', 'label' => 'Published', 'type' => 'checkbox', 'default' => true, 'col' => 4],
        ];
    }

    public static function viewUrl(Model $model): ?string
    {
        return route('pages.show', $model);
    }
}
