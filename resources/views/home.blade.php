@extends('layouts.site')

@section('content')
    @php
        $links = config('terra.links');
        [$marketplace, $rental, $brokerage] = config('terra.services');
        $homeFaqs = array_values(array_filter(config('terra.faqs'), fn ($f) => $f['home'] ?? false));
    @endphp

    {{-- ============ HERO ============ --}}
    <section class="hero" style="background-image: url('{{ config('terra.images.hero') }}')">
        <div class="container">
            <h1 class="mb-0">Welcome to Terra where real estate meets technology in Rwanda</h1>

            <form class="glass-search" action="{{ $links['marketplace'] }}" method="get" role="search">
                <label for="q" class="visually-hidden">Search neighborhoods or properties</label>
                <input id="q" name="q" type="search" class="form-control" placeholder="Search neighborhoods or properties in Rwanda">
                <button type="submit" class="btn btn-primary">Search</button>
            </form>

            <div class="d-flex flex-wrap justify-content-center gap-2 mt-4">
                <span class="chip"><i class="bi bi-shield-check"></i> Verified Agents</span>
                <span class="chip"><i class="bi bi-shield-lock"></i> Secure Transactions</span>
            </div>
        </div>
    </section>

    {{-- ============ SERVICES ============ --}}
    <section class="section pb-5" id="services">
        <div class="container">
            <div class="row align-items-end g-3 mb-4" data-reveal>
                <div class="col-lg-7">
                    <p class="eyebrow">Our services</p>
                    <h2 class="section-title mb-0">One platform. Every real estate solution.</h2>
                </div>
                <div class="col-lg-5">
                    <p class="text-body-secondary small mb-0">Whether you own, invest, buy, sell or rent, pick the service that fits and switch between them anytime.</p>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-7" data-reveal>
                    <article class="svc-card" style="background-image: url('{{ $marketplace['image'] }}')">
                        <span class="svc-num">{{ $marketplace['number'] }}</span>
                        <h3>{{ $marketplace['title'] }}</h3>
                        <p>{{ $marketplace['text'] }}</p>
                        <a href="{{ $links[$marketplace['link']] }}" class="svc-link">{{ $marketplace['cta'] }} <span class="arrow"><i class="bi bi-arrow-up-right"></i></span></a>
                    </article>
                </div>

                <div class="col-lg-5" data-reveal>
                    <article class="svc-card svc-orange">
                        <i class="bi bi-key svc-watermark" aria-hidden="true"></i>
                        <span class="svc-num">{{ $rental['number'] }}</span>
                        <h3 class="mt-5">{{ $rental['title'] }}</h3>
                        <ul>
                            @foreach ($rental['bullets'] as $bullet)
                                <li><i class="bi bi-check-circle-fill"></i> {{ $bullet }}</li>
                            @endforeach
                        </ul>
                        <a href="{{ $links[$rental['link']] }}" class="svc-link">{{ $rental['cta'] }} <span class="arrow"><i class="bi bi-arrow-right"></i></span></a>
                    </article>
                </div>

                <div class="col-12" data-reveal>
                    <article class="svc-card svc-wide" style="background-image: url('{{ $brokerage['image'] }}')">
                        <span class="svc-num">{{ $brokerage['number'] }}</span>
                        <h3>{{ $brokerage['title'] }}</h3>
                        <p>{{ $brokerage['text'] }}</p>
                        <a href="{{ $links[$brokerage['link']] }}" class="svc-link">{{ $brokerage['cta'] }} <span class="arrow"><i class="bi bi-arrow-right"></i></span></a>
                    </article>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ FEATURED (live from marketplace API) ============ --}}
    @include('partials.featured-properties', ['featured' => $featured ?? []])

    {{-- ============ WHY TERRA ============ --}}
    <section class="section bg-surface" id="why-terra">
        <div class="container">
            <div class="row g-5 align-items-stretch">
                <div class="col-lg-5" data-reveal>
                    <img src="{{ config('terra.images.why') }}" alt="Modern property interior" class="why-photo" loading="lazy">
                </div>
                <div class="col-lg-7 align-self-center" data-reveal>
                    <p class="eyebrow">Why Terra</p>
                    <h2 class="section-title">Property decisions are easier when everything is connected.</h2>
                    <p class="text-body-secondary small mb-4" style="max-width: 56ch">Terra is more than a listing website. We bring discovery, professional advice and day-to-day management into one place.</p>

                    <div class="row g-3">
                        @foreach (config('terra.why') as $item)
                            <div class="col-sm-6">
                                <div class="feature-card">
                                    <span class="icon-soft"><i class="bi {{ $item['icon'] }}"></i></span>
                                    <h3>{{ $item['title'] }}</h3>
                                    <p>{{ $item['text'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <a href="{{ route('about') }}" class="btn btn-primary px-4 py-2 mt-4">About Terra <i class="bi bi-arrow-right ms-1"></i></a>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ STATS ============ --}}
    @include('partials.stats-band', ['stats' => config('terra.stats')])

    {{-- ============ PARTNERS ============ --}}
    @include('partials.partners', ['class' => 'pb-0'])

    {{-- ============ HOW IT WORKS ============ --}}
    <section class="section" id="how">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 640px" data-reveal>
                <p class="eyebrow">How it works</p>
                <h2 class="section-title">From first search to managing your investment.</h2>
                <p class="text-body-secondary small mb-0">Four steps, and Terra supports you through each one.</p>
            </div>
            <ol class="row g-4 list-unstyled mb-0" data-reveal>
                @foreach (config('terra.steps') as $i => $step)
                    <li class="col-sm-6 col-lg-3 step">
                        <div class="step-circle {{ $loop->first ? 'filled' : '' }}">{{ $i + 1 }}</div>
                        <h3>{{ $step['title'] }}</h3>
                        <p>{{ $step['text'] }}</p>
                    </li>
                @endforeach
            </ol>
        </div>
    </section>

    {{-- ============ FAQ PREVIEW ============ --}}
    <section class="section pt-0" id="faq">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-4" data-reveal>
                    <p class="eyebrow">FAQ</p>
                    <h2 class="section-title">Questions we hear often</h2>
                    <p class="text-body-secondary small">Can't find your answer? Our team replies on WhatsApp during working hours.</p>
                    <div class="d-flex flex-wrap gap-2">
                        <a class="btn btn-primary px-4 py-2" href="{{ config('terra.contact.whatsapp') }}" target="_blank" rel="noopener"><i class="bi bi-whatsapp me-1"></i> Ask on WhatsApp</a>
                        <a class="btn btn-link text-navy fw-semibold text-decoration-none" href="{{ route('faq') }}">All questions <i class="bi bi-arrow-right"></i></a>
                    </div>
                </div>
                <div class="col-lg-8" data-reveal>
                    @include('partials.faq-accordion', ['faqs' => $homeFaqs, 'id' => 'homeFaq'])
                </div>
            </div>
        </div>
    </section>

    @include('partials.cta')
@endsection
