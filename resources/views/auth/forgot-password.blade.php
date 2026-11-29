<x-guest-layout>
    <h1 class="h4 fw-semibold mb-1">Reset your password</h1>
    <p class="text-body-secondary small mb-4">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
    </p>

    <x-auth-session-status class="mb-3" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <x-primary-button class="w-100">{{ __('Email Password Reset Link') }}</x-primary-button>

        <p class="text-center small mt-4 mb-0"><a href="{{ route('login') }}">{{ __('Back to log in') }}</a></p>
    </form>
</x-guest-layout>
