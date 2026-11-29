{{-- Inner-page banner. Params: $eyebrow, $title, $lead (optional), $image, $crumb --}}
<section class="page-hero" style="background-image: url('{{ $image }}')">
    <div class="container">
        <p class="eyebrow justify-content-center">{{ $eyebrow }}</p>
        <h1 class="mb-3">{{ $title }}</h1>
        @isset($lead)
            <p class="lead mb-0">{{ $lead }}</p>
        @endisset
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ $crumb }}</li>
            </ol>
        </nav>
    </div>
</section>
