@php $wished = in_array($tour->id, $wishIds ?? []); @endphp
<article class="tour-card">
    <a href="{{ route('tours.show', $tour) }}" class="thumb">
        <img src="{{ media($tour->image) }}" alt="{{ $tour->title }}" loading="lazy">
    </a>
    <button type="button" class="wish {{ $wished ? 'on' : '' }}" data-wish="{{ route('tours.wishlist', $tour) }}" aria-label="Save to wishlist"><x-icon name="heart" size="14" /></button>
    <div class="body">
        <div class="loc">{{ $tour->location ?: $tour->destination?->name }}</div>
        <h3><a href="{{ route('tours.show', $tour) }}">{{ $tour->title }}</a></h3>
        <div class="meta">
            @if (($tour->reviews_count ?? 0) > 0)
                <span class="rate"><x-icon name="star" size="10" /> {{ number_format($tour->reviews_avg_rating, 1) }}</span>
                <span>{{ $tour->reviews_count }} {{ \Illuminate\Support\Str::plural('review', $tour->reviews_count) }}</span>
            @else
                <span>No reviews yet</span>
            @endif
            @if ($tour->duration)<span class="dur"><x-icon name="clock" size="13" /> {{ $tour->duration }}</span>@endif
        </div>
    </div>
    <div class="foot">
        <span>Starting From</span>
        <span class="price-script">{{ money($tour->price) }}</span>
    </div>
</article>
