{{--
    Home page video section: a large inline player plus an "Up next" playlist.
    Params: $videos (published videos; the first one loads in the player)
--}}
@php
    $main = $videos->first();
    $playlist = $videos->count() > 1 ? $videos : collect();
    $src = fn ($video) => $video->embedUrl() ? $video->embedUrl().'&autoplay=1' : null;
@endphp
<section class="section video-showcase" id="videos" data-video-showcase>
    <div class="container">
        <div class="section-head" data-reveal>
            <div>
                <p class="eyebrow">Watch</p>
                <h2 class="section-title">See Terra in action</h2>
            </div>
            <a href="{{ route('videos') }}" class="link-arrow">All videos</a>
        </div>

        <div class="showcase-grid {{ $playlist->isEmpty() ? 'is-single' : '' }}" data-reveal>
            {{-- Player --}}
            <div class="showcase-stage" data-showcase-stage>
                <div class="showcase-screen">
                    <img class="showcase-poster" src="{{ $main->posterUrl() }}" alt="" data-showcase-poster
                         data-fallback="{{ $main->thumbnailUrl() }}" @unless ($main->posterUrl()) hidden @endunless>
                    <button type="button" class="showcase-play" data-showcase-play
                            data-src="{{ $src($main) }}" data-url="{{ $main->url }}"
                            aria-label="Play video: {{ $main->title }}">
                        <span class="showcase-play-icon"><i class="bi bi-play-fill"></i></span>
                    </button>
                </div>
                <div class="showcase-caption">
                    <span class="showcase-label">
                        Now showing
                        @if ($playlist->isNotEmpty())
                            <span class="showcase-count"><span data-showcase-num>01</span> / {{ str_pad($playlist->count(), 2, '0', STR_PAD_LEFT) }}</span>
                        @endif
                    </span>
                    <h3 class="showcase-title" data-showcase-title>{{ $main->title }}</h3>
                    <p class="showcase-text" data-showcase-text @unless ($main->description) hidden @endunless>{{ $main->description }}</p>
                </div>
            </div>

            {{-- Playlist --}}
            @if ($playlist->isNotEmpty())
                <div class="showcase-list">
                    <p class="showcase-list-title">Playlist</p>
                    <ol class="showcase-items">
                        @foreach ($playlist as $video)
                            <li>
                                <button type="button" class="showcase-item {{ $loop->first ? 'is-active' : '' }}" data-showcase-item
                                        data-src="{{ $src($video) }}" data-url="{{ $video->url }}"
                                        data-poster="{{ $video->posterUrl() }}" data-fallback="{{ $video->thumbnailUrl() }}"
                                        data-title="{{ $video->title }}" data-text="{{ $video->description }}"
                                        data-index="{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}"
                                        @if ($loop->first) aria-current="true" @endif>
                                    <span class="showcase-thumb">
                                        @if ($thumb = $video->thumbnailUrl())
                                            <img src="{{ $thumb }}" alt="" loading="lazy">
                                        @endif
                                        <i class="bi bi-play-fill" aria-hidden="true"></i>
                                        <span class="showcase-now" aria-hidden="true"><span></span><span></span><span></span></span>
                                    </span>
                                    <span class="showcase-item-body">
                                        <span class="showcase-item-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="showcase-item-title">{{ $video->title }}</span>
                                        @unless ($video->embedUrl())
                                            <span class="showcase-item-meta">Opens on {{ parse_url($video->url, PHP_URL_HOST) }} <i class="bi bi-box-arrow-up-right"></i></span>
                                        @endunless
                                    </span>
                                </button>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif
        </div>
    </div>
</section>
