@extends('layouts.site')

@section('title', 'Contact us')
@section('description', 'Get in touch with Terra by phone, WhatsApp, email or the contact form. We reply within 24 hours.')

@section('content')
    @php($contact = config('terra.contact'))

    @include('partials.page-hero', [
        'eyebrow' => 'Get in touch',
        'title' => "Let's start the conversation",
        'lead' => 'Questions about buying, selling, renting or managing property? Our team is here to help.',
        'image' => config('terra.images.contact_hero'),
        'crumb' => 'Contact us',
    ])

    {{-- ============ CHANNELS ============ --}}
    <section class="section pb-0">
        <div class="container">
            <div class="row g-3">
                <div class="col-md-4" data-reveal>
                    <a href="tel:{{ $contact['phone_raw'] }}" class="contact-card">
                        <span class="icon-soft lg flex-shrink-0"><i class="bi bi-telephone"></i></span>
                        <div>
                            <h3>Call us</h3>
                            <p class="mb-0 fw-medium">{{ $contact['phone'] }}</p>
                            <p class="small text-body-secondary mb-0">{{ $contact['hours'] }}</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-4" data-reveal>
                    <a href="{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" class="contact-card">
                        <span class="icon-soft lg flex-shrink-0"><i class="bi bi-whatsapp"></i></span>
                        <div>
                            <h3>WhatsApp</h3>
                            <p class="mb-0 fw-medium">Chat with our team</p>
                            <p class="small text-body-secondary mb-0">Typically replies in minutes</p>
                        </div>
                    </a>
                </div>
                <div class="col-md-4" data-reveal>
                    <a href="mailto:{{ $contact['email'] }}" class="contact-card">
                        <span class="icon-soft lg flex-shrink-0"><i class="bi bi-envelope"></i></span>
                        <div>
                            <h3>Email</h3>
                            <p class="mb-0 fw-medium text-break">{{ $contact['email'] }}</p>
                            <p class="small text-body-secondary mb-0">Response within 24 hours</p>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    {{-- ============ FORM + INFO ============ --}}
    <section class="section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-7" data-reveal>
                    <div class="form-card" id="message">
                        <p class="eyebrow">Send us a message</p>
                        <h2 class="h3 mb-1">We're here to help you</h2>
                        <p class="text-body-secondary small mb-4">Fill in the form and our team will get back to you within 24 hours.</p>

                        @if (session('contact_sent'))
                            <div class="alert alert-success d-flex gap-2 align-items-start" role="status">
                                <i class="bi bi-check-circle-fill mt-1"></i>
                                <div><strong>Message sent!</strong> Thank you for reaching out. We'll get back to you within 24 hours.</div>
                            </div>
                        @endif

                        <form method="POST" action="{{ route('contact.store') }}#message" novalidate>
                            @csrf
                            {{-- Honeypot: real visitors leave this empty --}}
                            <div class="d-none" aria-hidden="true">
                                <label for="website">Website</label>
                                <input type="text" id="website" name="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="row g-3">
                                <div class="col-sm-6">
                                    <label for="first_name" class="form-label small fw-medium">First name</label>
                                    <input type="text" id="first_name" name="first_name" value="{{ old('first_name') }}" required autocomplete="given-name"
                                           class="form-control @error('first_name') is-invalid @enderror">
                                    @error('first_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="last_name" class="form-label small fw-medium">Last name</label>
                                    <input type="text" id="last_name" name="last_name" value="{{ old('last_name') }}" required autocomplete="family-name"
                                           class="form-control @error('last_name') is-invalid @enderror">
                                    @error('last_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="email" class="form-label small fw-medium">Email address</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                                           class="form-control @error('email') is-invalid @enderror">
                                    @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-sm-6">
                                    <label for="phone" class="form-label small fw-medium">Phone number <span class="text-body-secondary fw-normal">(optional)</span></label>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="+250"
                                           class="form-control @error('phone') is-invalid @enderror">
                                    @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label for="subject" class="form-label small fw-medium">Subject</label>
                                    <select id="subject" name="subject" required class="form-select @error('subject') is-invalid @enderror">
                                        <option value="" disabled @selected(! old('subject'))>Choose a subject</option>
                                        @foreach (config('terra.contact_subjects') as $value => $label)
                                            <option value="{{ $value }}" @selected(old('subject') === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                    @error('subject')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <label for="message_body" class="form-label small fw-medium">Message</label>
                                    <textarea id="message_body" name="message" rows="5" required
                                              class="form-control @error('message') is-invalid @enderror">{{ old('message') }}</textarea>
                                    @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary px-4 py-2">Send message <i class="bi bi-send ms-1"></i></button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="col-lg-5 d-grid gap-4 align-content-start" data-reveal>
                    <div class="form-card p-4">
                        <h2 class="h5 d-flex align-items-center gap-2 mb-3"><span class="icon-soft"><i class="bi bi-clock"></i></span> Office hours</h2>
                        <ul class="list-unstyled hours-list mb-0">
                            @foreach ($contact['office_hours'] as $day => $hours)
                                <li><span class="text-body-secondary">{{ $day }}</span><span class="fw-medium {{ $hours === 'Closed' ? 'text-orange' : '' }}">{{ $hours }}</span></li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="form-card p-2">
                        <iframe class="map-frame" src="{{ $contact['map_embed'] }}" title="Terra location on Google Maps" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
                        <div class="d-flex justify-content-between align-items-center px-3 py-3">
                            <span class="small"><i class="bi bi-geo-alt text-orange me-1"></i> {{ $contact['address'] }}</span>
                            <a href="{{ $contact['map_link'] }}" target="_blank" rel="noopener" class="small fw-semibold text-decoration-none">Open in Maps <i class="bi bi-box-arrow-up-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
