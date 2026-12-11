@php($links = config('terra.links'))
<nav class="navbar navbar-expand-lg navbar-dark app-navbar">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}">
            <x-application-logo />
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#appNav"
                aria-controls="appNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="appNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">{{ __('Dashboard') }}</x-nav-link>
                </li>
                @if (Auth::user()->is_admin)
                    <li class="nav-item">
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.*')"><i class="bi bi-speedometer2 me-1"></i>{{ __('Admin') }}</x-nav-link>
                    </li>
                @endif
                <li class="nav-item"><a class="nav-link" href="{{ $links['marketplace'] }}">Marketplace</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ $links['rent'] }}">Rent</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ $links['brokerage'] }}">Brokerage</a></li>
            </ul>

            <x-dropdown align="right">
                <x-slot name="trigger">
                    <i class="bi bi-person-circle me-1"></i>{{ Auth::user()->name }}
                </x-slot>

                <x-slot name="content">
                    <li class="px-3 py-2 small text-body-secondary">{{ Auth::user()->email }}</li>
                    <li><hr class="dropdown-divider"></li>
                    <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item">{{ __('Log Out') }}</button>
                        </form>
                    </li>
                </x-slot>
            </x-dropdown>
        </div>
    </div>
</nav>
