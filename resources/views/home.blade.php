@extends('layouts.app')

@section('content')
<section class="hero" style="background-image:url('{{ media(setting('hero_image')) }}')">
    <div class="container">
        <span class="script">{{ setting('hero_subtitle') }}</span>
        <h1>{{ setting('hero_title') }}</h1>
        <p>{{ setting('hero_text') }}</p>
    </div>
</section>
<div class="container search-wrap">@include('partials.search-box')</div>

@if (setting('home_show_tours') && $tours->isNotEmpty())
<section class="section">
    <div class="container">
        @include('partials.sec-title', ['sub' => 'Tours', 'title' => 'Most Popular Tours'])
        <div class="slider" data-slider>
            <div class="slider-track">
                @foreach ($tours as $tour)
                    @include('partials.tour-card')
                @endforeach
            </div>
            <div class="dots"></div>
        </div>
        @if (setting('home_show_stats'))
            <div style="margin-top:60px">@include('partials.stats')</div>
        @endif
    </div>
</section>
@endif

@if (setting('home_show_destinations') && $destinations->isNotEmpty())
<section class="section bg-soft">
    <div class="container">
        @include('partials.sec-title', ['sub' => 'Destination', 'title' => 'Top Attractions Destinations'])
        @include('partials.mosaic')
        <div class="text-center" style="margin-top:40px"><a href="{{ route('destinations.index') }}" class="btn btn-outline">View all destinations</a></div>
    </div>
</section>
@endif

@if (setting('home_show_why'))
<section class="section">
    <div class="container why">
        <div class="collage">
            <img class="c1" src="{{ media(setting('why_image_1')) }}" alt="" loading="lazy">
            <img class="c2" src="{{ media(setting('why_image_2')) }}" alt="" loading="lazy">
            @if (setting('video_url'))
                <a href="{{ setting('video_url') }}" class="watch" data-video><x-icon name="play" size="20" /> Watch Now</a>
            @endif
        </div>
        <div>
            @include('partials.sec-title', ['sub' => setting('why_subtitle'), 'title' => setting('why_title'), 'class' => 'left'])
            <p>{{ setting('why_text') }}</p>
            <ul class="checklist">
                @foreach (lines(setting('why_points')) as $point)
                    <li><x-icon name="check" size="16" /> {{ $point }}</li>
                @endforeach
            </ul>
            <a href="{{ route('contact') }}" class="btn btn-outline btn-sm">Contact Us</a>
        </div>
    </div>
</section>
@endif

@if (setting('home_show_categories') && $categories->isNotEmpty())
<section class="section" style="padding-top:0">
    <div class="container" style="border-top:1px solid var(--line);padding-top:90px">
        @include('partials.sec-title', ['sub' => 'Browse By Category', 'title' => 'Pick A Tour Type'])
        <div class="slider cols-6" data-slider>
            <div class="slider-track">
                @foreach ($categories as $cat)
                    @include('partials.category-card')
                @endforeach
            </div>
            <div class="dots"></div>
        </div>
    </div>
</section>
@endif

@if (setting('home_show_testimonials'))
    @include('partials.testimonials')
@endif

@if (setting('home_show_blog') && $posts->isNotEmpty())
<section class="section">
    <div class="container">
        @include('partials.sec-title', ['sub' => 'Updates', 'title' => 'Latest Travel Guide'])
        @include('partials.mini-posts')
    </div>
</section>
@endif

@if (setting('home_show_partners'))
    <div class="bg-soft">@include('partials.partners')</div>
@endif
@endsection
