@extends('layouts.site')

@section('title', $type ? \App\Models\Post::TYPES[$type] : 'News & blog')
@section('description', 'News, market insights and practical guides on buying, renting and managing property in Rwanda from the Terra team.')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'News & blog',
        'title' => 'Stories, news and property insights',
        'lead' => 'Company announcements and practical guides for buyers, tenants, owners and investors in Rwanda.',
        'image' => config('terra.images.news_hero'),
        'crumb' => 'News & blog',
    ])

    <section class="section">
        <div class="container">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-5">
                <nav class="filter-pills" aria-label="Filter articles">
                    @foreach (['' => 'All', 'news' => 'News', 'blog' => 'Blog'] as $key => $label)
                        <a href="{{ route('news.index', array_filter(['type' => $key])) }}" class="{{ (string) $type === $key ? 'active' : '' }}"
                           @if ((string) $type === $key) aria-current="page" @endif>{{ $label }}</a>
                    @endforeach
                </nav>
                <a href="{{ route('videos') }}" class="link-arrow">Watch our videos</a>
            </div>

            @if ($posts->isEmpty())
                <div class="empty-state">
                    <span class="icon-soft lg mb-3"><i class="bi bi-journal-text"></i></span>
                    <h2 class="h5">No articles yet</h2>
                    <p class="text-body-secondary small mb-0">Check back soon for news and guides from the Terra team.</p>
                </div>
            @else
                @php($lead = $posts->onFirstPage() ? $posts->first() : null)

                @if ($lead)
                    <article class="post-lead mb-5" data-reveal>
                        <a href="{{ $lead->url() }}" class="post-lead-media" tabindex="-1" aria-hidden="true">
                            @if ($lead->cover_image)
                                <img src="{{ $lead->coverUrl() }}" alt="">
                            @else
                                <span class="post-card-fallback post-card-fallback-{{ $lead->type }}"><i class="bi {{ $lead->type === 'news' ? 'bi-megaphone' : 'bi-journal-text' }}"></i></span>
                            @endif
                        </a>
                        <div class="post-lead-body">
                            <div class="d-flex align-items-center gap-2 mb-3">
                                <span class="post-type post-type-{{ $lead->type }} position-static">{{ $lead->typeLabel() }}</span>
                                <span class="badge-latest">Latest</span>
                            </div>
                            <h2><a href="{{ $lead->url() }}" class="stretched-link">{{ $lead->title }}</a></h2>
                            <p>{{ $lead->summary(220) }}</p>
                            <div class="post-meta">
                                @if ($lead->author)<span>{{ $lead->author->name }}</span><span aria-hidden="true">·</span>@endif
                                <time datetime="{{ $lead->published_at->toDateString() }}">{{ $lead->published_at->format('M j, Y') }}</time>
                                <span aria-hidden="true">·</span>
                                <span>{{ $lead->readingMinutes() }} min read</span>
                            </div>
                        </div>
                    </article>
                @endif

                <div class="row g-4">
                    @foreach ($posts as $post)
                        @continue($lead && $post->is($lead))
                        <div class="col-md-6 col-lg-4" data-reveal>
                            @include('partials.post-card', ['post' => $post])
                        </div>
                    @endforeach
                </div>

                @if ($posts->hasPages())
                    <div class="d-flex justify-content-center mt-5">{{ $posts->links() }}</div>
                @endif
            @endif
        </div>
    </section>

    @include('partials.cta')
@endsection
