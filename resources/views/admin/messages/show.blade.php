@extends('layouts.admin')

@section('title', 'Message from '.$message->fullName())
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.messages.index') }}">Messages</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $message->fullName() }}</li>
@endsection

@section('content')
    @php($subject = 'Re: '.$message->subjectLabel().' — Terra')

    <div class="row g-4">
        <div class="col-xl-8">
            <article class="admin-card">
                <div class="admin-card-header align-items-start">
                    <span class="avatar avatar-lg">{{ $message->initials() }}</span>
                    <div class="min-w-0">
                        <h1 class="h5 mb-1">{{ $message->fullName() }}</h1>
                        <div class="small text-body-secondary">{{ $message->subjectLabel() }} · {{ $message->created_at->format('l, F j, Y \a\t H:i') }}</div>
                    </div>
                </div>
                <div class="admin-card-body pt-0">
                    <div class="admin-message-body">{{ $message->message }}</div>
                </div>
                <div class="admin-card-footer">
                    <a href="mailto:{{ $message->email }}?subject={{ rawurlencode($subject) }}" class="btn btn-primary"><i class="bi bi-reply me-1"></i> Reply by email</a>
                    @if ($message->phone)
                        <a href="https://wa.me/{{ preg_replace('/\D/', '', $message->phone) }}" target="_blank" rel="noopener" class="btn btn-light"><i class="bi bi-whatsapp me-1"></i> WhatsApp</a>
                    @endif
                    <form method="POST" action="{{ route('admin.messages.toggle-read', $message) }}" class="ms-auto">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-light"><i class="bi bi-envelope me-1"></i> Mark as unread</button>
                    </form>
                    @include('admin.partials.delete-button', ['action' => route('admin.messages.destroy', $message), 'name' => 'this message', 'label' => 'Delete', 'class' => 'btn btn-outline-danger'])
                </div>
            </article>
        </div>

        <div class="col-xl-4">
            <section class="admin-card">
                <div class="admin-card-header"><h2 class="admin-card-title">Contact details</h2></div>
                <dl class="admin-details admin-card-body pt-0 mb-0">
                    <dt>Email</dt>
                    <dd><a href="mailto:{{ $message->email }}">{{ $message->email }}</a></dd>
                    <dt>Phone</dt>
                    <dd>@if ($message->phone)<a href="tel:{{ $message->phone }}">{{ $message->phone }}</a>@else<span class="text-body-secondary">Not given</span>@endif</dd>
                    <dt>Subject</dt>
                    <dd>{{ $message->subjectLabel() }}</dd>
                    <dt>Received</dt>
                    <dd>{{ $message->created_at->diffForHumans() }}</dd>
                    @if ($message->ip_address)
                        <dt>IP address</dt>
                        <dd class="font-monospace small">{{ $message->ip_address }}</dd>
                    @endif
                </dl>
            </section>
        </div>
    </div>
@endsection
