{{-- Browser-tab and home-screen icons. The tab icon is config('terra.fav-logo'); the rest are files in public/. --}}
@if ($custom = config('terra.fav-logo'))
    <link rel="icon" href="{{ $custom }}" type="image/png">
@else
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon-32x32.png') }}" type="image/png" sizes="32x32">
@endif
<link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
<link rel="manifest" href="{{ asset('site.webmanifest') }}">
<meta name="theme-color" content="#061231">
