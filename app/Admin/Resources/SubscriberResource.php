<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Subscriber;

class SubscriberResource extends Resource
{
    public static string $model = Subscriber::class;

    public static string $label = 'Newsletter';

    public static string $singular = 'Subscriber';

    public static string $icon = 'send';

    public static array $searchable = ['email'];

    public static function columns(): array
    {
        return [['name' => 'email', 'label' => 'Email'], ['name' => 'created_at', 'label' => 'Subscribed', 'type' => 'date']];
    }

    public static function fields(): array
    {
        return [['name' => 'email', 'label' => 'Email', 'type' => 'email', 'rules' => 'required|email|unique:subscribers,email']];
    }
}
