<?php

namespace App\Admin\Resources;

use App\Admin\Resource;
use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Database\Eloquent\Model;

class BookingResource extends Resource
{
    public static string $model = Booking::class;

    public static string $label = 'Bookings';

    public static string $singular = 'Booking';

    public static string $icon = 'calendar';

    public static array $searchable = ['reference', 'name', 'email', 'phone'];

    public static array $with = ['tour'];

    public static function filter(): ?array
    {
        return ['name' => 'status', 'label' => 'Status', 'options' => Booking::STATUSES];
    }

    public static function columns(): array
    {
        return [
            ['name' => 'reference', 'label' => 'Ref'],
            ['name' => 'name', 'label' => 'Customer'],
            ['name' => 'tour.title', 'label' => 'Tour'],
            ['name' => 'travel_date', 'label' => 'Travel date', 'type' => 'date'],
            ['name' => 'total', 'label' => 'Total', 'type' => 'money'],
            ['name' => 'status', 'label' => 'Status', 'type' => 'badge'],
            ['name' => 'created_at', 'label' => 'Booked', 'type' => 'date'],
        ];
    }

    public static function fields(): array
    {
        return [
            ['name' => 'reference', 'label' => 'Reference', 'type' => 'readonly', 'col' => 6],
            ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'options' => Booking::STATUSES, 'rules' => 'required', 'col' => 6],
            ['name' => 'tour_id', 'label' => 'Tour', 'type' => 'select', 'options' => fn () => Tour::orderBy('title')->pluck('title', 'id'), 'rules' => 'required|exists:tours,id'],
            ['name' => 'name', 'label' => 'Name', 'rules' => 'required', 'col' => 4],
            ['name' => 'email', 'label' => 'Email', 'type' => 'email', 'rules' => 'required|email', 'col' => 4],
            ['name' => 'phone', 'label' => 'Phone', 'col' => 4],
            ['name' => 'travel_date', 'label' => 'Travel date', 'type' => 'date', 'rules' => 'required|date', 'col' => 6],
            ['name' => 'travel_time', 'label' => 'Time', 'col' => 6],
            ['name' => 'adults', 'label' => 'Adults', 'type' => 'number', 'rules' => 'required|integer|min:0', 'col' => 3],
            ['name' => 'kids', 'label' => 'Kids', 'type' => 'number', 'rules' => 'required|integer|min:0', 'col' => 3],
            ['name' => 'children', 'label' => 'Children', 'type' => 'number', 'rules' => 'required|integer|min:0', 'col' => 3],
            ['name' => 'total', 'label' => 'Total', 'type' => 'number', 'rules' => 'required|numeric|min:0', 'col' => 3],
            ['name' => 'notes', 'label' => 'Notes', 'type' => 'textarea'],
        ];
    }

    public static function title(Model $model): string
    {
        return 'Booking '.$model->reference;
    }
}
