@extends('layouts.admin')

@section('title', 'Messages')
@section('breadcrumbs')<li class="breadcrumb-item active" aria-current="page">Messages</li>@endsection

@section('content')
    @include('admin.partials.page-header', [
        'title' => 'Messages',
        'subtitle' => 'Enquiries sent through the website contact form.',
    ])

    <div class="admin-card">
        @include('admin.partials.toolbar', ['placeholder' => 'Search name, email or message', 'extra' => 'admin.messages._filters', 'total' => $messages->total(), 'noun' => 'message'])

        @if ($messages->isEmpty())
            @include('admin.partials.empty', ['icon' => 'bi-inbox', 'title' => 'No messages', 'text' => request()->hasAny(['q', 'status', 'subject']) ? 'Nothing matches these filters.' : 'Messages from the contact form will appear here.'])
        @else
            <div class="admin-list">
                @foreach ($messages as $message)
                    <div class="admin-list-item {{ $message->isRead() ? '' : 'is-unread' }}">
                        <span class="avatar">{{ $message->initials() }}</span>
                        <a href="{{ route('admin.messages.show', $message) }}" class="min-w-0 flex-grow-1 text-decoration-none text-body">
                            <div class="d-flex align-items-center gap-2">
                                <span class="admin-row-title text-truncate">{{ $message->fullName() }}</span>
                                @unless ($message->isRead())<span class="admin-unread-dot" aria-label="Unread"></span>@endunless
                                <span class="badge rounded-pill text-bg-light fw-normal d-none d-md-inline">{{ $message->subjectLabel() }}</span>
                            </div>
                            <div class="small text-body-secondary text-truncate">{{ \Illuminate\Support\Str::limit($message->message, 140) }}</div>
                        </a>
                        <span class="small text-body-secondary text-nowrap d-none d-sm-inline" title="{{ $message->created_at->format('M j, Y H:i') }}">{{ $message->created_at->diffForHumans(short: true) }}</span>
                        <div class="d-flex text-nowrap">
                            <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-icon btn-ghost" title="{{ $message->isRead() ? 'Mark as unread' : 'Mark as read' }}" aria-label="{{ $message->isRead() ? 'Mark as unread' : 'Mark as read' }}">
                                    <i class="bi {{ $message->isRead() ? 'bi-envelope' : 'bi-envelope-open' }}"></i>
                                </button>
                            </form>
                            @include('admin.partials.delete-button', ['action' => route('admin.messages.destroy', $message), 'name' => 'the message from '.$message->fullName()])
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="mt-3">{{ $messages->links() }}</div>
@endsection
