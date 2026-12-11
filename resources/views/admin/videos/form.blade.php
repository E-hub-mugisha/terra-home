@extends('layouts.admin')

@php($editing = $video->exists)

@section('title', $editing ? 'Edit video' : 'Add video')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.videos.index') }}">Videos</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $editing ? 'Edit' : 'New' }}</li>
@endsection

@section('content')
    @include('admin.partials.page-header', ['title' => $editing ? 'Edit video' : 'Add video', 'subtitle' => 'YouTube links get a thumbnail and embedded player automatically.'])

    <form method="POST" action="{{ $editing ? route('admin.videos.update', $video) : route('admin.videos.store') }}" enctype="multipart/form-data" class="admin-form-grid">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="admin-form-main">
            <section class="admin-card">
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $video->title) }}" class="form-control form-control-lg @error('title') is-invalid @enderror" placeholder="e.g. Tour of a 4-bedroom villa in Kibagabaga" required autofocus>
                        <x-input-error :messages="$errors->get('title')" />
                    </div>
                    <div class="mb-3">
                        <label for="url" class="form-label">Video link</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-youtube text-danger"></i></span>
                            <input type="url" name="url" id="url" value="{{ old('url', $video->url) }}" class="form-control @error('url') is-invalid @enderror" placeholder="https://www.youtube.com/watch?v=…" required data-video-url>
                        </div>
                        <x-input-error :messages="$errors->get('url')" />
                    </div>
                    <div class="ratio ratio-16x9 admin-video-preview mb-3" data-video-preview @unless ($video->embedUrl()) hidden @endunless>
                        <iframe src="{{ $video->embedUrl() }}" title="Video preview" allowfullscreen loading="lazy"></iframe>
                    </div>
                    <div>
                        <label for="description" class="form-label">Description <span class="text-body-secondary fw-normal">(optional)</span></label>
                        <textarea name="description" id="description" rows="4" maxlength="2000" class="form-control @error('description') is-invalid @enderror" data-counter>{{ old('description', $video->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" />
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-side">
            <section class="admin-card">
                <div class="admin-card-header"><h2 class="admin-card-title">Visibility</h2></div>
                <div class="admin-card-body pt-0">
                    <label class="admin-option" for="is_published">
                        <span class="flex-grow-1">
                            <span class="d-block fw-medium">Published</span>
                            <span class="d-block small text-body-secondary">Show this video on the website.</span>
                        </span>
                        <span class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_published" value="1" id="is_published" @checked(old('is_published', $video->is_published))>
                        </span>
                    </label>
                    <label class="admin-option mt-2" for="is_featured">
                        <span class="icon-tile icon-tile-sm icon-tile-orange"><i class="bi bi-stars"></i></span>
                        <span class="flex-grow-1">
                            <span class="d-block fw-medium">Feature in home hero</span>
                            <span class="d-block small text-body-secondary">Plays muted behind the home page headline. Replaces the current hero video.</span>
                        </span>
                        <span class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_featured" value="1" id="is_featured" @checked(old('is_featured', $video->is_featured))>
                        </span>
                    </label>
                    <div class="form-text">The hero needs a YouTube or Vimeo link and the video must be published.</div>
                    <label for="sort_order" class="form-label mt-3">Display order</label>
                    <input type="number" min="0" name="sort_order" id="sort_order" value="{{ old('sort_order', $video->sort_order ?? 0) }}" class="form-control @error('sort_order') is-invalid @enderror">
                    <div class="form-text">Lower numbers show first.</div>
                    <x-input-error :messages="$errors->get('sort_order')" />
                </div>
            </section>

            <section class="admin-card">
                <div class="admin-card-body">
                    @include('admin.partials.image-field', [
                        'name' => 'thumbnail', 'label' => 'Custom thumbnail', 'wide' => true,
                        'current' => $video->thumbnail ? $video->thumbnailUrl() : null, 'removeName' => 'remove_thumbnail',
                        'help' => 'Optional. YouTube thumbnails are used otherwise.',
                    ])
                </div>
            </section>
        </aside>

        @include('admin.partials.form-actions', [
            'submit' => $editing ? 'Save changes' : 'Add video', 'cancel' => route('admin.videos.index'),
            'meta' => $editing ? 'Last updated '.$video->updated_at->diffForHumans() : null,
        ])
    </form>
@endsection
