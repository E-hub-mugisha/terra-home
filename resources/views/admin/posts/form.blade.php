@extends('layouts.admin')

@php
    $editing = $post->exists;
    $status = old('status', $post->published_at ? 'published' : 'draft');
    $noun = strtolower($post->typeLabel());
@endphp

@section('title', $editing ? 'Edit post' : 'New '.$noun)
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.posts.index') }}">Blogs & news</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $editing ? 'Edit' : 'New '.$noun }}</li>
@endsection

@section('content')
    @include('admin.partials.page-header', [
        'title' => $editing ? 'Edit '.$noun.' post' : ($post->type === 'news' ? 'New news article' : 'New blog post'),
        'subtitle' => $editing ? 'Status: '.$post->statusLabel() : 'Save as a draft until it is ready to go live.',
        'actions' => $editing ? [['url' => $post->url(), 'label' => $post->isPublished() ? 'View on site' : 'Preview', 'icon' => 'bi-box-arrow-up-right', 'variant' => 'light', 'target' => '_blank']] : [],
    ])

    <form method="POST" action="{{ $editing ? route('admin.posts.update', $post) : route('admin.posts.store') }}" enctype="multipart/form-data" class="admin-form-grid">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="admin-form-main">
            <section class="admin-card">
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label for="title" class="form-label">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $post->title) }}" class="form-control form-control-lg admin-title-input @error('title') is-invalid @enderror" placeholder="A clear, specific headline" required autofocus data-slug-source>
                        <x-input-error :messages="$errors->get('title')" />
                    </div>
                    <div class="mb-3">
                        <label for="slug" class="form-label">URL</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-body-secondary small">{{ preg_replace('~^https?://~', '', url('/news')) }}/</span>
                            <input type="text" name="slug" id="slug" value="{{ old('slug', $post->slug) }}" class="form-control @error('slug') is-invalid @enderror" placeholder="made-from-the-title" data-slug-target @if ($editing) data-slug-locked @endif>
                        </div>
                        <x-input-error :messages="$errors->get('slug')" />
                    </div>
                    <div class="mb-3">
                        <label for="excerpt" class="form-label">Summary <span class="text-body-secondary fw-normal">(optional, shown in lists and previews)</span></label>
                        <textarea name="excerpt" id="excerpt" rows="2" maxlength="500" class="form-control @error('excerpt') is-invalid @enderror" data-counter>{{ old('excerpt', $post->excerpt) }}</textarea>
                        <x-input-error :messages="$errors->get('excerpt')" />
                    </div>
                    <div>
                        <div class="d-flex align-items-end mb-2">
                            <label for="body" class="form-label mb-0">Content</label>
                            <span class="ms-auto small text-body-secondary" data-word-count="body"></span>
                        </div>
                        <textarea name="body" id="body" rows="18" class="form-control admin-editor @error('body') is-invalid @enderror" required placeholder="Write your article here. Leave a blank line between paragraphs.">{{ old('body', $post->body) }}</textarea>
                        <x-input-error :messages="$errors->get('body')" />
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-side">
            <section class="admin-card">
                <div class="admin-card-header"><h2 class="admin-card-title">Publishing</h2></div>
                <div class="admin-card-body pt-0">
                    <fieldset class="mb-3">
                        <legend class="form-label fs-6">Status</legend>
                        <div class="admin-choice">
                            <input type="radio" class="btn-check" name="status" id="status-draft" value="draft" @checked($status === 'draft')>
                            <label class="btn" for="status-draft"><i class="bi bi-pencil me-1"></i> Draft</label>
                            <input type="radio" class="btn-check" name="status" id="status-published" value="published" @checked($status === 'published')>
                            <label class="btn" for="status-published"><i class="bi bi-globe2 me-1"></i> Published</label>
                        </div>
                        <x-input-error :messages="$errors->get('status')" />
                    </fieldset>

                    <label for="published_at" class="form-label">Publish date <span class="text-body-secondary fw-normal">(optional)</span></label>
                    <input type="datetime-local" name="published_at" id="published_at" value="{{ old('published_at', $post->published_at?->format('Y-m-d\TH:i')) }}" class="form-control @error('published_at') is-invalid @enderror">
                    <div class="form-text">Leave blank to publish now. A future date schedules the post.</div>
                    <x-input-error :messages="$errors->get('published_at')" />

                    <label for="type" class="form-label mt-3">Type</label>
                    <select name="type" id="type" class="form-select @error('type') is-invalid @enderror">
                        @foreach (\App\Models\Post::TYPES as $key => $label)
                            <option value="{{ $key }}" @selected(old('type', $post->type) === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('type')" />
                </div>
            </section>

            <section class="admin-card">
                <div class="admin-card-body">
                    @include('admin.partials.image-field', [
                        'name' => 'cover_image', 'label' => 'Cover image', 'wide' => true,
                        'current' => $post->coverUrl(), 'removeName' => 'remove_cover',
                        'help' => 'JPG, PNG or WebP, up to 4 MB. Landscape works best.',
                    ])
                </div>
            </section>

            @if ($editing)
                <section class="admin-card">
                    <dl class="admin-details admin-card-body mb-0">
                        <dt>Author</dt><dd>{{ $post->author?->name ?? '—' }}</dd>
                        <dt>Created</dt><dd>{{ $post->created_at->format('M j, Y') }}</dd>
                        <dt>Last saved</dt><dd>{{ $post->updated_at->diffForHumans() }}</dd>
                    </dl>
                </section>
            @endif
        </aside>

        @include('admin.partials.form-actions', ['submit' => $editing ? 'Save changes' : 'Save post', 'cancel' => route('admin.posts.index')])
    </form>
@endsection
