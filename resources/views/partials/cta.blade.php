{{-- Full-bleed closing call to action, shared by every public page. --}}
<section class="cta-band" style="background-image: url('{{ config('terra.images.cta') }}')">
    <div class="container">
        <div class="cta-band-inner" data-reveal>
            <p class="eyebrow">Start with Terra</p>
            <h2>Whatever your property needs, we're ready when you are.</h2>
            <p class="cta-band-text">Discover opportunities, make informed decisions and manage your investments with confidence.</p>
            <div class="d-flex flex-wrap gap-2">
                <a class="btn btn-primary" href="{{ config('terra.links.marketplace') }}">Find a property</a>
                <a class="btn btn-outline-light" href="{{ route('contact') }}">Talk to our team</a>
            </div>
        </div>
    </div>
</section>
