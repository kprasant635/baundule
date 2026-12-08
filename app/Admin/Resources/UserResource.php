<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class UserResource extends Resource
{
    public static string $model = User::class;

    public static string $label = 'Users';

    public static string $singular = 'User';

    public static string $icon = 'user';

    public static array $searchable = ['name', 'email', 'phone'];

    public static function filter(): ?array
    {
        return ['name' => 'role', 'label' => 'Role', 'options' => ['admin' => 'Admins', 'customer' => 'Customers']];
    }

    public static function columns(): array
    {
        return [
            ['name' => 'avatar', 'label' => '', 'type' => 'image'],
            ['name' => 'name', 'label' => 'Name'],
            ['name' => 'email', 'label' => 'Email'],
            ['name' => 'role', 'label' => 'Role', 'type' => 'badge'],
            ['name' => 'created_at', 'label' => 'Joined', 'type' => 'date'],
        ];
    }

    public static function fields(): array
    {
        return static::formFields(null);
    }

    public static function formFields(?Model $model): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'rules' => 'required|email|unique:users,email', 'col' => 6],
            ['name' => 'phone', 'label' => 'Phone', 'col' => 6],
            ['name' => 'role', 'label' => 'Role', 'type' => 'select', 'options' => ['customer' => 'Customer', 'admin' => 'Administrator'], 'rules' => 'required|in:customer,admin', 'col' => 6],
            ['name' => 'password', 'label' => $model ? 'New password (leave blank to keep)' : 'Password', 'type' => 'password', 'rules' => ($model ? 'nullable' : 'required').'|min:8'],
            ['name' => 'avatar', 'label' => 'Avatar', 'type' => 'image'],
            ['name' => 'bio', 'label' => 'Bio (shown as blog author box)', 'type' => 'textarea'],
        ];
    }
}
