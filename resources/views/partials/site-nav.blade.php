@php
    $links = config('terra.links');
    $contact = config('terra.contact');
    $nav = [
        ['label' => 'Marketplace', 'href' => $links['marketplace']],
        ['label' => 'Rentals', 'href' => $links['rent']],
        ['label' => 'Brokerage', 'href' => $links['brokerage']],
        ['label' => 'About', 'href' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'News', 'href' => route('news.index'), 'active' => request()->routeIs('news.*', 'videos')],
        ['label' => 'FAQ', 'href' => route('faq'), 'active' => request()->routeIs('faq')],
        ['label' => 'Contact', 'href' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
@endphp
<header class="site-header" data-site-header>
    <div class="site-header-inner">
        <a class="site-logo" href="{{ route('home') }}" aria-label="Terra home">
            <x-application-logo />
        </a>

        <nav class="site-menu offcanvas-xl offcanvas-end" id="siteMenu" tabindex="-1" aria-label="Main">
            <div class="site-menu-top d-xl-none">
                <a class="site-logo" href="{{ route('home') }}" aria-label="Terra home"><x-application-logo /></a>
                <button type="button" class="site-menu-close" data-bs-dismiss="offcanvas" data-bs-target="#siteMenu" aria-label="Close menu">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <ul class="site-nav">
                @foreach ($nav as $item)
                    <li>
                        <a href="{{ $item['href'] }}" class="{{ ($item['active'] ?? false) ? 'active' : '' }}"
                           @if ($item['active'] ?? false) aria-current="page" @endif>{{ $item['label'] }}</a>
                    </li>
                @endforeach
            </ul>

            <div class="site-menu-foot d-xl-none">
                <a href="tel:{{ $contact['phone_raw'] }}" class="site-menu-contact"><span>Call us</span>{{ $contact['phone'] }}</a>
                <a href="mailto:{{ $contact['email'] }}" class="site-menu-contact"><span>Email</span>{{ $contact['email'] }}</a>
                <a href="{{ $links['marketplace'] }}" class="btn btn-primary w-100 mt-3">Find a property</a>
            </div>
        </nav>

        <div class="site-header-actions">
            <a href="tel:{{ $contact['phone_raw'] }}" class="header-phone d-none d-xxl-inline-flex">
                <i class="bi bi-telephone"></i> {{ $contact['phone'] }}
            </a>
            @auth
                <a href="{{ Auth::user()->is_admin ? route('admin.dashboard') : route('dashboard') }}" class="header-icon" title="My account" aria-label="My account"><i class="bi bi-person"></i></a>
            @else
                <a href="{{ route('login') }}" class="header-icon" title="Log in" aria-label="Log in"><i class="bi bi-person"></i></a>
            @endauth
            <a href="{{ $links['marketplace'] }}" class="btn btn-primary header-cta d-none d-md-inline-flex">Find a property</a>
            <button class="header-icon menu-toggle d-xl-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#siteMenu" aria-controls="siteMenu" aria-label="Open menu">
                <i class="bi bi-list"></i>
            </button>
        </div>
    </div>
</header>
