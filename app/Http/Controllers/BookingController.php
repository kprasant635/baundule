<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Tour;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\ViewErrorBag;
use Illuminate\Validation\ValidationException;

class BookingController extends Controller
{
    /** Step 1: tour page sidebar posts date/time/tickets here; show the checkout form. */
    public function checkout(Request $request, Tour $tour)
    {
        abort_unless($tour->is_active, 404);
        $data = $this->validateTickets($request, $tour);

        return view('tours.checkout', ['tour' => $tour, 'b' => $data, 'total' => $this->total($tour, $data)]);
    }

    /** Step 2: confirm the booking with traveller details. */
    public function store(Request $request, Tour $tour)
    {
        abort_unless($tour->is_active, 404);
        $tickets = $this->validateTickets($request, $tour);
        $validator = Validator::make($request->all(), [
            'name' => 'required|max:120',
            'email' => 'required|email|max:190',
            'phone' => 'nullable|max:40',
            'notes' => 'nullable|max:2000',
        ]);
        if ($validator->fails()) {
            // The checkout page is only reachable by POST, so show it again rather than redirecting back.
            $request->flash();
            view()->share('errors', (new ViewErrorBag)->put('default', $validator->errors()));

            return view('tours.checkout', ['tour' => $tour, 'b' => $tickets, 'total' => $this->total($tour, $tickets)]);
        }
        $contact = $validator->validated();

        $booking = Booking::create($tickets + $contact + [
            'tour_id' => $tour->id,
            'user_id' => $request->user()?->id,
            'total' => $this->total($tour, $tickets),
            'status' => 'pending',
        ]);

        session()->push('my_bookings', $booking->reference);

        return redirect()->route('bookings.show', $booking->reference);
    }

    public function show(Request $request, string $reference)
    {
        $booking = Booking::with('tour')->where('reference', $reference)->firstOrFail();

        // Only the person who booked (this session or their account) or an admin may view it.
        $allowed = in_array($reference, session('my_bookings', []), true)
            || ($request->user() && ($request->user()->isAdmin() || $booking->user_id === $request->user()->id));
        abort_unless($allowed, 403);

        return view('tours.booked', compact('booking'));
    }

    protected function validateTickets(Request $request, Tour $tour): array
    {
        $data = $request->validate([
            'travel_date' => 'required|date|after_or_equal:today',
            'travel_time' => 'nullable|string|max:40',
            'adults' => 'required|integer|min:0|max:100',
            'kids' => 'nullable|integer|min:0|max:100',
            'children' => 'nullable|integer|min:0|max:100',
        ], ['travel_date.required' => 'Please choose a date.']);
        $data['kids'] = (int) ($data['kids'] ?? 0);
        $data['children'] = (int) ($data['children'] ?? 0);

        $people = $data['adults'] + $data['kids'] + $data['children'];
        if ($people < 1) {
            throw ValidationException::withMessages(['adults' => 'Please add at least one ticket.']);
        }
        if ($tour->max_people && $people > $tour->max_people) {
            throw ValidationException::withMessages(['adults' => "This tour allows at most {$tour->max_people} people per booking."]);
        }

        return $data;
    }

    protected function total(Tour $tour, array $d): float
    {
        return $d['adults'] * (float) $tour->price + $d['kids'] * $tour->kidPrice() + $d['children'] * $tour->childPrice();
    }
}
