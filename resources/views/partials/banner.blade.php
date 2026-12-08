{{-- @include('partials.banner', ['title' => .., 'image' => .., 'crumbs' => [label => url|null]]) --}}
<section class="banner" style="background-image:url('{{ media($image ?? null) }}')">
    <div class="container">
        <h1>{{ $title }}</h1>
        <div class="crumbs">
            <a href="{{ route('home') }}">Home</a>
            @foreach ($crumbs ?? [] as $label => $url)
                / @if ($url && ! $loop->last)<a href="{{ $url }}">{{ $label }}</a>@else<span>{{ $label }}</span>@endif
            @endforeach
        </div>
    </div>
</section>
