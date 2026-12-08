@extends('layouts.app')
@section('title', 'Booking '.$booking->reference)

@section('content')
<section class="section">
    <div class="container" style="max-width:640px">
        <div class="auth-card" style="max-width:none;text-align:center">
            <div style="width:64px;height:64px;border-radius:50%;background:#E6F6EE;color:#146C43;display:grid;place-items:center;margin:0 auto 16px"><x-icon name="check" size="30" /></div>
            <h2>Thank you, {{ $booking->name }}!</h2>
            <p>Your booking request has been received. Reference <b style="color:var(--heading)">{{ $booking->reference }}</b>.</p>
            <div class="summary" style="text-align:left;margin:24px 0">
                <div class="row"><span>Tour</span><b>{{ $booking->tour?->title }}</b></div>
                <div class="row"><span>Date</span><b>{{ $booking->travel_date->format('D, M j, Y') }} {{ $booking->travel_time }}</b></div>
                <div class="row"><span>Travellers</span><b>{{ $booking->adults }} adults, {{ $booking->kids }} kids, {{ $booking->children }} children</b></div>
                <div class="row"><span>Status</span><b><span class="badge {{ $booking->status }}">{{ $booking->status }}</span></b></div>
                <div class="total-row"><span>Total</span><b>{{ money($booking->total, 2) }}</b></div>
            </div>
            <a href="{{ route('tours.index') }}" class="btn btn-outline">Browse more tours</a>
            @auth<a href="{{ route('account') }}" class="btn">My bookings</a>@endauth
        </div>
    </div>
</section>
@endsection
