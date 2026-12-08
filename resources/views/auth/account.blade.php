@extends('layouts.app')
@section('title', 'My account')

@php $tab = in_array(request('tab'), ['bookings', 'wishlist', 'profile']) ? request('tab') : 'bookings'; @endphp

@section('content')
@include('partials.banner', ['title' => 'My Account', 'image' => setting('banner_account'), 'crumbs' => ['Account' => null]])
<section class="section">
    <div class="container">
        <div class="tabs">
            <a href="?tab=bookings" class="{{ $tab === 'bookings' ? 'on' : '' }}">My bookings ({{ $bookings->count() }})</a>
            <a href="?tab=wishlist" class="{{ $tab === 'wishlist' ? 'on' : '' }}">Wishlist ({{ $wishlist->count() }})</a>
            <a href="?tab=profile" class="{{ $tab === 'profile' ? 'on' : '' }}">Profile</a>
        </div>

        @if ($tab === 'bookings')
            @if ($bookings->isEmpty())
                <div class="empty"><h3>No bookings yet</h3><a href="{{ route('tours.index') }}" class="btn btn-sm">Find a tour</a></div>
            @else
                <div style="overflow-x:auto">
                <table class="table">
                    <thead><tr><th>Reference</th><th>Tour</th><th>Travel date</th><th>Guests</th><th>Total</th><th>Status</th></tr></thead>
                    <tbody>
                    @foreach ($bookings as $b)
                        <tr>
                            <td><a href="{{ route('bookings.show', $b->reference) }}" style="color:var(--primary);font-weight:600">{{ $b->reference }}</a></td>
                            <td>@if ($b->tour)<a href="{{ route('tours.show', $b->tour) }}">{{ $b->tour->title }}</a>@else — @endif</td>
                            <td>{{ $b->travel_date->format('M j, Y') }} {{ $b->travel_time }}</td>
                            <td>{{ $b->adults + $b->kids + $b->children }}</td>
                            <td>{{ money($b->total, 2) }}</td>
                            <td><span class="badge {{ $b->status }}">{{ $b->status }}</span></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
                </div>
            @endif
        @elseif ($tab === 'wishlist')
            @if ($wishlist->isEmpty())
                <div class="empty"><h3>Your wishlist is empty</h3><p>Tap the heart on any tour to save it here.</p><a href="{{ route('tours.index') }}" class="btn btn-sm">Browse tours</a></div>
            @else
                <div class="grid g-4">@foreach ($wishlist as $tour) @include('partials.tour-card') @endforeach</div>
            @endif
        @else
            <form method="POST" action="{{ route('account.update') }}" class="form-box" style="max-width:640px">
                @csrf @method('PUT')
                @include('partials.errors')
                <div class="form-grid">
                    <div class="field"><label for="name">Name</label><input class="input" id="name" name="name" value="{{ old('name', $user->name) }}" required></div>
                    <div class="field"><label for="email">Email</label><input class="input" type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required></div>
                    <div class="field full"><label for="phone">Phone</label><input class="input" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"></div>
                    <div class="field full"><label for="current_password">Current password (only to change password)</label><input class="input" type="password" id="current_password" name="current_password"></div>
                    <div class="field"><label for="password">New password</label><input class="input" type="password" id="password" name="password"></div>
                    <div class="field"><label for="password_confirmation">Confirm new password</label><input class="input" type="password" id="password_confirmation" name="password_confirmation"></div>
                </div>
                <button class="btn">Save changes</button>
            </form>
        @endif
    </div>
</section>
@endsection
