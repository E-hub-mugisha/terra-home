@extends('layouts.site')

@section('title', 'Photo credits')
@section('description', 'Credits for the photographs of Rwanda used on the Terra website.')

@section('content')
    @include('partials.page-hero', [
        'eyebrow' => 'Credits',
        'title' => 'Photo credits',
        'lead' => 'The district photos on our home page are shared by their photographers under Creative Commons licences. Thank you to each of them.',
        'image' => asset('images/districts/gasabo.jpg'),
        'crumb' => 'Photo credits',
    ])

    <section class="section">
        <div class="container" style="max-width: 860px">
            <ul class="credits-list">
                @foreach (collect(config('terra.districts'))->filter(fn ($d) => isset($d['credit'])) as $district)
                    @php($license = $district['credit']['license'])
                    <li>
                        <img src="{{ \App\Support\Media::url($district['image']) }}" alt="{{ $district['alt'] ?? '' }}" loading="lazy">
                        <div>
                            <h2>{{ $district['name'] }} · {{ $district['alt'] ?? '' }}</h2>
                            <p>
                                Photo by <a href="{{ $district['credit']['source'] }}" target="_blank" rel="noopener">{{ $district['credit']['author'] }}</a>
                                on Wikimedia Commons, licensed
                                <a href="https://creativecommons.org/licenses/{{ strtolower(str_replace(['CC ', ' '], ['', '/'], $license)) }}/" target="_blank" rel="noopener license">{{ $license }}</a>.
                                Resized for the web.
                            </p>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endsection
