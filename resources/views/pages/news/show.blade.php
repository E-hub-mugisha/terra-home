@extends('layouts.site')

@section('title', $post->title)
@section('description', $post->summary(160))

@push('head')
    <link rel="canonical" href="{{ $post->url() }}">
    <meta property="og:type" content="article">
    <meta property="og:title" content="{{ $post->title }}">
    <meta property="og:description" content="{{ $post->summary(160) }}">
    <meta property="og:url" content="{{ $post->url() }}">
    @if ($post->cover_image)
        <meta property="og:image" content="{{ url($post->coverUrl()) }}">
        <meta name="twitter:card" content="summary_large_image">
    @endif
    @unless ($post->isPublished())<meta name="robots" content="noindex">@endunless
@endpush

@section('content')
    @php
        $shareUrl = urlencode($post->url());
        $shareText = urlencode($post->title);
    @endphp

    <article>
        <header class="article-hero">
            <div class="container">
                @unless ($post->isPublished())
                    <div class="preview-banner mb-4">
                        <i class="bi bi-eye"></i>
                        Preview: this {{ strtolower($post->statusLabel()) }} post is only visible to admins.
                        <a href="{{ route('admin.posts.edit', $post) }}">Edit post</a>
                    </div>
                @endunless

                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('news.index') }}">News & blog</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $post->typeLabel() }}</li>
                    </ol>
                </nav>
                <span class="post-type post-type-{{ $post->type }} position-static">{{ $post->typeLabel() }}</span>
                <h1>{{ $post->title }}</h1>
                <div class="article-meta">
                    @if ($post->author)
                        <span class="d-inline-flex align-items-center gap-2">
                            <span class="author-avatar">{{ $post->author->initials() }}</span>{{ $post->author->name }}
                        </span>
                        <span aria-hidden="true">·</span>
                    @endif
                    @if ($post->published_at)
                        <time datetime="{{ $post->published_at->toDateString() }}">{{ $post->published_at->format('F j, Y') }}</time>
                        <span aria-hidden="true">·</span>
                    @endif
                    <span>{{ $post->readingMinutes() }} min read</span>
                </div>
            </div>
        </header>

        <div class="container">
            @if ($post->cover_image)
                <figure class="article-cover">
                    <img src="{{ $post->coverUrl() }}" alt="">
                </figure>
            @endif

            <div class="article-layout {{ $post->cover_image ? '' : 'pt-5' }}">
                <aside class="article-share" aria-label="Share this article">
                    <span class="article-share-label">Share</span>
                    <a href="https://wa.me/?text={{ $shareText }}%20{{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on WhatsApp"><i class="bi bi-whatsapp"></i></a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on LinkedIn"><i class="bi bi-linkedin"></i></a>
                    <a href="https://x.com/intent/post?url={{ $shareUrl }}&text={{ $shareText }}" target="_blank" rel="noopener" aria-label="Share on X"><i class="bi bi-twitter-x"></i></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ $shareUrl }}" target="_blank" rel="noopener" aria-label="Share on Facebook"><i class="bi bi-facebook"></i></a>
                    <button type="button" data-copy-link="{{ $post->url() }}" aria-label="Copy link"><i class="bi bi-link-45deg"></i></button>
                </aside>

                <div class="article-body">
                    @if ($post->excerpt)
                        <p class="article-lead">{{ $post->excerpt }}</p>
                    @endif
                    @foreach ($post->paragraphs() as $paragraph)
                        <p>{!! nl2br(e($paragraph)) !!}</p>
                    @endforeach

                    <div class="article-footer">
                        <a href="{{ route('news.index') }}" class="btn btn-outline-dark"><i class="bi bi-arrow-left me-1"></i> All articles</a>
                        <a href="{{ config('terra.contact.whatsapp') }}" target="_blank" rel="noopener" class="btn btn-primary"><i class="bi bi-whatsapp me-2"></i>Talk to our team</a>
                    </div>
                </div>
            </div>
        </div>
    </article>

    @if ($related->isNotEmpty())
        <section class="section mt-5 border-top">
            <div class="container">
                <div class="d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
                    <div>
                        <p class="eyebrow">Keep reading</p>
                        <h2 class="section-title mb-0">More from Terra</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="link-arrow">View all</a>
                </div>
                <div class="row g-4">
                    @foreach ($related as $item)
                        <div class="col-md-6 col-lg-4">
                            @include('partials.post-card', ['post' => $item])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @include('partials.cta')
@endsection
