@extends('layouts.site')

@section('title', 'Videos')
@section('description', 'Property tours, guides and stories from Terra, Rwanda\'s real estate platform.')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Videos',
        'title' => 'Watch Terra in action',
        'lead' => 'Property tours, how-to guides and stories from our team and clients.',
        'image' => config('terra.images.videos_hero'),
        'crumb' => 'Videos',
    ])

    <section class="section">
        <div class="container">
            @if ($videos->isEmpty())
                <div class="empty-state">
                    <span class="icon-soft lg mb-3"><i class="bi bi-play-btn"></i></span>
                    <h2 class="h5">No videos yet</h2>
                    <p class="text-body-secondary small mb-0">New videos are on their way. Follow us on YouTube in the meantime.</p>
                </div>
            @else
                <div class="row g-4">
                    @foreach ($videos as $video)
                        <div class="col-md-6 col-lg-4" data-reveal>
                            @include('partials.video-card', ['video' => $video])
                        </div>
                    @endforeach
                </div>

                @if ($videos->hasPages())
                    <div class="d-flex justify-content-center mt-5">{{ $videos->links() }}</div>
                @endif
            @endif
        </div>
    </section>

    @include('partials.cta')
@endsection
