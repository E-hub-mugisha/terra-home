<x-app-layout>
    <x-slot name="header">
        <h1 class="h4 mb-0 fw-semibold">{{ __('Profile') }}</h1>
    </x-slot>

    <div class="row justify-content-center">
        <div class="col-lg-8 d-grid gap-4">
            <div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
                @include('profile.partials.update-profile-information-form')
            </div></div>

            <div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
                @include('profile.partials.update-password-form')
            </div></div>

            <div class="card border-0 shadow-sm"><div class="card-body p-4 p-md-5">
                @include('profile.partials.delete-user-form')
            </div></div>
        </div>
    </div>
</x-app-layout>
