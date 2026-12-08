@if ($partners->isNotEmpty())
<div class="container">
    <div class="partners">
        @foreach ($partners as $p)
            <a href="{{ $p->url ?: '#' }}" @if($p->url) target="_blank" rel="noopener" @endif title="{{ $p->name }}">
                @if ($p->logo)<img src="{{ media($p->logo) }}" alt="{{ $p->name }}" loading="lazy">@else<span class="pname">{{ $p->name }}</span>@endif
            </a>
        @endforeach
    </div>
</div>
@endif
