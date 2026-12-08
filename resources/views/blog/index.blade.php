@extends('layouts.app')
@section('title', $category?->name ?? 'Blog')

@section('content')
@include('partials.banner', ['title' => 'Our Blog', 'image' => setting('banner_blog'), 'crumbs' => $category ? ['Blog' => route('blog.index'), $category->name => null] : ['Blog' => null]])

<section class="section">
    <div class="container layout-side">
        <div>
            @if (request('q') || request('tag'))
                <p style="margin-bottom:30px">Showing results for <b>{{ request('q') ?: '#'.request('tag') }}</b> — <a href="{{ route('blog.index') }}" class="link-red">clear</a></p>
            @endif
            @forelse ($posts as $post)
                <article class="post-card">
                    <a href="{{ route('blog.show', $post) }}" class="img"><img src="{{ media($post->image) }}" alt="{{ $post->title }}" loading="lazy"></a>
                    <div class="post-meta" style="margin-top:18px"><span>{{ $post->published_at?->format('F j, Y') }}</span><span class="dot">{{ $post->author?->name ?? 'Admin' }}</span></div>
                    <h2><a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a></h2>
                    <p>{{ $post->excerpt ?: \Illuminate\Support\Str::limit(strip_tags($post->body), 170) }}</p>
                    <a href="{{ route('blog.show', $post) }}" class="link-red">Read more <x-icon name="arrow-right" size="14" /></a>
                </article>
            @empty
                <div class="empty">No posts found.</div>
            @endforelse
            {{ $posts->links() }}
        </div>

        <aside>
            <div class="widget">
                <h4>Search</h4>
                <form action="{{ route('blog.index') }}" class="input-icon">
                    <input class="input" name="q" value="{{ request('q') }}" placeholder="Type anything..." style="padding-left:16px;padding-right:40px">
                    <button style="position:absolute;right:10px;top:50%;transform:translateY(-50%);border:0;background:none;cursor:pointer;color:var(--muted)" aria-label="Search"><x-icon name="search" size="18" /></button>
                </form>
            </div>
            @if ($categories->isNotEmpty())
            <div class="widget">
                <h4>Categories</h4>
                <ul class="plain cat-list">
                    @foreach ($categories as $c)
                        <li><a href="{{ route('blog.index', ['category' => $c->slug]) }}" @if($category?->is($c)) style="color:var(--primary)" @endif>{{ $c->name }}</a> <em>({{ str_pad($c->posts_count, 2, '0', STR_PAD_LEFT) }})</em></li>
                    @endforeach
                </ul>
            </div>
            @endif
            @if ($recent->isNotEmpty())
            <div class="widget">
                <h4>Recent Posts</h4>
                @foreach ($recent as $r)
                    <a href="{{ route('blog.show', $r) }}" class="recent">
                        <img src="{{ media($r->image) }}" alt="" loading="lazy">
                        <div><small>{{ $r->published_at?->format('M j, Y') }} · {{ $r->author?->name ?? 'Admin' }}</small><h6>{{ $r->title }}</h6></div>
                    </a>
                @endforeach
            </div>
            @endif
            @if ($tags->isNotEmpty())
            <div class="widget">
                <h4>Tags</h4>
                <div class="tags">@foreach ($tags as $t)<a href="{{ route('blog.index', ['tag' => $t]) }}" class="{{ request('tag') === $t ? 'on' : '' }}">{{ $t }}</a>@endforeach</div>
            </div>
            @endif
            @if ($gallery->isNotEmpty())
            <div class="widget" data-gallery='@json($gallery->map(fn ($p) => media($p)))'>
                <h4>Gallery</h4>
                <div class="gal-grid">@foreach ($gallery as $i => $g)<img src="{{ media($g) }}" alt="" loading="lazy" data-open="{{ $i }}" style="cursor:zoom-in">@endforeach</div>
            </div>
            @endif
        </aside>
    </div>
</section>
@endsection
