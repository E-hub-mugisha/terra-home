@extends('layouts.admin')

@section('title', 'Partners')
@section('breadcrumbs')<li class="breadcrumb-item active" aria-current="page">Partners</li>@endsection

@section('content')
    @include('admin.partials.page-header', [
        'title' => 'Partners',
        'subtitle' => 'Logos in the "Our partners" strip on the home and about pages.',
        'actions' => [['url' => route('admin.partners.create'), 'label' => 'Add partner', 'icon' => 'bi-plus-lg']],
    ])

    <div class="admin-card mb-3">
        @include('admin.partials.toolbar', ['placeholder' => 'Search partners', 'total' => $partners->total(), 'noun' => 'partner'])
    </div>

    @if ($partners->isEmpty())
        <div class="admin-card">
            @include('admin.partials.empty', ['icon' => 'bi-buildings', 'title' => 'No partners yet', 'text' => 'The partners section stays hidden on the site until you add one.', 'action' => ['url' => route('admin.partners.create'), 'label' => 'Add partner']])
        </div>
    @else
        <div class="row g-3">
            @foreach ($partners as $partner)
                <div class="col-sm-6 col-lg-4 col-xxl-3">
                    <article class="admin-card admin-partner-card h-100 {{ $partner->is_active ? '' : 'is-hidden' }}">
                        <a href="{{ route('admin.partners.edit', $partner) }}" class="admin-partner-logo" aria-label="Edit {{ $partner->name }}">
                            @if ($partner->logo)
                                <img src="{{ $partner->logoUrl() }}" alt="" loading="lazy">
                            @else
                                <span class="fw-semibold text-body-secondary">{{ $partner->name }}</span>
                            @endif
                        </a>
                        <div class="p-3 pt-2 d-flex align-items-center gap-2">
                            <div class="min-w-0 flex-grow-1">
                                <a href="{{ route('admin.partners.edit', $partner) }}" class="admin-row-title d-block text-truncate">{{ $partner->name }}</a>
                                <div class="small text-body-secondary text-truncate">
                                    {{ $partner->url ? preg_replace('~^https?://(www\.)?~', '', rtrim($partner->url, '/')) : 'No link' }}
                                </div>
                            </div>
                            @include('admin.partials.status', $partner->is_active ? ['tone' => 'success', 'label' => 'Visible'] : ['tone' => 'muted', 'label' => 'Hidden'])
                        </div>
                        <div class="admin-card-footer py-2 px-3 small">
                            <span class="text-body-secondary">Order {{ $partner->sort_order }}</span>
                            <div class="ms-auto d-flex">
                                <a href="{{ route('admin.partners.edit', $partner) }}" class="btn btn-icon btn-ghost" title="Edit" aria-label="Edit {{ $partner->name }}"><i class="bi bi-pencil"></i></a>
                                @include('admin.partials.delete-button', ['action' => route('admin.partners.destroy', $partner), 'name' => $partner->name])
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-3">{{ $partners->links() }}</div>
@endsection
