@extends('layouts.admin')

@section('title', 'Videos')
@section('breadcrumbs')<li class="breadcrumb-item active" aria-current="page">Videos</li>@endsection

@section('content')
    @include('admin.partials.page-header', [
        'title' => 'Videos',
        'subtitle' => 'Shown on the home page and the public Videos page. The featured one plays in the home hero.',
        'actions' => [['url' => route('admin.videos.create'), 'label' => 'Add video', 'icon' => 'bi-plus-lg']],
    ])

    <div class="admin-card mb-3">
        @include('admin.partials.toolbar', ['placeholder' => 'Search titles', 'total' => $videos->total(), 'noun' => 'video'])
    </div>

    @if ($videos->isEmpty())
        <div class="admin-card">
            @include('admin.partials.empty', ['icon' => 'bi-play-btn', 'title' => 'No videos yet', 'text' => 'Paste a YouTube link and the thumbnail is added for you.', 'action' => ['url' => route('admin.videos.create'), 'label' => 'Add video']])
        </div>
    @else
        <div class="row g-3">
            @foreach ($videos as $video)
                <div class="col-sm-6 col-xl-4">
                    <article class="admin-card admin-media-card h-100">
                        <a href="{{ route('admin.videos.edit', $video) }}" class="admin-media-thumb" aria-label="Edit {{ $video->title }}">
                            @if ($thumb = $video->thumbnailUrl())
                                <img src="{{ $thumb }}" alt="" loading="lazy">
                            @else
                                <span class="admin-media-fallback"><i class="bi bi-film"></i></span>
                            @endif
                            <span class="admin-media-play"><i class="bi bi-play-fill"></i></span>
                            <span class="admin-media-status">
                                @include('admin.partials.status', $video->is_published ? ['tone' => 'success', 'label' => 'Published'] : ['tone' => 'muted', 'label' => 'Hidden'])
                                @if ($video->is_featured)@include('admin.partials.status', ['tone' => 'primary', 'label' => 'Home hero'])@endif
                            </span>
                        </a>
                        <div class="p-3 d-flex gap-2 align-items-start">
                            <div class="min-w-0 flex-grow-1">
                                <a href="{{ route('admin.videos.edit', $video) }}" class="admin-row-title d-block text-truncate">{{ $video->title }}</a>
                                <div class="small text-body-secondary">Order {{ $video->sort_order }} · {{ $video->youtubeId() ? 'YouTube' : ($video->vimeoId() ? 'Vimeo' : parse_url($video->url, PHP_URL_HOST)) }}</div>
                            </div>
                            <div class="d-flex text-nowrap">
                                <a href="{{ $video->url }}" target="_blank" rel="noopener" class="btn btn-icon btn-ghost" title="Open video" aria-label="Open {{ $video->title }}"><i class="bi bi-box-arrow-up-right"></i></a>
                                <a href="{{ route('admin.videos.edit', $video) }}" class="btn btn-icon btn-ghost" title="Edit" aria-label="Edit {{ $video->title }}"><i class="bi bi-pencil"></i></a>
                                @include('admin.partials.delete-button', ['action' => route('admin.videos.destroy', $video), 'name' => '"'.$video->title.'"'])
                            </div>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    @endif

    <div class="mt-3">{{ $videos->links() }}</div>
@endsection
