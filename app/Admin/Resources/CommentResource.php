<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Comment;

class CommentResource extends Resource
{
    public static string $model = Comment::class;

    public static string $label = 'Comments';

    public static string $singular = 'Comment';

    public static string $icon = 'chat';

    public static bool $canCreate = false;

    public static array $searchable = ['name', 'email', 'body'];

    public static array $with = ['post'];

    public static function filter(): ?array
    {
        return ['name' => 'is_approved', 'label' => 'Status', 'options' => ['1' => 'Approved', '0' => 'Pending']];
    }

    public static function columns(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name'],
            ['name' => 'post.title', 'label' => 'Post'],
            ['name' => 'body', 'label' => 'Comment'],
            ['name' => 'is_approved', 'label' => 'Approved', 'type' => 'bool'],
            ['name' => 'created_at', 'label' => 'Date', 'type' => 'date'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'rules' => 'required', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'rules' => 'required|email', 'col' => 6],
            ['name' => 'body', 'label' => 'Comment', 'type' => 'textarea', 'rules' => 'required'],
            ['name' => 'is_approved', 'label' => 'Approved (visible on site)', 'type' => 'checkbox'],
        ];
    }
}
