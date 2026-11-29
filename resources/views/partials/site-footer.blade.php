@php
    $links = config('terra.links');
    $contact = config('terra.contact');
@endphp
<footer class="site-footer pt-5">
    <div class="container pt-4">
        <div class="row g-5">
            <div class="col-lg-5">
                <a href="{{ route('home') }}" class="footer-logo d-inline-block"><x-application-logo /></a>
                <p class="mt-3" style="max-width: 40ch">
                    Rwanda's real estate ecosystem connecting owners, buyers, sellers, tenants, investors and
                    professionals through trusted services and technology.
                </p>
                <div class="d-flex gap-2">
                    @foreach (config('terra.socials') as $social)
                        <a class="social-btn" href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}"><i class="bi {{ $social['icon'] }}"></i></a>
                    @endforeach
                    <a class="social-btn" href="{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h6 class="mb-3">Services</h6>
                <ul class="list-unstyled d-grid gap-2">
                    <li><a href="{{ $links['rent'] }}">Rental management</a></li>
                    <li><a href="{{ $links['brokerage'] }}">Brokerage</a></li>
                    <li><a href="{{ $links['marketplace'] }}">Marketplace</a></li>
                </ul>
            </div>

            <div class="col-6 col-md-4 col-lg-2">
                <h6 class="mb-3">Company</h6>
                <ul class="list-unstyled d-grid gap-2">
                    <li><a href="{{ route('about') }}">About us</a></li>
                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                    <li><a href="{{ route('contact') }}">Contact us</a></li>
                    <li><a href="{{ $links['brokerage'] }}">Find agents</a></li>
                </ul>
            </div>

            <div class="col-md-4 col-lg-3">
                <h6 class="mb-3">Get in touch</h6>
                <ul class="list-unstyled d-grid gap-2">
                    <li><i class="bi bi-geo-alt me-2"></i>{{ $contact['address'] }}</li>
                    <li><i class="bi bi-telephone me-2"></i><a href="tel:{{ $contact['phone_raw'] }}">{{ $contact['phone'] }}</a></li>
                    <li><i class="bi bi-envelope me-2"></i><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></li>
                    <li><i class="bi bi-clock me-2"></i>{{ $contact['hours'] }}</li>
                </ul>
            </div>
        </div>

        <div class="d-flex flex-column flex-md-row justify-content-between gap-2 border-top border-light border-opacity-10 mt-5 py-4 small">
            <p class="mb-0">&copy; {{ date('Y') }} Terra Real Estate. All rights reserved.</p>
            <div class="d-flex gap-3">
                <a href="{{ $links['privacy'] }}">Privacy Policy</a>
                <span class="opacity-25">|</span>
                <a href="{{ $links['terms'] }}">Terms of Service</a>
            </div>
        </div>
    </div>
</footer>
