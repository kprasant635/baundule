<div class="mini-posts">
    @foreach ($posts as $post)
        <a href="{{ route('blog.show', $post) }}" class="mini-post">
            <img src="{{ media($post->image) }}" alt="" loading="lazy">
            <div>
                <div class="post-meta"><span>{{ $post->published_at?->format('F j, Y') }}</span><span class="dot">{{ $post->author?->name ?? 'Admin' }}</span></div>
                <h4>{{ $post->title }}</h4>
            </div>
        </a>
    @endforeach
</div>
