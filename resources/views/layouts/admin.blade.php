@php
    $nav = [
        'Main' => [
            ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'icon' => 'bi-grid-1x2', 'label' => 'Overview'],
        ],
        'Content' => [
            ['route' => 'admin.posts.index', 'match' => 'admin.posts.*', 'icon' => 'bi-newspaper', 'label' => 'Blogs & news'],
            ['route' => 'admin.videos.index', 'match' => 'admin.videos.*', 'icon' => 'bi-play-btn', 'label' => 'Videos'],
            ['route' => 'admin.partners.index', 'match' => 'admin.partners.*', 'icon' => 'bi-buildings', 'label' => 'Partners'],
            ['route' => 'admin.faqs.index', 'match' => 'admin.faqs.*', 'icon' => 'bi-question-circle', 'label' => 'FAQ'],
        ],
        'People' => [
            ['route' => 'admin.messages.index', 'match' => 'admin.messages.*', 'icon' => 'bi-inbox', 'label' => 'Messages', 'badge' => $unreadMessages ?? 0],
            ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'icon' => 'bi-people', 'label' => 'Users'],
        ],
    ];
    $me = Auth::user();
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">

    <title>@yield('title', 'Overview') · Admin · {{ config('app.name', 'Terra') }}</title>
    <link rel="icon" href="{{ config('terra.logo') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Lexend:wght@500;600&display=swap" rel="stylesheet">

    @vite(['resources/scss/app.scss', 'resources/js/app.js'])
</head>
<body class="admin-body">
    <a href="#admin-main" class="visually-hidden-focusable admin-skip">Skip to content</a>

    <div class="admin-shell">
        {{-- ============ SIDEBAR ============ --}}
        <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="adminSidebar" aria-label="Admin navigation">
            <div class="admin-brand">
                <a href="{{ route('admin.dashboard') }}" class="d-flex align-items-center gap-2 text-decoration-none">
                    <x-application-logo />
                    <span class="admin-badge">Admin</span>
                </a>
                <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#adminSidebar" aria-label="Close menu"></button>
            </div>

            <nav class="admin-nav">
                @foreach ($nav as $group => $items)
                    <div class="admin-nav-label">{{ $group }}</div>
                    @foreach ($items as $item)
                        @php($active = request()->routeIs($item['match']))
                        <a href="{{ route($item['route']) }}" class="admin-nav-link {{ $active ? 'active' : '' }}" @if ($active) aria-current="page" @endif>
                            <i class="bi {{ $item['icon'] }}"></i>
                            <span>{{ $item['label'] }}</span>
                            @if (! empty($item['badge']))
                                <span class="admin-nav-count" aria-label="{{ $item['badge'] }} unread">{{ $item['badge'] > 99 ? '99+' : $item['badge'] }}</span>
                            @endif
                        </a>
                    @endforeach
                @endforeach
            </nav>

            <div class="admin-sidebar-foot">
                <a href="{{ route('home') }}" class="admin-nav-link" target="_blank" rel="noopener">
                    <i class="bi bi-box-arrow-up-right"></i><span>View website</span>
                </a>
                <div class="admin-user">
                    <span class="avatar avatar-sm avatar-light">{{ $me->initials() }}</span>
                    <div class="min-w-0">
                        <div class="admin-user-name text-truncate">{{ $me->name }}</div>
                        <div class="admin-user-email text-truncate">{{ $me->email }}</div>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="ms-auto">
                        @csrf
                        <button type="submit" class="btn btn-icon btn-sidebar" title="Log out" aria-label="Log out"><i class="bi bi-box-arrow-right"></i></button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ============ MAIN ============ --}}
        <div class="admin-main">
            <header class="admin-topbar">
                <button class="btn btn-icon btn-light d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar" aria-label="Open menu">
                    <i class="bi bi-list fs-5"></i>
                </button>

                <nav aria-label="breadcrumb" class="d-none d-sm-block">
                    <ol class="breadcrumb admin-breadcrumb mb-0">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}"><i class="bi bi-house-door"></i><span class="visually-hidden">Admin</span></a></li>
                        @yield('breadcrumbs')
                    </ol>
                </nav>

                <div class="ms-auto d-flex align-items-center gap-2">
                    <div class="dropdown">
                        <button class="btn btn-primary btn-sm px-3" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-plus-lg me-1"></i> New
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end admin-dropdown">
                            <li><a class="dropdown-item" href="{{ route('admin.posts.create', ['type' => 'blog']) }}"><i class="bi bi-pencil-square"></i> Blog post</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.posts.create', ['type' => 'news']) }}"><i class="bi bi-megaphone"></i> News article</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.videos.create') }}"><i class="bi bi-play-btn"></i> Video</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.partners.create') }}"><i class="bi bi-buildings"></i> Partner</a></li>
                            <li><a class="dropdown-item" href="{{ route('admin.faqs.create') }}"><i class="bi bi-question-circle"></i> FAQ</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('admin.users.create') }}"><i class="bi bi-person-plus"></i> User</a></li>
                        </ul>
                    </div>

                    <a href="{{ route('admin.messages.index', ['status' => 'unread']) }}" class="btn btn-icon btn-light position-relative" title="Unread messages" aria-label="{{ $unreadMessages ?? 0 }} unread messages">
                        <i class="bi bi-bell"></i>
                        @if (($unreadMessages ?? 0) > 0)<span class="admin-dot"></span>@endif
                    </a>

                    <div class="dropdown">
                        <button class="btn p-0 border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Account menu">
                            <span class="avatar avatar-sm">{{ $me->initials() }}</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end admin-dropdown">
                            <li class="px-3 py-2">
                                <div class="fw-semibold small">{{ $me->name }}</div>
                                <div class="small text-body-secondary">{{ $me->email }}</div>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person-gear"></i> Profile settings</a></li>
                            <li><a class="dropdown-item" href="{{ route('home') }}" target="_blank" rel="noopener"><i class="bi bi-globe2"></i> View website</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i> Log out</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </header>

            <main class="admin-content" id="admin-main">
                @yield('content')
            </main>
        </div>
    </div>

    @include('admin.partials.toasts')
    @include('admin.partials.confirm-modal')
</body>
</html>
