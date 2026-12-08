@extends('layouts.app')
@section('title', 'Checkout')

@section('content')
@include('partials.banner', ['title' => 'Checkout', 'image' => $tour->image, 'crumbs' => ['Tours' => route('tours.index'), $tour->title => route('tours.show', $tour), 'Checkout' => null]])

<section class="section">
    <div class="container layout-side">
        <div class="form-box">
            <h3>Traveller details</h3>
            @include('partials.errors')
            <form method="POST" action="{{ route('bookings.store', $tour) }}">
                @csrf
                @foreach (['travel_date', 'travel_time', 'adults', 'kids', 'children'] as $k)
                    <input type="hidden" name="{{ $k }}" value="{{ $b[$k] ?? '' }}">
                @endforeach
                <div class="form-grid">
                    <div class="field"><label for="name">Full name</label><input class="input" id="name" name="name" value="{{ old('name', auth()->user()?->name) }}" required></div>
                    <div class="field"><label for="email">Email</label><input class="input" type="email" id="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required></div>
                    <div class="field full"><label for="phone">Phone</label><input class="input" id="phone" name="phone" value="{{ old('phone', auth()->user()?->phone) }}"></div>
                    <div class="field full"><label for="notes">Special requests (optional)</label><textarea class="input" id="notes" name="notes" style="min-height:110px">{{ old('notes') }}</textarea></div>
                </div>
                <p style="font-size:13px">Your booking will be <b>pending</b> until our team confirms it. We will contact you by email with payment details.</p>
                <button class="btn">Confirm booking</button>
                @guest<p style="font-size:13px;margin-top:14px">Have an account? <a href="{{ route('login') }}" style="color:var(--primary)">Log in</a> to keep track of your bookings.</p>@endguest
            </form>
        </div>
        <aside class="summary">
            <img src="{{ media($tour->image) }}" alt="" style="width:100%;aspect-ratio:1.6;object-fit:cover;border-radius:var(--radius);margin-bottom:14px">
            <h4>{{ $tour->title }}</h4>
            <div class="row"><span>Date</span><b>{{ \Illuminate\Support\Carbon::parse($b['travel_date'])->format('D, M j, Y') }}</b></div>
            @if (! empty($b['travel_time']))<div class="row"><span>Time</span><b>{{ $b['travel_time'] }}</b></div>@endif
            <div class="row"><span>Adults × {{ $b['adults'] }}</span><b>{{ money($b['adults'] * $tour->price, 2) }}</b></div>
            @if ($b['kids'])<div class="row"><span>Kids × {{ $b['kids'] }}</span><b>{{ money($b['kids'] * $tour->kidPrice(), 2) }}</b></div>@endif
            @if ($b['children'])<div class="row"><span>Children × {{ $b['children'] }}</span><b>{{ money($b['children'] * $tour->childPrice(), 2) }}</b></div>@endif
            <div class="total-row"><span>Total</span><b>{{ money($total, 2) }}</b></div>
        </aside>
    </div>
</section>
@endsection
