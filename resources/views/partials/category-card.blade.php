<a href="{{ route('tours.index', ['categories' => [$cat->slug]]) }}" class="cat-card">
    @if ($cat->icon)<img src="{{ media($cat->icon) }}" alt="">@else<span class="ph"><x-icon name="flag" size="20" /></span>@endif
    <h4>{{ $cat->name }}</h4>
    <small>{{ $cat->tours_count }} Tours+</small>
    @if (! ($compact ?? false) && $cat->min_price)<div class="from">From <b>{{ money($cat->min_price) }}</b></div>@endif
</a>
