{{-- Params: $video (Video). Opens the shared lightbox when the host can be embedded, else links out. --}}
@php
    $embed = $video->embedUrl();
    $tag = $embed ? 'button' : 'a';
@endphp
<article class="video-card h-100">
    <{{ $tag }} class="video-card-media"
        @if ($embed)
            type="button" data-video-src="{{ $embed }}" data-video-title="{{ $video->title }}" aria-label="Play video: {{ $video->title }}"
        @else
            href="{{ $video->url }}" target="_blank" rel="noopener" aria-label="Watch {{ $video->title }} (opens in a new tab)"
        @endif
    >
        @if ($thumb = $video->thumbnailUrl())
            <img src="{{ $thumb }}" alt="" loading="lazy">
        @else
            <span class="video-card-fallback"><i class="bi bi-film"></i></span>
        @endif
        <span class="video-play" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
    </{{ $tag }}>
    <div class="video-card-body">
        <h3>{{ $video->title }}</h3>
        @if ($video->description)
            <p>{{ \Illuminate\Support\Str::limit($video->description, 120) }}</p>
        @endif
    </div>
</article>
