@extends('layouts.app')

@section('body_class', 'theme-blue')

@section('content')
<section class="hero2">
    <div class="container">
        <div>
            <span class="script">{{ setting('hero2_subtitle') }}</span>
            <h1>{{ setting('hero_title') }}</h1>
            <p>{{ setting('hero_text') }}</p>
        </div>
        <div class="imgs">
            <img src="{{ media(setting('hero2_image_1')) }}" alt="">
            <img src="{{ media(setting('hero2_image_2')) }}" alt="">
        </div>
        <div class="hero2-search">@include('partials.search-box')</div>
    </div>
</section>

@if (setting('home_show_categories') && $categories->isNotEmpty())
<section class="section bg-soft">
    <div class="container">
        @include('partials.sec-title', ['sub' => 'Browse By Category', 'title' => 'Pick A Tour Type'])
        <div class="slider cols-6" data-slider>
            <div class="slider-track">
                @foreach ($categories as $cat)
                    @include('partials.category-card', ['compact' => true])
                @endforeach
            </div>
            <div class="dots"></div>
        </div>
    </div>
</section>
@endif

@if (setting('home_show_why'))
<section class="section bg-soft" style="padding-top:20px">
    <div class="container why">
        <div class="plan-box">
            <div class="bg"></div>
            <img src="{{ media(setting('why_image_2')) }}" alt="">
            <div class="exp"><b>{{ setting('experience_years') }}+</b> Years of Experience</div>
        </div>
        <div>
            @include('partials.sec-title', ['sub' => setting('why_subtitle'), 'title' => 'Plan Your Trip with '.setting('site_name'), 'class' => 'left'])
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

@if (setting('home_show_destinations') && $destinations->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="sec-head">
            <div class="sec-title left" style="margin:0"><span class="script">Destination</span><h2>Top Destinations</h2></div>
            <a href="{{ route('destinations.index') }}" class="link-arrow">See All <x-icon name="arrow-right" size="16" /></a>
        </div>
        <div class="slider" data-slider>
            <div class="slider-track">
                @foreach ($destinations as $d)
                    <a href="{{ route('destinations.show', $d) }}" class="d2">
                        <img src="{{ media($d->image) }}" alt="{{ $d->name }}" loading="lazy" style="width:100%;aspect-ratio:.82;object-fit:cover">
                        <h4 style="margin:14px 0 0;font-size:15px">{{ $d->name }}</h4>
                        <small style="color:var(--muted)">{{ number_format($d->travelers_count) }} Travelers</small>
                    </a>
                @endforeach
            </div>
            <div class="dots"></div>
        </div>
    </div>
</section>
@endif

@if (setting('home_show_tours') && $tours->isNotEmpty())
<section class="section navy-sec">
    <div class="container">
        @include('partials.sec-title', ['sub' => 'Tours', 'title' => 'Featured Tours'])
        <div class="slider" data-slider>
            <div class="slider-track">
                @foreach ($tours as $tour)
                    @include('partials.tour-card')
                @endforeach
            </div>
            <div class="dots"></div>
        </div>
    </div>
</section>
@endif

@if (setting('home_show_stats'))
<section class="section">
    <div class="container keep">
        <div>
            @include('partials.sec-title', ['sub' => 'Why We Are Best', 'title' => 'Keep Things Flexible', 'class' => 'left'])
            <a href="{{ route('contact') }}" class="btn btn-outline btn-sm">Contact Us</a>
            @include('partials.stats')
        </div>
        <div class="keep-imgs">
            <img class="k1" src="{{ media(setting('about_image_1')) }}" alt="" loading="lazy">
            <img class="k2" src="{{ media(setting('hero2_image_1')) }}" alt="" loading="lazy">
            <img class="k3" src="{{ media(setting('why_image_1')) }}" alt="" loading="lazy">
        </div>
    </div>
</section>
@endif

@if (setting('home_show_testimonials'))
    @include('partials.testimonials')
@endif

<section class="cta-sec" style="background-image:url('{{ media(setting('cta_image')) }}')">
    <div class="container">
        <div>
            @if (setting('video_url'))<a href="{{ setting('video_url') }}" data-video style="color:#F9C22E;display:inline-block;margin-bottom:20px"><x-icon name="play" size="40" /></a>@endif
            <div class="script">{{ setting('cta_subtitle') }}</div>
            <h2>{{ setting('cta_title') }}</h2>
            <a href="{{ route('contact') }}" class="btn btn-outline btn-sm">Contact Us</a>
        </div>
        <div class="cta-tiles">
            @foreach ($categories->take(4) as $cat)
                <a href="{{ route('tours.index', ['categories' => [$cat->slug]]) }}">
                    @if ($cat->icon)<img src="{{ media($cat->icon) }}" alt="">@else<span class="ph"><x-icon name="flag" size="20" /></span>@endif
                    {{ $cat->name }}
                </a>
            @endforeach
        </div>
    </div>
</section>

@if (setting('home_show_partners') && $partners->isNotEmpty())
<div class="partners-navy">
    <div class="sec-title" style="margin:0"><span class="script" style="color:#F9C22E">Our trusted partners</span></div>
    @include('partials.partners')
</div>
@endif

@if (setting('home_show_blog') && $posts->isNotEmpty())
<section class="section">
    <div class="container">
        @include('partials.sec-title', ['sub' => 'Updates', 'title' => 'Latest Travel Guide'])
        @include('partials.mini-posts')
        <div class="insta" style="margin-top:80px">
            @foreach ($tours->take(5) as $t)
                <a href="{{ route('tours.show', $t) }}"><img src="{{ media($t->image) }}" alt="{{ $t->title }}" loading="lazy"></a>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
