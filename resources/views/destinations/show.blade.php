@extends('layouts.app')
@section('title', $destination->name)

@php
    $photos = collect([$destination->image])->merge($destination->gallery ?? [])->filter()->values();
    $short = \Illuminate\Support\Str::of($destination->name)->explode(' ')->count() > 1
        ? collect(explode(' ', $destination->name))->map(fn ($w) => mb_substr($w, 0, 1))->implode('')
        : $destination->name;
@endphp

@section('content')
@include('partials.banner', [
    'title' => $destination->name,
    'image' => $destination->banner_image ?: $destination->image,
    'crumbs' => ['Destination' => route('destinations.index'), $destination->name => null],
])

<section class="section-sm">
    <div class="container layout-side">
        <div>
            <div data-gallery='@json($photos->map(fn ($p) => media($p)))'>
                <img class="gallery-main" src="{{ media($photos->first()) }}" alt="{{ $destination->name }}" data-open="0">
                @if ($photos->count() > 1)
                    <div class="thumbs">
                        @foreach ($photos->slice(1, 4)->values() as $i => $p)
                            <button type="button" data-open="{{ $i + 1 }}">
                                <img src="{{ media($p) }}" alt="" loading="lazy">
                                @if ($loop->last && $photos->count() > 5)
                                    <span class="more"><b>{{ $photos->count() - 5 }}+</b>More photo</span>
                                @endif
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($destination->about)
                <h3 class="block-title">About {{ $short }}</h3>
                <div class="prose">{!! $destination->about !!}</div>
            @endif

            @if (! empty($destination->basic_info))
                <h3 class="block-title">Basic Information</h3>
                <div class="info-table">
                    <dl>
                        @foreach ($destination->basic_info as $row)
                            <dt>{{ $row['label'] ?? '' }}</dt><dd>{{ $row['value'] ?? '' }}</dd>
                        @endforeach
                    </dl>
                </div>
            @endif
        </div>

        <aside class="sticky">
            @if ($map = map_embed($destination->map_query ?: $destination->name))
                <h4 style="font-size:16px">City Map</h4>
                <iframe class="map-frame" src="{{ $map }}" height="240" loading="lazy" title="Map of {{ $destination->name }}" style="margin-bottom:24px"></iframe>
            @endif
            @if (! empty($destination->weather))
                <div class="side-box">
                    <h4>Weather</h4>
                    <ul class="plain weather">
                        @foreach ($destination->weather as $w)
                            <li><span>{{ $w['period'] ?? '' }}</span><span>{{ $w['temp'] ?? '' }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <a href="{{ route('tours.index', ['destination' => $destination->slug]) }}" class="btn btn-block">Browse tours in {{ $destination->name }}</a>
        </aside>
    </div>
</section>

@foreach (['tours' => 'Popular Tours in', 'activities' => 'Activities in'] as $var => $heading)
    @if ($$var->isNotEmpty())
    <section class="section {{ $var === 'activities' ? 'bg-soft' : '' }}">
        <div class="container">
            <div class="sec-head">
                <h2>{{ $heading }} {{ $short }}</h2>
                <a href="{{ route('tours.index', ['destination' => $destination->slug, 'kind' => $var === 'tours' ? 'tour' : 'activity']) }}" class="link-arrow">See All <x-icon name="arrow-right" size="16" /></a>
            </div>
            <div class="slider" data-slider>
                <div class="slider-track">
                    @foreach ($$var as $tour)
                        @include('partials.tour-card')
                    @endforeach
                </div>
                <div class="dots"></div>
            </div>
        </div>
    </section>
    @endif
@endforeach
@endsection
