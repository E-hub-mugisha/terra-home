@extends('layouts.admin')

@section('title', 'Users')
@section('breadcrumbs')<li class="breadcrumb-item active" aria-current="page">Users</li>@endsection

@section('content')
    @include('admin.partials.page-header', [
        'title' => 'Users',
        'subtitle' => 'Everyone who can sign in. Admins can open this dashboard.',
        'actions' => [['url' => route('admin.users.create'), 'label' => 'New user', 'icon' => 'bi-person-plus']],
    ])

    <div class="admin-card">
        @include('admin.partials.toolbar', ['placeholder' => 'Search name or email', 'extra' => 'admin.users._filters', 'total' => $users->total(), 'noun' => 'user'])

        @if ($users->isEmpty())
            @include('admin.partials.empty', ['icon' => 'bi-people', 'title' => 'No users found', 'text' => 'Try a different search or filter.'])
        @else
            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr><th>User</th><th>Role</th><th>Email status</th><th>Joined</th><th class="text-end">Actions</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="avatar {{ $user->is_admin ? 'avatar-primary' : '' }}">{{ $user->initials() }}</span>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="admin-row-title">{{ $user->name }}</a>
                                            @if ($user->is(Auth::user()))<span class="badge rounded-pill text-bg-light ms-1">You</span>@endif
                                            <div class="small text-body-secondary">{{ $user->email }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>@include('admin.partials.status', $user->is_admin ? ['tone' => 'primary', 'label' => 'Admin'] : ['tone' => 'muted', 'label' => 'Member'])</td>
                                <td>@include('admin.partials.status', $user->email_verified_at ? ['tone' => 'success', 'label' => 'Verified'] : ['tone' => 'warning', 'label' => 'Unverified'])</td>
                                <td class="text-body-secondary small text-nowrap">{{ $user->created_at->format('M j, Y') }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-icon btn-ghost" title="Edit" aria-label="Edit {{ $user->name }}"><i class="bi bi-pencil"></i></a>
                                    @unless ($user->is(Auth::user()))
                                        @include('admin.partials.delete-button', ['action' => route('admin.users.destroy', $user), 'name' => $user->name])
                                    @endunless
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-3">{{ $users->links() }}</div>
@endsection
