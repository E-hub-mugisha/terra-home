<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Terra') }}</title>
    <link rel="icon" href="{{ config('terra.logo') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,500;9..144,600&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body>
    <div class="auth-wrap d-flex flex-column align-items-center justify-content-center px-3 py-5">
        <a href="{{ route('home') }}" class="d-inline-flex align-items-center justify-content-center bg-dark rounded-3 px-3 py-2 mb-4">
            <x-application-logo style="height: 36px" />
        </a>

        <div class="card auth-card border-0 shadow-sm">
            <div class="card-body p-4 p-md-5">
                {{ $slot }}
            </div>
        </div>

        <a href="{{ route('home') }}" class="small text-body-secondary mt-4 text-decoration-none">
            <i class="bi bi-arrow-left me-1"></i> Back to Terra Home
        </a>
    </div>
</body>
</html>
