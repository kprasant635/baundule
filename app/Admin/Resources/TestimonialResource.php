<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Testimonial;

class TestimonialResource extends Resource
{
    public static string $model = Testimonial::class;

    public static string $label = 'Testimonials';

    public static string $singular = 'Testimonial';

    public static string $icon = 'quote';

    public static string $orderBy = 'sort_order';

    public static string $orderDir = 'asc';

    public static function columns(): array
    {
        return [
            ['name' => 'photo', 'label' => '', 'type' => 'image'],
            ['name' => 'name', 'label' => 'Name'],
            ['name' => 'content', 'label' => 'Quote'],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'bool'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'name', 'label' => 'Name', 'rules' => 'required|max:255', 'col' => 6],
            ['name' => 'designation', 'label' => 'Designation', 'col' => 6],
            ['name' => 'photo', 'label' => 'Photo', 'type' => 'image'],
            ['name' => 'content', 'label' => 'Quote', 'type' => 'textarea', 'rules' => 'required'],
            ['name' => 'sort_order', 'label' => 'Sort order', 'type' => 'number', 'col' => 6],
            ['name' => 'is_active', 'label' => 'Active', 'type' => 'checkbox', 'default' => true, 'col' => 6],
        ];
    }
}
