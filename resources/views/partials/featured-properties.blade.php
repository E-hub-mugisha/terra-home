{{-- Live listings from the marketplace API. Hidden entirely when there is nothing to show. --}}
@if (! empty($featured))
    <section class="section pt-4" id="featured">
        <div class="container">
            <div class="row align-items-end g-3 mb-4" data-reveal>
                <div class="col-md-8">
                    <p class="eyebrow">Featured properties</p>
                    <h2 class="section-title mb-0">Fresh from the Terra marketplace</h2>
                </div>
                <div class="col-md-4 text-md-end">
                    <a href="{{ config('terra.links.marketplace') }}" class="btn btn-outline-secondary px-4 py-2">
                        View all properties <i class="bi bi-arrow-up-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($featured as $property)
                    <div class="col-sm-6 col-lg-4" data-reveal>
                        <a href="{{ $property['url'] }}" class="property-card">
                            <div class="property-media" @if ($property['image']) style="background-image: url('{{ $property['image'] }}')" @endif>
                                @unless ($property['image'])
                                    <i class="bi bi-house-door" aria-hidden="true"></i>
                                @endunless
                                <span class="property-tag {{ $property['purpose'] === 'rent' ? 'is-rent' : '' }}">
                                    For {{ $property['purpose'] === 'rent' ? 'rent' : 'sale' }}
                                </span>
                                @if ($property['is_verified'])
                                    <span class="property-verified" title="Verified by Terra"><i class="bi bi-patch-check-fill"></i></span>
                                @endif
                            </div>
                            <div class="p-3 p-lg-4">
                                @if ($property['price'] !== null)
                                    <p class="property-price mb-1">
                                        {{ $property['currency'] }} {{ number_format($property['price']) }}
                                        @if ($property['purpose'] === 'rent')<span class="small fw-normal text-body-secondary">/ month</span>@endif
                                    </p>
                                @endif
                                <h3 class="property-title">{{ $property['title'] }}</h3>
                                @if ($property['location'])
                                    <p class="small text-body-secondary mb-3"><i class="bi bi-geo-alt text-orange me-1"></i>{{ $property['location'] }}</p>
                                @endif
                                <ul class="property-meta">
                                    @if ($property['type'])<li><i class="bi bi-building"></i> {{ ucfirst($property['type']) }}</li>@endif
                                    @if ($property['bedrooms'])<li><i class="bi bi-door-closed"></i> {{ $property['bedrooms'] }} bd</li>@endif
                                    @if ($property['bathrooms'])<li><i class="bi bi-droplet"></i> {{ $property['bathrooms'] }} ba</li>@endif
                                    @if ($property['area_sqm'])<li><i class="bi bi-arrows-angle-expand"></i> {{ number_format($property['area_sqm']) }} m²</li>@endif
                                </ul>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
