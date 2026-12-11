@extends('layouts.site')

@section('content')
    @php
        $links = config('terra.links');
        $services = config('terra.services');
        $searchTabs = [
            ['key' => 'buy', 'label' => 'Buy', 'action' => $links['marketplace'], 'placeholder' => 'Search by district, neighbourhood or property type'],
            ['key' => 'rent', 'label' => 'Rent', 'action' => $links['marketplace'], 'placeholder' => 'Search homes and apartments for rent'],
            ['key' => 'manage', 'label' => 'Manage', 'action' => $links['rent'], 'placeholder' => 'Search your buildings, units or tenants'],
            ['key' => 'agents', 'label' => 'Agents', 'action' => $links['brokerage'], 'placeholder' => 'Find a verified agent by name or area'],
        ];
    @endphp

    {{-- ============ HERO ============
         Full-screen. The photo shows first; when a hero video is set in the admin
         it plays muted behind the content on larger screens (resources/js/site-media.js). --}}
    <section class="hero {{ $heroVideo ? 'hero-has-video' : '' }}" style="background-image: url('{{ config('terra.images.hero') }}')">
        @if ($heroVideo)
            <div class="hero-video" data-hero-video="{{ $heroVideo->backgroundEmbedUrl() }}" aria-hidden="true"></div>
        @endif

        <div class="container hero-content">
            <p class="hero-kicker">Rwanda's real estate platform</p>
            <h1>Real estate in Rwanda, <span>made simple.</span></h1>
            <p class="hero-sub">Buy, rent, sell and manage property with verified agents and smart tools, all in one place.</p>

            <div class="hero-search" data-search-tabs>
                <div class="hero-search-tabs" role="tablist" aria-label="What are you looking for?">
                    @foreach ($searchTabs as $tab)
                        <button type="button" role="tab" class="{{ $loop->first ? 'active' : '' }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                                data-action="{{ $tab['action'] }}" data-placeholder="{{ $tab['placeholder'] }}">{{ $tab['label'] }}</button>
                    @endforeach
                </div>
                <form class="hero-search-form" action="{{ $searchTabs[0]['action'] }}" method="get" role="search">
                    <i class="bi bi-search" aria-hidden="true"></i>
                    <label for="q" class="visually-hidden">Search</label>
                    <input id="q" name="q" type="search" placeholder="{{ $searchTabs[0]['placeholder'] }}">
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
        </div>

        <div class="container hero-foot">
            @if ($heroVideo)
                <button type="button" class="hero-play" data-video-src="{{ $heroVideo->embedUrl() }}" data-video-title="{{ $heroVideo->title }}">
                    <span class="hero-play-icon" aria-hidden="true"><i class="bi bi-play-fill"></i></span>
                    <span class="text-start">
                        <span class="hero-play-label">Watch the film</span>
                        <span class="hero-play-title">{{ $heroVideo->title }}</span>
                    </span>
                </button>
            @else
                <span></span>
            @endif

            <ul class="hero-trust">
                <li><i class="bi bi-patch-check"></i> Verified agents</li>
                <li><i class="bi bi-shield-lock"></i> Secure transactions</li>
                <li><i class="bi bi-geo-alt"></i> All 30 districts</li>
            </ul>

            @if ($heroVideo)
                <button type="button" class="hero-video-toggle" data-hero-video-toggle hidden aria-pressed="false">
                    <i class="bi bi-pause-fill" aria-hidden="true"></i><span class="visually-hidden">Pause background video</span>
                </button>
            @endif
        </div>
    </section>

    {{-- ============ VIDEOS ============ --}}
    @if ($videos->isNotEmpty())
        @include('partials.video-showcase', ['videos' => $videos])
    @endif

    {{-- ============ EXPLORE BY DISTRICT ============ --}}
    <section class="section" id="districts">
        <div class="container">
            <div class="section-head" data-reveal>
                <div>
                    <p class="eyebrow">Explore</p>
                    <h2 class="section-title">Find property across Rwanda</h2>
                </div>
                <a href="{{ $links['marketplace'] }}" class="link-arrow">Browse all properties</a>
            </div>

            <div class="district-grid">
                @foreach (config('terra.districts') as $district)
                    <a href="{{ $links['marketplace'] }}?q={{ urlencode($district['name']) }}" class="district-tile" data-reveal>
                        <img src="{{ \App\Support\Media::url($district['image']) }}" alt="{{ $district['alt'] ?? '' }}" loading="lazy">
                        <span class="district-info">
                            <span class="district-region">{{ $district['region'] }}</span>
                            <span class="district-name">{{ $district['name'] }}</span>
                        </span>
                        <span class="district-arrow" aria-hidden="true"><i class="bi bi-arrow-up-right"></i></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ FEATURED (live from marketplace API) ============ --}}
    @include('partials.featured-properties', ['featured' => $featured ?? []])

    {{-- ============ SERVICES ============ --}}
    <section class="section bg-surface" id="services">
        <div class="container">
            <div class="section-head" data-reveal>
                <div>
                    <p class="eyebrow">Our services</p>
                    <h2 class="section-title">One platform. Every way to move.</h2>
                </div>
                <p class="section-lead">Whether you own, invest, buy, sell or rent, pick the service that fits and switch between them anytime.</p>
            </div>

            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-md-4" data-reveal>
                        <a href="{{ $links[$service['link']] }}" class="service-tile">
                            <span class="service-tile-media">
                                <img src="{{ $service['image'] }}" alt="" loading="lazy">
                            </span>
                            <span class="service-tile-num">{{ $service['number'] }}</span>
                            <span class="service-tile-title">{{ $service['title'] }}</span>
                            <span class="service-tile-text">{{ $service['text'] }}</span>
                            <span class="link-arrow">{{ $service['cta'] }}</span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ STATS ============ --}}
    @include('partials.stats-band', ['stats' => config('terra.stats')])

    {{-- ============ WHY TERRA ============ --}}
    <section class="section" id="why-terra">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-reveal>
                    <div class="why-media">
                        <img src="{{ config('terra.images.why') }}" alt="Modern property interior" loading="lazy">
                    </div>
                </div>
                <div class="col-lg-6" data-reveal>
                    <p class="eyebrow">Why Terra</p>
                    <h2 class="section-title">Property decisions are easier when everything is connected.</h2>
                    <p class="section-lead mb-4">Terra is more than a listing website. We bring discovery, professional advice and day-to-day management into one place.</p>

                    <ul class="why-list">
                        @foreach (config('terra.why') as $item)
                            <li>
                                <i class="bi {{ $item['icon'] }}" aria-hidden="true"></i>
                                <div>
                                    <h3>{{ $item['title'] }}</h3>
                                    <p>{{ $item['text'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('about') }}" class="btn btn-outline-dark mt-4">About Terra</a>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ HOW IT WORKS ============ --}}
    <section class="section bg-surface" id="how">
        <div class="container">
            <div class="section-head" data-reveal>
                <div>
                    <p class="eyebrow">How it works</p>
                    <h2 class="section-title">From first search to managing your investment</h2>
                </div>
                <p class="section-lead">Four steps, and Terra supports you through each one.</p>
            </div>
            <ol class="steps" data-reveal>
                @foreach (config('terra.steps') as $i => $step)
                    <li class="step">
                        <span class="step-num">{{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ============ PARTNERS ============ --}}
    @include('partials.partners')

    {{-- ============ LATEST NEWS ============ --}}
    @if ($latestPosts->isNotEmpty())
        <section class="section pt-0" id="news">
            <div class="container">
                <div class="section-head" data-reveal>
                    <div>
                        <p class="eyebrow">Insights & news</p>
                        <h2 class="section-title">Latest from Terra</h2>
                    </div>
                    <a href="{{ route('news.index') }}" class="link-arrow">View all articles</a>
                </div>
                <div class="row g-4">
                    @foreach ($latestPosts as $post)
                        <div class="col-md-6 col-lg-4" data-reveal>
                            @include('partials.post-card', ['post' => $post])
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- ============ FAQ PREVIEW ============ --}}
    @if ($homeFaqs->isNotEmpty())
        <section class="section pt-0" id="faq">
            <div class="container">
                <div class="row g-5">
                    <div class="col-lg-4" data-reveal>
                        <p class="eyebrow">FAQ</p>
                        <h2 class="section-title">Questions we hear often</h2>
                        <p class="section-lead mb-4">Can't find your answer? Our team replies on WhatsApp during working hours.</p>
                        <div class="d-flex flex-wrap gap-2">
                            <a class="btn btn-primary" href="{{ config('terra.contact.whatsapp') }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-2"></i>Ask on WhatsApp</a>
                            <a class="btn btn-outline-dark" href="{{ route('faq') }}">All questions</a>
                        </div>
                    </div>
                    <div class="col-lg-8" data-reveal>
                        @include('partials.faq-accordion', ['faqs' => $homeFaqs, 'id' => 'homeFaq'])
                    </div>
                </div>
            </div>
        </section>
    @endif

    @include('partials.cta')
@endsection
