{{-- Destination mosaic: repeating blocks of 6 (tall card on the right, then on the left) --}}
<div class="mosaic">
    @foreach ($destinations->values() as $i => $d)
        @php
            $pos = $i % 12;
            $cls = match (true) {
                $pos === 3, $pos === 6 => 'tall',
                $pos === 4, $pos === 10 => 'w4',
                $pos === 5, $pos === 11 => 'w5',
                default => '',
            };
        @endphp
        <a href="{{ route('destinations.show', $d) }}" class="d-card {{ $cls }}">
            <img src="{{ media($d->image) }}" alt="{{ $d->name }}" loading="lazy">
            <div class="cap"><small>{{ number_format($d->travelers_count) }} Travelers</small><strong>{{ $d->name }}</strong></div>
        </a>
    @endforeach
</div>
