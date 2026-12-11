@extends('layouts.admin')

@section('title', 'Blogs & news')
@section('breadcrumbs')<li class="breadcrumb-item active" aria-current="page">Blogs & news</li>@endsection

@section('content')
    @include('admin.partials.page-header', [
        'title' => 'Blogs & news',
        'subtitle' => 'Articles and announcements. Drafts are never shown publicly.',
        'actions' => [
            ['url' => route('admin.posts.create', ['type' => 'news']), 'label' => 'News', 'icon' => 'bi-megaphone', 'variant' => 'light'],
            ['url' => route('admin.posts.create', ['type' => 'blog']), 'label' => 'Blog post', 'icon' => 'bi-plus-lg'],
        ],
    ])

    @php($tabs = ['' => 'All', 'blog' => 'Blog', 'news' => 'News'])
    <ul class="nav admin-tabs mb-3">
        @foreach ($tabs as $key => $label)
            <li class="nav-item">
                <a class="nav-link {{ (string) request('type') === $key ? 'active' : '' }}" href="{{ route('admin.posts.index', array_filter(['type' => $key, 'status' => request('status'), 'q' => request('q')])) }}">{{ $label }}</a>
            </li>
        @endforeach
    </ul>

    <div class="admin-card">
        @include('admin.partials.toolbar', ['placeholder' => 'Search titles', 'extra' => 'admin.posts._filters', 'total' => $posts->total(), 'noun' => 'post'])

        @if ($posts->isEmpty())
            @include('admin.partials.empty', ['icon' => 'bi-newspaper', 'title' => 'No posts found', 'text' => 'Share company news or write your first blog article.', 'action' => ['url' => route('admin.posts.create'), 'label' => 'Write a post']])
        @else
            <div class="table-responsive">
                <table class="table admin-table mb-0">
                    <thead>
                        <tr><th>Post</th><th>Status</th><th>Author</th><th>Updated</th><th class="text-end">Actions</th></tr>
                    </thead>
                    <tbody>
                        @foreach ($posts as $post)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($post->cover_image)
                                            <img src="{{ $post->coverUrl() }}" alt="" class="admin-thumb admin-thumb-wide">
                                        @else
                                            <span class="admin-thumb admin-thumb-wide admin-thumb-placeholder"><i class="bi {{ $post->type === 'news' ? 'bi-megaphone' : 'bi-file-earmark-text' }}"></i></span>
                                        @endif
                                        <div class="min-w-0">
                                            <span class="admin-type admin-type-{{ $post->type }}">{{ $post->typeLabel() }}</span>
                                            <a href="{{ route('admin.posts.edit', $post) }}" class="admin-row-title d-block text-truncate" style="max-width: 420px">{{ $post->title }}</a>
                                            <div class="small text-body-secondary text-truncate" style="max-width: 420px">/{{ $post->slug }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @include('admin.posts._status', ['post' => $post])
                                    @if ($post->published_at)<div class="small text-body-secondary mt-1">{{ $post->published_at->format('M j, Y') }}</div>@endif
                                </td>
                                <td>
                                    @if ($post->author)
                                        <div class="d-flex align-items-center gap-2 small"><span class="avatar avatar-xs">{{ $post->author->initials() }}</span>{{ $post->author->name }}</div>
                                    @else
                                        <span class="text-body-secondary small">—</span>
                                    @endif
                                </td>
                                <td class="small text-body-secondary text-nowrap">{{ $post->updated_at->diffForHumans() }}</td>
                                <td class="text-end text-nowrap">
                                    <a href="{{ $post->url() }}" target="_blank" rel="noopener" class="btn btn-icon btn-ghost" title="{{ $post->isPublished() ? 'View on site' : 'Preview' }}" aria-label="View {{ $post->title }}"><i class="bi bi-eye"></i></a>
                                    <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-icon btn-ghost" title="Edit" aria-label="Edit {{ $post->title }}"><i class="bi bi-pencil"></i></a>
                                    @include('admin.partials.delete-button', ['action' => route('admin.posts.destroy', $post), 'name' => '"'.$post->title.'"'])
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <div class="mt-3">{{ $posts->links() }}</div>
@endsection
