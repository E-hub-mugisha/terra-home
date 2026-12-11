@extends('layouts.admin')

@section('title', 'Overview')
@section('breadcrumbs')<li class="breadcrumb-item active" aria-current="page">Overview</li>@endsection

@section('content')
    @php
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 18 ? 'Good afternoon' : 'Good evening');
    @endphp

    <div class="admin-page-header">
        <div>
            <p class="admin-eyebrow mb-1">{{ now()->format('l, F j') }}</p>
            <h1 class="admin-page-title">{{ $greeting }}, {{ \Illuminate\Support\Str::before(Auth::user()->name, ' ') }}</h1>
            <p class="admin-page-subtitle">Here's what's happening on the Terra website.</p>
        </div>
        <div class="d-flex flex-wrap gap-2 ms-md-auto">
            <a href="{{ route('home') }}" target="_blank" rel="noopener" class="btn btn-light"><i class="bi bi-globe2 me-1"></i> View website</a>
            <a href="{{ route('admin.posts.create') }}" class="btn btn-primary"><i class="bi bi-pencil-square me-1"></i> Write a post</a>
        </div>
    </div>

    {{-- ============ KPI TILES ============ --}}
    <div class="row g-3 mb-4">
        @foreach ($stats as $stat)
            <div class="col-6 col-xl-3">
                <a href="{{ route($stat['route']) }}" class="admin-card admin-stat h-100">
                    <div class="d-flex align-items-start justify-content-between mb-3">
                        <span class="admin-stat-label">{{ $stat['label'] }}</span>
                        <span class="icon-tile icon-tile-{{ $stat['tone'] }}"><i class="bi {{ $stat['icon'] }}"></i></span>
                    </div>
                    <div class="admin-stat-value">{{ number_format($stat['value']) }}</div>
                    <div class="d-flex flex-wrap align-items-center gap-2 mt-2 small">
                        @if ($stat['delta'] > 0)
                            <span class="admin-delta"><i class="bi bi-arrow-up-right"></i> {{ number_format($stat['delta']) }} this month</span>
                        @else
                            <span class="text-body-secondary">None new this month</span>
                        @endif
                        <span class="text-body-secondary">· {{ $stat['note'] }}</span>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    <div class="row g-4 mb-4">
        {{-- ============ ACTIVITY CHART ============ --}}
        <div class="col-xl-8">
            <section class="admin-card h-100" aria-labelledby="activity-title">
                <div class="admin-card-header">
                    <div>
                        <h2 class="admin-card-title" id="activity-title">Activity, last 6 months</h2>
                        <p class="small text-body-secondary mb-0">Monthly totals. Hover a column for its value.</p>
                    </div>
                    <ul class="nav admin-segmented ms-md-auto" role="tablist">
                        @foreach ($activity as $key => $series)
                            <li class="nav-item" role="presentation">
                                <button class="nav-link {{ $loop->first ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#chart-{{ $key }}" type="button" role="tab" aria-controls="chart-{{ $key }}" aria-selected="{{ $loop->first ? 'true' : 'false' }}">
                                    {{ $series['label'] }}
                                </button>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="admin-card-body tab-content">
                    @foreach ($activity as $key => $series)
                        <div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="chart-{{ $key }}" role="tabpanel" tabindex="0">
                            <div class="d-flex align-items-baseline gap-2 mb-2">
                                <span class="fs-4 fw-semibold">{{ number_format(array_sum($series['data'])) }}</span>
                                <span class="small text-body-secondary">{{ strtolower($series['label']) }} in 6 months</span>
                            </div>
                            @include('admin.partials.bar-chart', ['data' => $series['data'], 'label' => $series['label'], 'id' => 'bars-'.$key])
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        {{-- ============ NEEDS ATTENTION + CONTENT HEALTH ============ --}}
        <div class="col-xl-4 d-flex flex-column gap-4">
            <section class="admin-card" aria-labelledby="attention-title">
                <div class="admin-card-header"><h2 class="admin-card-title" id="attention-title">Needs attention</h2></div>
                <div class="admin-card-body pt-0">
                    @forelse ($attention as $todo)
                        <a href="{{ $todo['url'] }}" class="admin-todo">
                            <span class="icon-tile icon-tile-sm icon-tile-orange"><i class="bi {{ $todo['icon'] }}"></i></span>
                            <span><strong>{{ $todo['count'] }}</strong> {{ $todo['label'] }}</span>
                            <i class="bi bi-chevron-right ms-auto text-body-secondary"></i>
                        </a>
                    @empty
                        <div class="d-flex align-items-center gap-2 text-body-secondary small py-2">
                            <i class="bi bi-check2-circle text-success fs-5"></i> All caught up. Nothing waiting on you.
                        </div>
                    @endforelse
                </div>
            </section>

            <section class="admin-card flex-grow-1" aria-labelledby="content-title">
                <div class="admin-card-header"><h2 class="admin-card-title" id="content-title">Live on the site</h2></div>
                <div class="admin-card-body pt-0">
                    @foreach ($content as $name => [$live, $all, $route])
                        @php($pct = $all ? round($live / $all * 100) : 0)
                        <a href="{{ route($route) }}" class="admin-meter">
                            <div class="d-flex justify-content-between small mb-1">
                                <span class="fw-medium text-body">{{ $name }}</span>
                                <span class="text-body-secondary">{{ $live }} of {{ $all }} visible</span>
                            </div>
                            <div class="progress" role="progressbar" aria-label="{{ $name }} visible" aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100">
                                <div class="progress-bar" style="width: {{ $pct }}%"></div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        </div>
    </div>

    <div class="row g-4">
        {{-- ============ RECENT POSTS ============ --}}
        <div class="col-xl-6">
            <section class="admin-card h-100" aria-labelledby="posts-title">
                <div class="admin-card-header">
                    <h2 class="admin-card-title" id="posts-title">Latest blogs & news</h2>
                    <a href="{{ route('admin.posts.index') }}" class="admin-link ms-auto">View all <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="admin-list">
                    @forelse ($recentPosts as $post)
                        <a href="{{ route('admin.posts.edit', $post) }}" class="admin-list-item">
                            @if ($post->cover_image)
                                <img src="{{ $post->coverUrl() }}" alt="" class="admin-thumb">
                            @else
                                <span class="admin-thumb admin-thumb-placeholder"><i class="bi {{ $post->type === 'news' ? 'bi-megaphone' : 'bi-file-earmark-text' }}"></i></span>
                            @endif
                            <div class="min-w-0">
                                <div class="fw-medium text-truncate">{{ $post->title }}</div>
                                <div class="small text-body-secondary">{{ $post->typeLabel() }} · {{ $post->updated_at->diffForHumans() }}</div>
                            </div>
                            <span class="ms-auto">@include('admin.posts._status', ['post' => $post])</span>
                        </a>
                    @empty
                        @include('admin.partials.empty', ['icon' => 'bi-newspaper', 'title' => 'No posts yet', 'text' => 'Share company news or write your first blog article.', 'action' => ['url' => route('admin.posts.create'), 'label' => 'Write a post']])
                    @endforelse
                </div>
            </section>
        </div>

        {{-- ============ RECENT MESSAGES ============ --}}
        <div class="col-xl-6">
            <section class="admin-card h-100" aria-labelledby="messages-title">
                <div class="admin-card-header">
                    <h2 class="admin-card-title" id="messages-title">Recent messages</h2>
                    <a href="{{ route('admin.messages.index') }}" class="admin-link ms-auto">Open inbox <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="admin-list">
                    @forelse ($recentMessages as $message)
                        <a href="{{ route('admin.messages.show', $message) }}" class="admin-list-item {{ $message->isRead() ? '' : 'is-unread' }}">
                            <span class="avatar">{{ $message->initials() }}</span>
                            <div class="min-w-0">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="fw-medium text-truncate">{{ $message->fullName() }}</span>
                                    @unless ($message->isRead())<span class="admin-unread-dot" aria-label="Unread"></span>@endunless
                                </div>
                                <div class="small text-body-secondary text-truncate">{{ $message->subjectLabel() }} · {{ \Illuminate\Support\Str::limit($message->message, 70) }}</div>
                            </div>
                            <span class="small text-body-secondary ms-auto text-nowrap">{{ $message->created_at->diffForHumans(short: true) }}</span>
                        </a>
                    @empty
                        @include('admin.partials.empty', ['icon' => 'bi-inbox', 'title' => 'Inbox is empty', 'text' => 'Messages from the contact form will appear here.'])
                    @endforelse
                </div>
            </section>
        </div>

        {{-- ============ NEW USERS ============ --}}
        <div class="col-12">
            <section class="admin-card" aria-labelledby="users-title">
                <div class="admin-card-header">
                    <h2 class="admin-card-title" id="users-title">Newest users</h2>
                    <a href="{{ route('admin.users.index') }}" class="admin-link ms-auto">Manage users <i class="bi bi-arrow-right"></i></a>
                </div>
                <div class="table-responsive">
                    <table class="table admin-table mb-0">
                        <thead><tr><th>User</th><th>Role</th><th class="text-end">Joined</th></tr></thead>
                        <tbody>
                            @foreach ($recentUsers as $user)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-3">
                                            <span class="avatar">{{ $user->initials() }}</span>
                                            <div class="min-w-0">
                                                <div class="fw-medium">{{ $user->name }}</div>
                                                <div class="small text-body-secondary">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>@include('admin.partials.status', $user->is_admin ? ['tone' => 'primary', 'label' => 'Admin'] : ['tone' => 'muted', 'label' => 'Member'])</td>
                                    <td class="text-end text-body-secondary small">{{ $user->created_at->format('M j, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
@endsection
