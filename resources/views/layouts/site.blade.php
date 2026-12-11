<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('title')@yield('title') | Terra @else Terra | Your Complete Real Estate Partner in Rwanda @endif</title>
    <meta name="description" content="@yield('description', "Terra is Rwanda's real estate ecosystem: a property marketplace, smart rental management and professional brokerage on one platform.")">
    <link rel="icon" href="{{ config('terra.logo') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @stack('head')

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="site">
    <a class="visually-hidden-focusable position-absolute top-0 start-0 m-2 btn btn-primary z-3" href="#main">Skip to content</a>

    @include('partials.site-nav')

    <main id="main">
        @yield('content')
    </main>

    @include('partials.site-footer')
    @include('partials.video-modal')

    <a class="chat-fab btn rounded-pill d-flex align-items-center gap-2 px-3 py-2"
       href="{{ config('terra.contact.whatsapp') }}" target="_blank" rel="noopener" aria-label="Chat with us on WhatsApp">
        <i class="bi bi-whatsapp fs-5"></i><span class="d-none d-sm-inline fw-semibold">Chat with us</span>
    </a>
</body>
</html>
