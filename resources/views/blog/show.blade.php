@extends('layouts.app')
@section('title', $post->title)
@section('description', $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body), 155))

@php $url = urlencode(route('blog.show', $post)); $txt = urlencode($post->title); @endphp

@section('content')
<section class="section-sm" style="padding-top:30px">
    <div class="container">
        <div class="crumbs crumbs-dark text-center" style="margin-bottom:20px"><a href="{{ route('home') }}">Home</a> / <a href="{{ route('blog.index') }}">Blog</a> / <span>Blog Details</span></div>
        @if ($post->image)<div class="article-hero"><img src="{{ media($post->image) }}" alt="{{ $post->title }}"></div>@endif

        <article class="article">
            <div class="post-meta"><span style="font-weight:600;color:var(--heading)">{{ $post->published_at?->format('F j, Y') }}</span><span class="dot" style="font-weight:600;color:var(--heading)">{{ $post->author?->name ?? 'Admin' }}</span>
                @if ($post->category)<a href="{{ route('blog.index', ['category' => $post->category->slug]) }}" class="dot">{{ $post->category->name }}</a>@endif
            </div>
            <h1>{{ $post->title }}</h1>
            <div class="prose">{!! $post->body !!}</div>

            <div class="share-row">
                <div class="share">Share:
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $url }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><x-icon name="facebook" size="16" /></a>
                    <a href="https://twitter.com/intent/tweet?url={{ $url }}&text={{ $txt }}" target="_blank" rel="noopener" aria-label="Share on Twitter"><x-icon name="twitter" size="16" /></a>
                    <a href="https://wa.me/?text={{ $txt }}%20{{ $url }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><x-icon name="whatsapp" size="16" /></a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $url }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><x-icon name="linkedin" size="16" /></a>
                    <button type="button" data-share aria-label="Copy link"><x-icon name="link" size="16" /></button>
                </div>
                @if (! empty($post->tags))
                    <div class="tags">@foreach ($post->tags as $t)<a href="{{ route('blog.index', ['tag' => $t]) }}">{{ $t }}</a>@endforeach</div>
                @endif
            </div>

            @if ($post->author)
                <div class="author-box">
                    @if ($post->author->avatar)<img src="{{ media($post->author->avatar) }}" alt="{{ $post->author->name }}">@else<div class="av">{{ mb_substr($post->author->name, 0, 1) }}</div>@endif
                    <div>
                        <h5 style="margin:0">{{ $post->author->name }}</h5>
                        <small style="color:var(--muted)">Author</small>
                        @if ($post->author->bio)<p style="margin:10px 0 0;font-size:14px">{{ $post->author->bio }}</p>@endif
                    </div>
                </div>
            @endif

            @if ($prev || $next)
            <div class="prevnext">
                <div>
                    @if ($prev)
                        <div class="lbl"><x-icon name="arrow-left" size="14" /> Prev</div>
                        <a href="{{ route('blog.show', $prev) }}" class="item"><img src="{{ media($prev->image) }}" alt=""><div><small style="font-size:11px;color:var(--muted)">{{ $prev->published_at?->format('M j, Y') }}</small><h6>{{ $prev->title }}</h6></div></a>
                    @endif
                </div>
                <div class="next">
                    @if ($next)
                        <div class="lbl">Next <x-icon name="arrow-right" size="14" /></div>
                        <a href="{{ route('blog.show', $next) }}" class="item"><img src="{{ media($next->image) }}" alt=""><div><small style="font-size:11px;color:var(--muted)">{{ $next->published_at?->format('M j, Y') }}</small><h6>{{ $next->title }}</h6></div></a>
                    @endif
                </div>
            </div>
            @endif

            <h3 class="block-title">{{ $comments->count() }} {{ \Illuminate\Support\Str::plural('Comment', $comments->count()) }}</h3>
            @foreach ($comments as $c)
                <div class="comment">
                    <div class="av">{{ mb_strtoupper(mb_substr($c->name, 0, 1)) }}</div>
                    <div><small style="color:var(--muted)">{{ $c->created_at->format('F j, Y') }}</small><h5 style="margin:0 0 6px">{{ $c->name }}</h5><p style="font-size:14px">{{ $c->body }}</p></div>
                </div>
            @endforeach

            <div class="form-box" id="reply" style="margin-top:20px">
                <h3>Leave Reply</h3>
                @include('partials.errors', ['bag' => 'comment'])
                <form method="POST" action="{{ route('blog.comment', $post) }}#reply" class="form-grid">
                    @csrf
                    <input class="input" name="name" placeholder="Your name" value="{{ old('name', auth()->user()?->name) }}" required>
                    <input class="input" type="email" name="email" placeholder="Email address" value="{{ old('email', auth()->user()?->email) }}" required>
                    <textarea class="input full" name="body" placeholder="Write your comment" required>{{ old('body') }}</textarea>
                    <div class="full"><button class="btn">Post Comment</button></div>
                </form>
            </div>
        </article>
    </div>
</section>
@endsection
