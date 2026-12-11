{{-- Params: $post (Post) --}}
<article class="post-card h-100">
    <a href="{{ $post->url() }}" class="post-card-media" tabindex="-1" aria-hidden="true">
        @if ($post->cover_image)
            <img src="{{ $post->coverUrl() }}" alt="" loading="lazy">
        @else
            <span class="post-card-fallback post-card-fallback-{{ $post->type }}"><i class="bi {{ $post->type === 'news' ? 'bi-megaphone' : 'bi-journal-text' }}"></i></span>
        @endif
        <span class="post-type post-type-{{ $post->type }}">{{ $post->typeLabel() }}</span>
    </a>
    <div class="post-card-body">
        <div class="post-meta">
            <time datetime="{{ $post->published_at?->toDateString() }}">{{ $post->published_at?->format('M j, Y') }}</time>
            <span aria-hidden="true">·</span>
            <span>{{ $post->readingMinutes() }} min read</span>
        </div>
        <h3><a href="{{ $post->url() }}" class="stretched-link">{{ $post->title }}</a></h3>
        <p>{{ $post->summary(140) }}</p>
        <span class="post-card-more">Read more <i class="bi bi-arrow-right"></i></span>
    </div>
</article>
