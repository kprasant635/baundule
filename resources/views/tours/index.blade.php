@extends('layouts.app')
@section('title', 'Tour Packages')

@php
    $selCats = (array) request('categories', []);
    $selDests = (array) request('destinations', []);
    $pMin = (int) request('price_min', 0);
    $pMax = (int) request('price_max', $maxPrice);
@endphp

@section('content')
@include('partials.banner', ['title' => 'Tour Package', 'image' => setting('banner_tours'), 'crumbs' => ['Tour Package' => null]])
<div class="container search-wrap-banner">@include('partials.search-box')</div>

<section class="section-sm" style="padding-bottom:100px">
    <div class="container layout-side left">
        <form id="filters" method="GET" action="{{ route('tours.index') }}">
            @foreach (['destination', 'type', 'guests', 'date', 'kind'] as $keep)
                @if (request()->filled($keep))<input type="hidden" name="{{ $keep }}" value="{{ request($keep) }}">@endif
            @endforeach

            <div class="widget">
                <h4>Search</h4>
                <div class="input-icon" style="--x:1"><input class="input" name="q" value="{{ request('q') }}" placeholder="Type anything..." style="padding-left:16px;padding-right:40px"><button style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted)" aria-label="Search"><x-icon name="search" size="18" /></button></div>
            </div>

            <div class="widget">
                <h4>Filter By</h4>
                <div class="range" data-range data-max="{{ $maxPrice }}">
                    <div class="rail"></div><div class="fill"></div>
                    <input type="range" name="price_min" min="0" max="{{ $maxPrice }}" value="{{ $pMin }}" aria-label="Minimum price">
                    <input type="range" name="price_max" min="0" max="{{ $maxPrice }}" value="{{ $pMax }}" aria-label="Maximum price">
                </div>
                <div class="range-values"><span data-min-label>{{ money($pMin, 2) }}</span><span data-max-label>{{ money($pMax, 2) }}</span></div>
                <button class="btn btn-sm">Submit</button>
            </div>

            @if ($categories->isNotEmpty())
            <div class="widget">
                <h4>Categories</h4>
                @foreach ($categories as $c)
                    <label class="check"><input type="checkbox" name="categories[]" value="{{ $c->slug }}" @checked(in_array($c->slug, $selCats)) data-auto> {{ $c->name }}</label>
                @endforeach
            </div>
            @endif

            @if ($destinationGroups->isNotEmpty())
            <div class="widget">
                <h4>Destinations</h4>
                @foreach ($destinationGroups as $continent => $list)
                    <h6>{{ $continent }}</h6>
                    @foreach ($list as $d)
                        <label class="check"><input type="checkbox" name="destinations[]" value="{{ $d->slug }}" @checked(in_array($d->slug, $selDests)) data-auto> {{ $d->name }}</label>
                    @endforeach
                @endforeach
            </div>
            @endif

            <div class="widget">
                <h4>Reviews</h4>
                @foreach ([5 => '5 Stars', 4 => '4 Stars & Up', 3 => '3 Stars & Up', 2 => '2 Stars & Up', 1 => '1 Stars & Up'] as $v => $label)
                    <label class="check"><input type="radio" name="rating" value="{{ $v }}" @checked(request('rating') == $v) data-auto> {{ $label }}</label>
                @endforeach
            </div>

            @if (request()->hasAny(['q', 'categories', 'destinations', 'rating', 'price_min', 'destination', 'type', 'guests', 'kind']))
                <a href="{{ route('tours.index') }}" class="link-red">Clear all filters <x-icon name="x" size="14" /></a>
            @endif
        </form>

        <div>
            <div class="toolbar">
                <span>{{ $tours->total() }} {{ \Illuminate\Support\Str::plural('Tour', $tours->total()) }}</span>
                <label style="display:flex;align-items:center;gap:8px">Sort by <x-icon name="sort" size="16" />
                    <select class="select" form="filters" name="sort" data-auto>
                        @foreach ($sorts as $k => $label)<option value="{{ $k }}" @selected(request('sort', 'newest') === $k)>{{ $label }}</option>@endforeach
                    </select>
                </label>
            </div>
            @if ($tours->isEmpty())
                <div class="empty"><h3>No tours match your filters</h3><p>Try widening your search.</p><a href="{{ route('tours.index') }}" class="btn btn-sm">Show all tours</a></div>
            @else
                <div class="grid g-3">
                    @foreach ($tours as $tour)
                        @include('partials.tour-card')
                    @endforeach
                </div>
                {{ $tours->links() }}
            @endif
        </div>
    </div>
</section>
@endsection
