<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\ContactMessage;
use Illuminate\Database\Eloquent\Model;

class ContactMessageResource extends Resource
{
    public static string $model = ContactMessage::class;

    public static string $label = 'Contact Messages';

    public static string $singular = 'Message';

    public static string $icon = 'mail';

    public static bool $canCreate = false;

    public static array $searchable = ['name', 'email', 'message'];

    public static function filter(): ?array
    {
        return ['name' => 'is_read', 'label' => 'Status', 'options' => ['0' => 'Unread', '1' => 'Read']];
    }

    public static function columns(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name'],
            ['name' => 'email', 'label' => 'Email'],
            ['name' => 'message', 'label' => 'Message'],
            ['name' => 'is_read', 'label' => 'Read', 'type' => 'bool'],
            ['name' => 'created_at', 'label' => 'Received', 'type' => 'date'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'type' => 'readonly', 'col' => 6],
            ['name' => 'email', 'label' => 'Email', 'type' => 'readonly', 'col' => 6],
            ['name' => 'message', 'label' => 'Message', 'type' => 'readonly'],
            ['name' => 'is_read', 'label' => 'Mark as read', 'type' => 'checkbox'],
        ];
    }

    public static function opened(Model $model): void
    {
        $model->forceFill(['is_read' => true])->save();
    }
}
