@extends('layouts.app')
@section('title', 'About')

@section('content')
@include('partials.banner', ['title' => 'About', 'image' => setting('banner_about'), 'crumbs' => ['About' => null]])

<section class="section">
    <div class="container why">
        <div class="collage">
            <img class="c1" src="{{ media(setting('about_image_1')) }}" alt="" loading="lazy">
            <img class="c2" src="{{ media(setting('about_image_2')) }}" alt="" loading="lazy">
            @if (setting('video_url'))
                <a href="{{ setting('video_url') }}" class="watch" data-video><x-icon name="play" size="20" /> Watch Now</a>
            @endif
        </div>
        <div>
            @include('partials.sec-title', ['sub' => setting('about_subtitle'), 'title' => setting('about_title'), 'class' => 'left'])
            <div class="prose">{!! setting('about_text') !!}</div>
        </div>
    </div>
    <div class="container" style="margin-top:70px">@include('partials.stats')</div>
</section>

@if ($features->isNotEmpty())
<section class="section bg-soft">
    <div class="container">
        @include('partials.sec-title', ['sub' => 'Features', 'title' => 'Why Choose Us'])
        <div class="grid g-3">
            @foreach ($features as $f)
                <div class="feature">
                    @if ($f->icon)<img src="{{ media($f->icon) }}" alt="">@else<span class="ph"><x-icon name="check" size="30" /></span>@endif
                    <h4>{{ $f->title }}</h4>
                    <p>{{ $f->description }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

@if ($team->isNotEmpty())
<section class="section">
    <div class="container">
        @include('partials.sec-title', ['sub' => 'Team', 'title' => 'Our Amazing Team'])
        <div class="slider" data-slider>
            <div class="slider-track" style="grid-auto-columns:calc((100% - 4 * 24px) / 5)">
                @foreach ($team as $m)
                    <div class="team-card">
                        <div class="ph">
                            <img src="{{ media($m->photo) }}" alt="{{ $m->name }}" loading="lazy">
                            <div class="soc">
                                @foreach (['facebook', 'twitter', 'linkedin'] as $s)
                                    @if ($m->$s)<a href="{{ $m->$s }}" target="_blank" rel="noopener" aria-label="{{ $s }}"><x-icon :name="$s" size="16" /></a>@endif
                                @endforeach
                            </div>
                        </div>
                        <h4>{{ $m->name }}</h4>
                        <small>{{ $m->position }}</small>
                    </div>
                @endforeach
            </div>
            <div class="dots"></div>
        </div>
    </div>
</section>
@endif

@include('partials.testimonials')
@include('partials.partners')
@endsection
