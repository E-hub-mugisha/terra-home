{{-- Live listings from the marketplace API. Hidden entirely when there is nothing to show. --}}
@if (! empty($featured))
    <section class="section pt-0" id="featured">
        <div class="container">
            <div class="section-head" data-reveal>
                <div>
                    <p class="eyebrow">Featured properties</p>
                    <h2 class="section-title">Fresh from the Terra marketplace</h2>
                </div>
                <a href="{{ config('terra.links.marketplace') }}" class="link-arrow">View all properties</a>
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
                                    <span class="property-verified" title="Verified by Terra"><i class="bi bi-patch-check-fill"></i> Verified</span>
                                @endif
                            </div>
                            <div class="property-body">
                                @if ($property['price'] !== null)
                                    <p class="property-price">
                                        {{ $property['currency'] }} {{ number_format($property['price']) }}
                                        @if ($property['purpose'] === 'rent')<span>/ month</span>@endif
                                    </p>
                                @endif
                                <h3 class="property-title">{{ $property['title'] }}</h3>
                                @if ($property['location'])
                                    <p class="property-location">{{ $property['location'] }}</p>
                                @endif
                                <ul class="property-meta">
                                    @if ($property['bedrooms'])<li><strong>{{ $property['bedrooms'] }}</strong> Beds</li>@endif
                                    @if ($property['bathrooms'])<li><strong>{{ $property['bathrooms'] }}</strong> Baths</li>@endif
                                    @if ($property['area_sqm'])<li><strong>{{ number_format($property['area_sqm']) }}</strong> m²</li>@endif
                                    @if ($property['type'] && ! ($property['bedrooms'] && $property['bathrooms'] && $property['area_sqm']))<li>{{ ucfirst($property['type']) }}</li>@endif
                                </ul>
                            </div>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endif
