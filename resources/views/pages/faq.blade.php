@extends('layouts.site')

@section('title', 'FAQ')
@section('description', 'Answers to common questions about buying, renting, listing and managing property with Terra in Rwanda.')

@section('content')
    @php
        $categories = config('terra.faq_categories');
        $grouped = collect(config('terra.faqs'))->groupBy('category');
        $contact = config('terra.contact');
    @endphp

    @include('partials.page-hero', [
        'eyebrow' => 'FAQ',
        'title' => 'Questions we hear often',
        'lead' => 'Everything you need to know about listing, buying, renting and managing property with Terra.',
        'image' => config('terra.images.faq_hero'),
        'crumb' => 'FAQ',
    ])

    <section class="section">
        <div class="container">
            <div class="row g-5">
                <aside class="col-lg-4">
                    <div class="faq-nav">
                        <p class="eyebrow">Categories</p>
                        <div class="list-group mb-4">
                            @foreach ($categories as $key => $category)
                                @if ($grouped->has($key))
                                    <a href="#faq-{{ $key }}" class="list-group-item list-group-item-action d-flex align-items-center gap-2">
                                        <i class="bi {{ $category['icon'] }}"></i> {{ $category['title'] }}
                                        <span class="badge rounded-pill bg-light text-body-secondary ms-auto">{{ $grouped[$key]->count() }}</span>
                                    </a>
                                @endif
                            @endforeach
                        </div>

                        <div class="cta-box p-4">
                            <h3 class="h5 text-white position-relative">Still have questions?</h3>
                            <p class="small position-relative">Our team replies on WhatsApp during working hours.</p>
                            <div class="d-flex flex-wrap gap-2 position-relative">
                                <a href="{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" class="btn btn-primary btn-sm px-3"><i class="bi bi-whatsapp me-1"></i> WhatsApp</a>
                                <a href="{{ route('contact') }}" class="btn btn-outline-white btn-sm px-3">Contact us</a>
                            </div>
                        </div>
                    </div>
                </aside>

                <div class="col-lg-8">
                    @foreach ($categories as $key => $category)
                        @continue(! $grouped->has($key))
                        <div id="faq-{{ $key }}" class="{{ $loop->last ? '' : 'mb-5' }}" data-reveal>
                            <h2 class="h4 d-flex align-items-center gap-2 mb-3">
                                <span class="icon-soft"><i class="bi {{ $category['icon'] }}"></i></span> {{ $category['title'] }}
                            </h2>
                            @include('partials.faq-accordion', [
                                'faqs' => $grouped[$key]->values()->all(),
                                'id' => 'faq-acc-'.$key,
                                'openFirst' => $loop->first,
                            ])
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    @include('partials.cta')
@endsection
