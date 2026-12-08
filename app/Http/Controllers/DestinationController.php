<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Tour;

class DestinationController extends Controller
{
    public function index()
    {
        return view('destinations.index', ['destinations' => Destination::active()->get()]);
    }

    public function show(Destination $destination)
    {
        abort_unless($destination->is_active, 404);

        $base = fn () => Tour::active()->withRating()->where('destination_id', $destination->id)->orderBy('sort_order')->latest();

        return view('destinations.show', [
            'destination' => $destination,
            'tours' => $base()->where('kind', 'tour')->take(8)->get(),
            'activities' => $base()->where('kind', 'activity')->take(8)->get(),
        ]);
    }
}
