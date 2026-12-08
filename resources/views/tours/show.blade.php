@extends('layouts.app')
@section('title', $tour->title)
@section('description', \Illuminate\Support\Str::limit(strip_tags($tour->overview), 155))

@php
    $photos = collect([$tour->image])->merge($tour->gallery ?? [])->filter()->values();
    $avg = round((float) $reviews->avg('rating'), 1);
    $label = $avg >= 4.5 ? 'Excellent' : ($avg >= 4 ? 'Very good' : ($avg >= 3 ? 'Good' : ($avg > 0 ? 'Fair' : 'No reviews')));
    $wished = auth()->check() && auth()->user()->wishlist()->whereKey($tour->id)->exists();
    $prices = ['adults' => (float) $tour->price, 'kids' => $tour->kidPrice(), 'children' => $tour->childPrice()];
@endphp

@section('content')
<section class="section-sm" style="padding-top:40px">
    <div class="container layout-side">
        <div>
            <div class="tour-hero" data-gallery='@json($photos->map(fn ($p) => media($p)))'>
                <img src="{{ media($photos->first()) }}" alt="{{ $tour->title }}" data-open="0" style="cursor:zoom-in">
                <div class="actions">
                    @if ($tour->video_url)<a href="{{ $tour->video_url }}" data-video>Video <x-icon name="video" size="14" /></a>@endif
                    @if ($photos->count() > 1)<button type="button" data-open="0">Gallery <x-icon name="image" size="14" /></button>@endif
                </div>
            </div>

            <div class="tour-head">
                <div>
                    <div class="loc"><x-icon name="pin" size="15" /> {{ $tour->location ?: $tour->destination?->name }}
                        @if ($tour->map_query)<a href="#map">View on map</a>@endif
                    </div>
                    <h1>{{ $tour->title }}</h1>
                </div>
                <div class="tools">
                    <button type="button" data-share aria-label="Share"><x-icon name="share" size="18" /></button>
                    <button type="button" class="{{ $wished ? 'on' : '' }}" data-wish="{{ route('tours.wishlist', $tour) }}" aria-label="Save to wishlist" style="{{ $wished ? 'color:var(--primary)' : '' }}"><x-icon name="heart" size="18" /></button>
                </div>
            </div>

            <div class="facts">
                <div>From<b class="red">{{ money($tour->price) }}</b></div>
                @if ($tour->duration)<div>Duration<b>{{ $tour->duration }}</b></div>@endif
                @if ($tour->max_people)<div>Max People<b>{{ $tour->max_people }}</b></div>@endif
                @if ($tour->min_age)<div>Min Age<b>{{ $tour->min_age }}</b></div>@endif
                @if ($tour->categories->isNotEmpty())<div>Tour Type<b>{{ $tour->categories->pluck('name')->implode(', ') }}</b></div>@endif
                <div>Reviews<b><x-icon name="star" size="13" style="color:var(--primary);fill:var(--primary)" /> {{ $avg ?: '–' }} <small style="font-weight:400;color:var(--muted)">({{ $reviews->count() }} reviews)</small></b></div>
            </div>

            @if ($tour->overview)
                <h3 class="block-title">Overview</h3>
                <div class="prose">{!! $tour->overview !!}</div>
            @endif

            @if (! empty($tour->included) || ! empty($tour->excluded))
                <h3 class="block-title">Included/Exclude</h3>
                <div class="incl">
                    <ul class="plain yes">@foreach ($tour->included ?? [] as $i)<li><x-icon name="check" size="16" /> {{ $i }}</li>@endforeach</ul>
                    <ul class="plain no">@foreach ($tour->excluded ?? [] as $i)<li><x-icon name="x" size="16" /> {{ $i }}</li>@endforeach</ul>
                </div>
            @endif

            @if (! empty($tour->itinerary))
                <h3 class="block-title">Tour Plan</h3>
                <div class="accordion">
                    @foreach ($tour->itinerary as $i => $day)
                        <details @if($i === 0) open @endif>
                            <summary>Day {{ $i + 1 }}: {{ $day['title'] ?? '' }} <x-icon name="chevron-down" size="16" /></summary>
                            <div class="acc-body">{!! nl2br(e($day['description'] ?? '')) !!}</div>
                        </details>
                    @endforeach
                </div>
            @endif

            <h3 class="block-title">Calendar &amp; Prices</h3>
            <div class="calendar" data-calendar data-price="{{ money($tour->price) }}" data-min="{{ now()->toDateString() }}">
                <div class="cal-head">
                    <span data-cal-title></span>
                    <span><button type="button" data-cal-prev aria-label="Previous month"><x-icon name="chevron-left" size="16" /></button><button type="button" data-cal-next aria-label="Next month"><x-icon name="chevron-right" size="16" /></button></span>
                </div>
                <div class="cal-grid" data-cal-grid></div>
            </div>

            @if ($map = map_embed($tour->map_query))
                <h3 class="block-title" id="map">Map</h3>
                <iframe class="map-frame" src="{{ $map }}" height="380" loading="lazy" title="Tour map"></iframe>
            @endif

            <h3 class="block-title">Average Reviews</h3>
            <div class="review-summary">
                <div class="score"><b>{{ number_format($avg, 1) }}</b><small><x-icon name="star" size="12" style="fill:#fff" /> {{ $label }}</small></div>
                <div class="bars">
                    @foreach ($aspects as $a)
                        <div class="bar"><label><span>{{ $a['label'] }}</span><span>{{ number_format($a['value'], 1) }}</span></label><div class="track"><i style="width:{{ $a['value'] * 20 }}%"></i></div></div>
                    @endforeach
                </div>
            </div>

            <h4 style="margin:30px 0 16px;font-size:15px">Showing {{ $reviews->count() }} {{ \Illuminate\Support\Str::plural('review', $reviews->count()) }}</h4>
            @foreach ($reviews as $r)
                <div class="review-item">
                    <div class="av">{{ mb_strtoupper(mb_substr($r->name, 0, 1)) }}</div>
                    <div>
                        <small style="color:var(--muted)">{{ $r->created_at->format('F j, Y') }}</small>
                        <h5>{{ $r->name }}</h5>
                        <span class="rate"><x-icon name="star" size="10" /> {{ number_format($r->rating, 1) }}</span>
                        <p>{{ $r->comment }}</p>
                    </div>
                </div>
            @endforeach

            <div class="form-box" id="review" style="margin-top:30px">
                <h3>Add a review</h3>
                @include('partials.errors', ['bag' => 'review'])
                <form method="POST" action="{{ route('tours.review', $tour) }}#review">
                    @csrf
                    <div class="rating-grid">
                        @foreach (\App\Models\Review::ASPECTS as $key => $aspect)
                            <div>
                                <span>{{ $aspect }}</span>
                                <div class="star-input">
                                    @for ($s = 5; $s >= 1; $s--)
                                        <input type="radio" id="{{ $key.$s }}" name="{{ $key }}" value="{{ $s }}" @checked(old($key, 5) == $s)>
                                        <label for="{{ $key.$s }}" title="{{ $s }}"><x-icon name="star" size="16" /></label>
                                    @endfor
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <div class="form-grid">
                        <input class="input" name="name" placeholder="Your name" value="{{ old('name', auth()->user()?->name) }}" required>
                        <input class="input" type="email" name="email" placeholder="Email address" value="{{ old('email', auth()->user()?->email) }}" required>
                        <textarea class="input full" name="comment" placeholder="Write your comment" required>{{ old('comment') }}</textarea>
                        <div class="full"><button class="btn">Submit review</button></div>
                    </div>
                </form>
            </div>
        </div>

        <aside class="sticky">
            <form class="book-card" method="POST" action="{{ route('bookings.checkout', $tour) }}" data-booking='@json($prices)'>
                @csrf
                <div class="price">{{ money($tour->price) }} <small>/ per person</small></div>
                @include('partials.errors')
                <div class="field">
                    <label class="t" for="travel_date">Date</label>
                    <input class="input" type="date" id="travel_date" name="travel_date" min="{{ now()->toDateString() }}" value="{{ old('travel_date') }}" required>
                </div>
                @if (! empty($tour->available_times))
                    <div class="field">
                        <label class="t" for="travel_time">Time</label>
                        <select class="select input" id="travel_time" name="travel_time">
                            @foreach ($tour->available_times as $t)<option @selected(old('travel_time') === $t)>{{ $t }}</option>@endforeach
                        </select>
                    </div>
                @endif
                <label class="t">Ticket</label>
                @foreach (['adults' => 'Adults (18+ years)', 'kids' => 'Kids (12+ years)', 'children' => 'Children (3+ years)'] as $key => $lbl)
                    <div class="ticket">
                        <span>{{ $lbl }} <small style="color:var(--muted)">{{ money($prices[$key]) }}</small></span>
                        <span class="qty">
                            <button type="button" data-step="-1" aria-label="Fewer"><x-icon name="minus" size="12" /></button>
                            <input type="number" name="{{ $key }}" value="{{ old($key, $key === 'adults' ? 1 : 0) }}" min="0" max="{{ $tour->max_people ?: 100 }}" readonly>
                            <button type="button" data-step="1" aria-label="More"><x-icon name="plus" size="12" /></button>
                        </span>
                    </div>
                @endforeach
                <div class="total-row"><span>Total</span><b data-total>{{ money($tour->price) }}</b></div>
                <button class="btn btn-block">Book now</button>
            </form>
        </aside>
    </div>
</section>

@if ($related->isNotEmpty())
<section class="section">
    <div class="container">
        @include('partials.sec-title', ['sub' => 'Tours', 'title' => 'You may also like...'])
        <div class="slider" data-slider>
            <div class="slider-track">
                @foreach ($related as $tour)
                    @include('partials.tour-card')
                @endforeach
            </div>
            <div class="dots"></div>
        </div>
    </div>
</section>
@endif
@endsection
