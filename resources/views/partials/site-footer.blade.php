@php
    $links = config('terra.links');
    $contact = config('terra.contact');
@endphp
<footer class="site-footer">
    <div class="container">
        <div class="footer-top">
            <div>
                <a href="{{ route('home') }}" class="footer-logo"><x-application-logo /></a>
                <p class="footer-statement">Rwanda's real estate ecosystem, connecting owners, buyers, tenants, investors and professionals through trusted services and technology.</p>
            </div>
            <div class="footer-contact">
                <a href="tel:{{ $contact['phone_raw'] }}" class="footer-big-link">{{ $contact['phone'] }}</a>
                <a href="mailto:{{ $contact['email'] }}" class="footer-big-link">{{ $contact['email'] }}</a>
            </div>
        </div>

        <div class="footer-cols">
            <div>
                <h2 class="footer-heading">Services</h2>
                <ul>
                    <li><a href="{{ $links['marketplace'] }}">Property marketplace</a></li>
                    <li><a href="{{ $links['rent'] }}">Rental management</a></li>
                    <li><a href="{{ $links['brokerage'] }}">Brokerage</a></li>
                    <li><a href="{{ $links['brokerage'] }}">Find an agent</a></li>
                </ul>
            </div>
            <div>
                <h2 class="footer-heading">Company</h2>
                <ul>
                    <li><a href="{{ route('about') }}">About us</a></li>
                    <li><a href="{{ route('news.index') }}">News & blog</a></li>
                    <li><a href="{{ route('videos') }}">Videos</a></li>
                    <li><a href="{{ route('faq') }}">FAQ</a></li>
                    <li><a href="{{ route('contact') }}">Contact us</a></li>
                </ul>
            </div>
            <div>
                <h2 class="footer-heading">Visit</h2>
                <ul>
                    <li>{{ $contact['address'] }}</li>
                    <li>{{ $contact['hours'] }}</li>
                    <li><a href="{{ $contact['map_link'] }}" target="_blank" rel="noopener">Get directions</a></li>
                </ul>
            </div>
            <div>
                <h2 class="footer-heading">Follow</h2>
                <div class="footer-socials">
                    @foreach (config('terra.socials') as $social)
                        <a class="social-btn" href="{{ $social['url'] }}" target="_blank" rel="noopener" aria-label="{{ $social['label'] }}"><i class="bi {{ $social['icon'] }}"></i></a>
                    @endforeach
                    <a class="social-btn" href="{{ $contact['whatsapp'] }}" target="_blank" rel="noopener" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
                </div>
            </div>
        </div>

        <div class="footer-bottom">
            <p class="mb-0">&copy; {{ date('Y') }} Terra Real Estate. All rights reserved.</p>
            <div class="d-flex gap-4">
                <a href="{{ $links['privacy'] }}">Privacy Policy</a>
                <a href="{{ $links['terms'] }}">Terms of Service</a>
                <a href="{{ route('credits') }}">Photo credits</a>
            </div>
        </div>
    </div>
</footer>
