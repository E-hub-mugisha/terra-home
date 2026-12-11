@extends('layouts.admin')

@php($editing = $faq->exists)

@section('title', $editing ? 'Edit question' : 'Add question')
@section('breadcrumbs')
    <li class="breadcrumb-item"><a href="{{ route('admin.faqs.index') }}">FAQ</a></li>
    <li class="breadcrumb-item active" aria-current="page">{{ $editing ? 'Edit' : 'New' }}</li>
@endsection

@section('content')
    @include('admin.partials.page-header', ['title' => $editing ? 'Edit question' : 'Add question', 'subtitle' => 'Keep answers short and direct, two or three sentences.'])

    <form method="POST" action="{{ $editing ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}" class="admin-form-grid">
        @csrf
        @if ($editing) @method('PUT') @endif

        <div class="admin-form-main">
            <section class="admin-card">
                <div class="admin-card-body">
                    <div class="mb-3">
                        <label for="question" class="form-label">Question</label>
                        <input type="text" name="question" id="question" value="{{ old('question', $faq->question) }}" maxlength="255" class="form-control form-control-lg @error('question') is-invalid @enderror" placeholder="How do I…?" required autofocus>
                        <x-input-error :messages="$errors->get('question')" />
                    </div>
                    <div>
                        <label for="answer" class="form-label">Answer</label>
                        <textarea name="answer" id="answer" rows="7" maxlength="5000" class="form-control @error('answer') is-invalid @enderror" required data-counter>{{ old('answer', $faq->answer) }}</textarea>
                        <x-input-error :messages="$errors->get('answer')" />
                    </div>
                </div>
            </section>
        </div>

        <aside class="admin-form-side">
            <section class="admin-card">
                <div class="admin-card-header"><h2 class="admin-card-title">Placement</h2></div>
                <div class="admin-card-body pt-0">
                    <label for="category" class="form-label">Category</label>
                    <select name="category" id="category" class="form-select mb-3 @error('category') is-invalid @enderror" required>
                        @foreach ($categories as $key => $category)
                            <option value="{{ $key }}" @selected(old('category', $faq->category) === $key)>{{ $category['title'] }}</option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('category')" />

                    <label for="sort_order" class="form-label">Display order</label>
                    <input type="number" min="0" name="sort_order" id="sort_order" value="{{ old('sort_order', $faq->sort_order ?? 0) }}" class="form-control @error('sort_order') is-invalid @enderror">
                    <div class="form-text">Lower numbers show first within the category.</div>
                    <x-input-error :messages="$errors->get('sort_order')" />
                </div>
            </section>

            <section class="admin-card">
                <div class="admin-card-header"><h2 class="admin-card-title">Visibility</h2></div>
                <div class="admin-card-body pt-0 d-grid gap-2">
                    <label class="admin-option" for="is_active">
                        <span class="flex-grow-1">
                            <span class="d-block fw-medium">FAQ page</span>
                            <span class="d-block small text-body-secondary">Show on /faq.</span>
                        </span>
                        <span class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" name="is_active" value="1" id="is_active" @checked(old('is_active', $faq->is_active))>
                        </span>
                    </label>
                    <label class="admin-option" for="show_on_home">
                        <span class="flex-grow-1">
                            <span class="d-block fw-medium">Home page</span>
                            <span class="d-block small text-body-secondary">Also feature it on the home page.</span>
                        </span>
                        <span class="form-check form-switch m-0">
                            <input class="form-check-input" type="checkbox" role="switch" name="show_on_home" value="1" id="show_on_home" @checked(old('show_on_home', $faq->show_on_home))>
                        </span>
                    </label>
                </div>
            </section>
        </aside>

        @include('admin.partials.form-actions', ['submit' => $editing ? 'Save changes' : 'Add question', 'cancel' => route('admin.faqs.index')])
    </form>
@endsection
