@extends('layouts.site')

@section('title', 'About us')
@section('description', "Learn about Terra, Rwanda's trusted real estate partner: our story, mission, vision and the team behind the platform.")

@section('content')
    @php($about = config('terra.about'))

    @include('partials.page-hero', [
        'eyebrow' => $about['founded'],
        'title' => "Rwanda's trusted real estate partner",
        'lead' => "Terra is Rwanda's one-stop property platform, connecting buyers, sellers, agents, consultants and investors across every district.",
        'image' => config('terra.images.about_hero'),
        'crumb' => 'About us',
    ])

    {{-- ============ STORY ============ --}}
    <section class="section">
        <div class="container">
            <div class="row g-5 align-items-center">
                <div class="col-lg-6" data-reveal>
                    <div class="position-relative">
                        <img src="{{ config('terra.images.about_story') }}" alt="Modern home in Rwanda" class="why-photo" style="min-height: 460px" loading="lazy">
                        <div class="story-badge">
                            <strong>4+ yrs</strong>
                            <span class="small text-body-secondary">Serving Rwanda</span>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-reveal>
                    <p class="eyebrow">Our story</p>
                    <h2 class="section-title">How Terra came to be</h2>
                    <p class="text-body-secondary">
                        Terra was founded on a simple belief: every Rwandan deserves transparent, professional real estate services.
                        We started as a small consultancy in Kigali, frustrated by a fragmented and opaque property market where it
                        was hard to find verified agents, understand land rules or browse reliable listings.
                    </p>
                    <p class="text-body-secondary mb-4">
                        Today Terra brings homes, land, architectural designs, agents, consultants and rental management together on
                        one platform, so you can make property decisions with confidence.
                    </p>

                    <div class="d-grid gap-4">
                        @foreach ($about['pillars'] as $pillar)
                            <div class="pillar">
                                <span class="icon-soft lg flex-shrink-0"><i class="bi {{ $pillar['icon'] }}"></i></span>
                                <div>
                                    <h3>{{ $pillar['title'] }}</h3>
                                    <p>{{ $pillar['text'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ MISSION & VISION ============ --}}
    <section class="section bg-surface">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 640px" data-reveal>
                <p class="eyebrow">Our purpose</p>
                <h2 class="section-title mb-0">Driven by a clear mission</h2>
            </div>
            <div class="row g-4">
                <div class="col-md-6" data-reveal>
                    <div class="mission-card bg-navy text-white">
                        <span class="icon-soft lg mb-4"><i class="bi bi-bullseye"></i></span>
                        <p class="text-uppercase small fw-semibold mb-2" style="letter-spacing: .12em; color: #f08a4b">Our mission</p>
                        <h3 class="h4 text-white">{{ $about['mission']['title'] }}</h3>
                        <p class="mb-0 opacity-75">{{ $about['mission']['text'] }}</p>
                    </div>
                </div>
                <div class="col-md-6" data-reveal>
                    <div class="mission-card bg-white border">
                        <span class="icon-soft lg mb-4"><i class="bi bi-binoculars"></i></span>
                        <p class="text-uppercase small fw-semibold mb-2 text-orange" style="letter-spacing: .12em">Our vision</p>
                        <h3 class="h4">{{ $about['vision']['title'] }}</h3>
                        <p class="mb-0 text-body-secondary">{{ $about['vision']['text'] }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ NUMBERS ============ --}}
    @include('partials.stats-band', ['stats' => $about['stats']])

    {{-- ============ WHY CHOOSE US ============ --}}
    <section class="section">
        <div class="container">
            <div class="row align-items-end g-3 mb-5" data-reveal>
                <div class="col-lg-7">
                    <p class="eyebrow">Why choose us</p>
                    <h2 class="section-title mb-0">What makes Terra different</h2>
                </div>
                <div class="col-lg-5">
                    <p class="text-body-secondary small mb-0">Verified listings, screened professionals and tools that work from any device, all backed by a local team.</p>
                </div>
            </div>
            <div class="row g-3">
                @foreach ($about['differentiators'] as $item)
                    <div class="col-sm-6 col-lg-4" data-reveal>
                        <div class="feature-card p-4">
                            <span class="icon-soft lg"><i class="bi {{ $item['icon'] }}"></i></span>
                            <h3 class="fs-6">{{ $item['title'] }}</h3>
                            <p>{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ============ TEAM ============ --}}
    <section class="section bg-surface">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 640px" data-reveal>
                <p class="eyebrow">Our people</p>
                <h2 class="section-title">The team behind Terra</h2>
                <p class="text-body-secondary small mb-0">A Kigali-based team of property, operations and technology professionals.</p>
            </div>
            <div class="row g-3 justify-content-center">
                @foreach ($about['team'] as $member)
                    @php($initials = collect(explode(' ', $member['name']))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode(''))
                    <div class="col-sm-6 col-md-4 col-xl" data-reveal>
                        <div class="team-card">
                            <div class="avatar">{{ $initials }}</div>
                            <h3>{{ $member['name'] }}</h3>
                            <p class="small text-orange fw-medium mb-1">{{ $member['role'] }}</p>
                            <p class="small text-body-secondary mb-0">{{ $member['department'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    @include('partials.partners')

    @include('partials.cta')
@endsection
