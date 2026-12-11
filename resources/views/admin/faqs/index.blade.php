@extends('layouts.admin')

@section('title', 'FAQ')
@section('breadcrumbs')<li class="breadcrumb-item active" aria-current="page">FAQ</li>@endsection

@section('content')
    @include('admin.partials.page-header', [
        'title' => 'FAQ',
        'subtitle' => 'Questions on the FAQ page. Ones marked "Home" are also featured on the home page.',
        'actions' => [['url' => route('admin.faqs.create'), 'label' => 'Add question', 'icon' => 'bi-plus-lg']],
    ])

    <div class="admin-card">
        @include('admin.partials.toolbar', ['placeholder' => 'Search questions and answers', 'extra' => 'admin.faqs._filters', 'total' => $faqs->total(), 'noun' => 'question'])

        @if ($faqs->isEmpty())
            @include('admin.partials.empty', ['icon' => 'bi-question-circle', 'title' => 'No questions found', 'text' => 'Add the questions customers ask most often.', 'action' => ['url' => route('admin.faqs.create'), 'label' => 'Add question']])
        @else
            <div class="admin-list">
                @foreach ($faqs->groupBy('category') as $category => $items)
                    <div class="admin-list-group">
                        <i class="bi {{ $categories[$category]['icon'] ?? 'bi-tag' }}"></i> {{ $categories[$category]['title'] ?? $category }}
                        <span class="ms-1 text-body-secondary fw-normal">{{ $items->count() }}</span>
                    </div>
                    @foreach ($items as $faq)
                        <div class="admin-list-item align-items-start">
                            <span class="admin-order" title="Display order">{{ $faq->sort_order }}</span>
                            <div class="min-w-0 flex-grow-1">
                                <a href="{{ route('admin.faqs.edit', $faq) }}" class="admin-row-title">{{ $faq->question }}</a>
                                <div class="small text-body-secondary admin-clamp-2">{{ $faq->answer }}</div>
                            </div>
                            <div class="d-flex flex-wrap gap-1 justify-content-end" style="min-width: 150px">
                                @if ($faq->is_active)
                                    @include('admin.partials.status', ['tone' => 'success', 'label' => 'Live'])
                                    @if ($faq->show_on_home)@include('admin.partials.status', ['tone' => 'primary', 'label' => 'Home'])@endif
                                @else
                                    @include('admin.partials.status', ['tone' => 'muted', 'label' => 'Hidden'])
                                @endif
                            </div>
                            <div class="d-flex text-nowrap">
                                <a href="{{ route('admin.faqs.edit', $faq) }}" class="btn btn-icon btn-ghost" title="Edit" aria-label="Edit question"><i class="bi bi-pencil"></i></a>
                                @include('admin.partials.delete-button', ['action' => route('admin.faqs.destroy', $faq), 'name' => 'this question'])
                            </div>
                        </div>
                    @endforeach
                @endforeach
            </div>
        @endif
    </div>

    <div class="mt-3">{{ $faqs->links() }}</div>
@endsection
