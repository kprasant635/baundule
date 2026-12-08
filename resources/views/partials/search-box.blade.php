@php
    $sbDest = \App\Models\Destination::active()->get(['name', 'slug']);
    $sbCats = \App\Models\TourCategory::where('is_active', true)->orderBy('sort_order')->get(['name', 'slug']);
@endphp
<form class="search-box" action="{{ route('tours.index') }}" method="GET">
    <div>
        <label for="sb-dest">Destination</label>
        <div class="input-icon"><x-icon name="send" size="15" />
            <select id="sb-dest" class="select input" name="destination">
                <option value="">Where to go?</option>
                @foreach ($sbDest as $d)<option value="{{ $d->slug }}" @selected(request('destination') === $d->slug)>{{ $d->name }}</option>@endforeach
            </select>
        </div>
    </div>
    <div>
        <label for="sb-type">Type</label>
        <div class="input-icon"><x-icon name="flag" size="15" />
            <select id="sb-type" class="select input" name="type">
                <option value="">Activity</option>
                @foreach ($sbCats as $c)<option value="{{ $c->slug }}" @selected(request('type') === $c->slug)>{{ $c->name }}</option>@endforeach
            </select>
        </div>
    </div>
    <div>
        <label for="sb-when">When</label>
        <div class="input-icon"><x-icon name="calendar" size="15" /><input id="sb-when" class="input" type="date" name="date" value="{{ request('date') }}" min="{{ now()->toDateString() }}"></div>
    </div>
    <div>
        <label for="sb-guests">Guests</label>
        <div class="input-icon"><x-icon name="users" size="15" /><input id="sb-guests" class="input" type="number" min="0" name="guests" placeholder="0" value="{{ request('guests') }}"></div>
    </div>
    <button class="btn" type="submit">Search</button>
</form>
