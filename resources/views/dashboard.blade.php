<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0 fw-semibold">{{ __('Dashboard') }}</h1>
    </x-slot>

    @php($links = config('terra.links'))

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h2 class="h5 fw-semibold mb-1">Welcome back, {{ Auth::user()->name }}</h2>
            <p class="text-body-secondary mb-0">{{ __("You're logged in!") }} Pick a Terra service to continue.</p>
        </div>
    </div>

    <div class="row g-4">
        @foreach (config('terra.services') as $service)
            <div class="col-md-4">
                <a href="{{ $links[$service['link']] }}" class="card service-card h-100 border-0 shadow-sm text-decoration-none text-body">
                    <div class="card-body p-4">
                        <span class="service-num">{{ $service['number'] }}</span>
                        <h3 class="h6 fw-semibold mt-1">{{ $service['title'] }}</h3>
                        <span class="link-arrow small text-primary">{{ $service['cta'] }}</span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</x-app-layout>
