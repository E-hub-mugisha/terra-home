{{-- Inner-page banner. Params: $eyebrow, $title, $lead (optional), $image, $crumb --}}
<section class="page-hero" style="background-image: url('{{ $image }}')">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $crumb }}</li>
            </ol>
        </nav>
        <p class="eyebrow">{{ $eyebrow }}</p>
        <h1>{{ $title }}</h1>
        @isset($lead)
            <p class="lead">{{ $lead }}</p>
        @endisset
    </div>
</section>
