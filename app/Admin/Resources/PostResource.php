<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\BlogCategory;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class PostResource extends Resource
{
    public static string $model = Post::class;

    public static string $label = 'Blog Posts';

    public static string $singular = 'Post';

    public static string $icon = 'file';

    public static array $searchable = ['title'];

    public static array $with = ['category'];

    public static function columns(): array
    {
        return [
            ['name' => 'image', 'label' => '', 'type' => 'image'],
            ['name' => 'title', 'label' => 'Title'],
            ['name' => 'category.name', 'label' => 'Category'],
            ['name' => 'published_at', 'label' => 'Published', 'type' => 'date'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'bool'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'title', 'label' => 'Title', 'rules' => 'required|max:255', 'col' => 8],
            ['name' => 'slug', 'label' => 'URL slug', 'type' => 'slug', 'from' => 'title', 'rules' => 'nullable|alpha_dash|unique:posts,slug', 'col' => 4],
            ['name' => 'blog_category_id', 'label' => 'Category', 'type' => 'select', 'options' => fn () => BlogCategory::orderBy('name')->pluck('name', 'id'), 'col' => 4],
            ['name' => 'user_id', 'label' => 'Author', 'type' => 'select', 'options' => fn () => User::where('role', 'admin')->orderBy('name')->pluck('name', 'id'), 'col' => 4],
            ['name' => 'published_at', 'label' => 'Publish date', 'type' => 'datetime', 'rules' => 'nullable|date', 'col' => 4],
            ['name' => 'image', 'label' => 'Featured image', 'type' => 'image'],
            ['name' => 'excerpt', 'label' => 'Excerpt', 'type' => 'textarea'],
            ['name' => 'body', 'label' => 'Content', 'type' => 'editor'],
            ['name' => 'tags', 'label' => 'Tags (one per line)', 'type' => 'lines', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Published', 'type' => 'checkbox', 'default' => true, 'col' => 6],
        ];
    }

    public static function viewUrl(Model $model): ?string
    {
        return route('blog.show', $model);
    }
}
