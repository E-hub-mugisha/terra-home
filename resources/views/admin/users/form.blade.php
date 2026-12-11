@extends('layouts.admin')

@php($editing = $user->exists)
@php($self = $editing && $user->is(Auth::user()))

@section('title', $editing ? 'Edit user' : 'New user')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.users.index') }}">Users</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $editing ? $user->name : 'New' }}</li>
@endsection

@section('content')
    @include('admin.partials.page-header', [
        'title' => $editing ? 'Edit user' : 'New user',
        'subtitle' => $editing ? 'Member since '.$user->created_at->format('F j, Y') : 'Accounts created here are verified straight away.',
    ])

    <form method="POST" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" class="admin-form-grid">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="admin-form-main">
            <section class="admin-card">
                <div class="admin-card-header"><h2 class="admin-card-title">Profile</h2></div>
                <div class="admin-card-body pt-0 row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Full name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
                        <x-input-error :messages="$errors->get('name')" />
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email address</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" class="form-control @error('email') is-invalid @enderror" required>
                        <x-input-error :messages="$errors->get('email')" />
                    </div>
                </div>
            </section>

            <section class="admin-card">
                <div class="admin-card-header">
                    <div>
                        <h2 class="admin-card-title">Password</h2>
                        @if ($editing)<p class="small text-body-secondary mb-0">Leave blank to keep the current password.</p>@endif
                    </div>
                </div>
                <div class="admin-card-body pt-0 row g-3">
                    <div class="col-md-6">
                        <label for="password" class="form-label">{{ $editing ? 'New password' : 'Password' }}</label>
                        <div class="input-group">
                            <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" autocomplete="new-password" @unless ($editing) required @endunless>
                            <button class="btn btn-light border" type="button" data-toggle-password="password" aria-label="Show password"><i class="bi bi-eye"></i></button>
                        </div>
                        <x-input-error :messages="$errors->get('password')" />
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label">Confirm password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" autocomplete="new-password" @unless ($editing) required @endunless>
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-side">
            <section class="admin-card">
                <div class="admin-card-header"><h2 class="admin-card-title">Access</h2></div>
                <div class="admin-card-body pt-0">
                    <label class="admin-option {{ $self ? 'is-disabled' : '' }}" for="is_admin">
                        <span class="icon-tile icon-tile-sm icon-tile-navy"><i class="bi bi-shield-lock"></i></span>
                        <span class="flex-grow-1">
                            <span class="d-block fw-medium">Administrator</span>
                            <span class="d-block small text-body-secondary">Can manage all site content and users.</span>
                        </span>
                        <span class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_admin" value="1" id="is_admin" @checked(old('is_admin', $user->is_admin)) @disabled($self)>
                        </span>
                    </label>
                    @if ($self)<p class="small text-body-secondary mt-2 mb-0"><i class="bi bi-info-circle"></i> You can't remove your own admin access.</p>@endif
                </div>
            </section>

            @if ($editing && ! $self)
                <section class="admin-card admin-card-danger">
                    <div class="admin-card-body">
                        <h2 class="admin-card-title mb-1">Delete user</h2>
                        <p class="small text-body-secondary">Their posts are kept without an author.</p>
                        <button type="submit" form="delete-user" class="btn btn-outline-danger btn-sm"><i class="bi bi-trash3 me-1"></i> Delete {{ $user->name }}</button>
                    </div>
                </section>
            @endif
        </aside>

        @include('admin.partials.form-actions', ['submit' => $editing ? 'Save changes' : 'Create user', 'cancel' => route('admin.users.index')])
    </form>

    @if ($editing && ! $self)
        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" id="delete-user" data-confirm="{{ $user->name }}'s account will be permanently deleted.">
            @csrf
            @method('DELETE')
        </form>
    @endif
@endsection
