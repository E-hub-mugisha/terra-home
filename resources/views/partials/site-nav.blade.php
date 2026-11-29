@php
    $links = config('terra.links');
    $nav = [
        ['label' => 'Home', 'href' => route('home'), 'active' => request()->routeIs('home')],
        ['label' => 'Manage Rentals', 'href' => $links['rent']],
        ['label' => 'Prop Marketplace', 'href' => $links['marketplace']],
        ['label' => 'Brokerage', 'href' => $links['brokerage']],
        ['label' => 'About us', 'href' => route('about'), 'active' => request()->routeIs('about')],
        ['label' => 'FAQ', 'href' => route('faq'), 'active' => request()->routeIs('faq')],
        ['label' => 'Contact', 'href' => route('contact'), 'active' => request()->routeIs('contact')],
    ];
@endphp
<nav class="navbar navbar-expand-lg fixed-top terra-navbar" aria-label="Main">
    <div class="container">
        <div class="nav-shell w-100">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}" aria-label="Terra home">
                <x-application-logo />
            </a>

            <button class="navbar-toggler border-0 d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#terraNav"
                    aria-controls="terraNav" aria-expanded="false" aria-label="Toggle navigation">
                <i class="bi bi-list"></i>
            </button>

            <div class="collapse navbar-collapse justify-content-between" id="terraNav">
                <ul class="navbar-nav nav-group mx-lg-auto">
                    @foreach ($nav as $item)
                        <li class="nav-item">
                            <a class="nav-link {{ ($item['active'] ?? false) ? 'active' : '' }}" href="{{ $item['href'] }}"
                               @if ($item['active'] ?? false) aria-current="page" @endif>{{ $item['label'] }}</a>
                        </li>
                    @endforeach
                </ul>

                <div class="d-flex flex-column flex-lg-row align-items-lg-center gap-2 pt-3 pt-lg-0 pb-2 pb-lg-0">
                    @auth
                        <a href="{{ route('dashboard') }}" class="nav-link text-white" title="Dashboard"><i class="bi bi-person-circle me-1"></i><span class="d-lg-none">Dashboard</span></a>
                    @else
                        <a href="{{ route('login') }}" class="nav-link" title="Log in"><i class="bi bi-person me-1"></i><span class="d-lg-none">Log in</span></a>
                    @endauth
                    <a href="{{ $links['marketplace'] }}" class="btn btn-primary px-4 py-2">
                        Browse properties <i class="bi bi-arrow-up-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</nav>
