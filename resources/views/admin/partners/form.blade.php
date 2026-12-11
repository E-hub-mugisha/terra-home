@extends('layouts.admin')

@php($editing = $partner->exists)

@section('title', $editing ? 'Edit partner' : 'Add partner')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.partners.index') }}">Partners</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $editing ? $partner->name : 'New' }}</li>
@endsection

@section('content')
    @include('admin.partials.page-header', ['title' => $editing ? 'Edit partner' : 'Add partner', 'subtitle' => 'Banks, developers and institutions Terra works with.'])

    <form method="POST" action="{{ $editing ? route('admin.partners.update', $partner) : route('admin.partners.store') }}" enctype="multipart/form-data" class="admin-form-grid">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="admin-form-main">
            <section class="admin-card">
                <div class="admin-card-header"><h2 class="admin-card-title">Details</h2></div>
                <div class="admin-card-body pt-0">
                    <div class="mb-3">
                        <label for="name" class="form-label">Partner name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $partner->name) }}" class="form-control @error('name') is-invalid @enderror" required autofocus>
                        <div class="form-text">Used as the logo's alt text, or shown instead when there is no logo.</div>
                        <x-input-error :messages="$errors->get('name')" />
                    </div>
                    <div>
                        <label for="url" class="form-label">Website <span class="text-body-secondary fw-normal">(optional)</span></label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-link-45deg"></i></span>
                            <input type="url" name="url" id="url" value="{{ old('url', $partner->url) }}" class="form-control @error('url') is-invalid @enderror" placeholder="https://">
                        </div>
                        <x-input-error :messages="$errors->get('url')" />
                    </div>
                </div>
            </section>

            <section class="admin-card">
                <div class="admin-card-header"><h2 class="admin-card-title">Logo</h2></div>
                <div class="admin-card-body pt-0">
                    @include('admin.partials.image-field', [
                        'name' => 'logo', 'label' => 'Logo image', 'wide' => true,
                        'current' => $partner->logoUrl(), 'removeName' => 'remove_logo',
                        'help' => 'Transparent PNG or WebP, up to 2 MB. Shown in greyscale until hovered.',
                    ])
                </div>
            </section>
        </div>

        <aside class="admin-form-side">
            <section class="admin-card">
                <div class="admin-card-header"><h2 class="admin-card-title">Visibility</h2></div>
                <div class="admin-card-body pt-0">
                    <label class="admin-option" for="is_active">
                        <span class="flex-grow-1">
                            <span class="d-block fw-medium">Show on website</span>
                            <span class="d-block small text-body-secondary">Include in the partners strip.</span>
                        </span>
                        <span class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active" @checked(old('is_active', $partner->is_active))>
                        </span>
                    </label>
                    <label for="sort_order" class="form-label mt-3">Display order</label>
                    <input type="number" min="0" name="sort_order" id="sort_order" value="{{ old('sort_order', $partner->sort_order ?? 0) }}" class="form-control @error('sort_order') is-invalid @enderror">
                    <div class="form-text">Lower numbers show first.</div>
                    <x-input-error :messages="$errors->get('sort_order')" />
                </div>
            </section>
        </aside>

        @include('admin.partials.form-actions', ['submit' => $editing ? 'Save changes' : 'Add partner', 'cancel' => route('admin.partners.index')])
    </form>
@endsection
