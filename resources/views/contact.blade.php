@extends('layouts.app')
@section('title', 'Contact Us')

@section('content')
@include('partials.banner', ['title' => 'Contact Us', 'image' => setting('banner_contact'), 'crumbs' => ['Contact' => null]])

<section class="section">
    <div class="container">
        <div class="grid g-3">
            <div class="info-card"><x-icon name="pin" size="34" /><h4>Location</h4><div>{{ setting('contact_location') }}</div></div>
            <div class="info-card"><x-icon name="phone" size="34" /><h4>Phone</h4><a href="tel:{{ preg_replace('/[^0-9+]/', '', setting('contact_phone')) }}">{{ setting('contact_phone') }}</a></div>
            <div class="info-card"><x-icon name="mail" size="34" /><h4>Email</h4><a href="mailto:{{ setting('contact_email') }}">{{ setting('contact_email') }}</a></div>
        </div>

        <div class="contact-grid">
            <div>
                <span class="script">Have any question?</span>
                <h2>Get in Touch</h2>
                @include('partials.errors')
                <form method="POST" action="{{ route('contact.send') }}" class="form-grid">
                    @csrf
                    <input class="input" name="name" placeholder="Your name" value="{{ old('name', auth()->user()?->name) }}" required>
                    <input class="input" type="email" name="email" placeholder="Email address" value="{{ old('email', auth()->user()?->email) }}" required>
                    <textarea class="input full" name="message" placeholder="Write something..." required>{{ old('message') }}</textarea>
                    <div class="full"><button class="btn" style="padding:16px 40px">Submit</button></div>
                </form>
            </div>
            @if ($map = map_embed(setting('contact_map')))
                <iframe class="map-frame" src="{{ $map }}" height="420" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Map"></iframe>
            @endif
        </div>
    </div>
</section>
@endsection
