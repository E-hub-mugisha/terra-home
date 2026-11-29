{{-- Partner logos strip (config/terra.php → partners). Hidden when the list is empty. --}}
@php($partners = config('terra.partners', []))

@if (! empty($partners))
    <section class="section partners-section {{ $class ?? '' }}" id="partners">
        <div class="container">
            <div class="text-center mx-auto mb-5" style="max-width: 640px" data-reveal>
                <p class="eyebrow">Our partners</p>
                <h2 class="section-title">Working together to grow Rwanda's property market</h2>
                <p class="text-body-secondary small mb-0">Banks, developers, professionals and institutions we work with to make property simpler and safer.</p>
            </div>

            <div class="partners-marquee" data-reveal>
                <div class="partners-track">
                    {{-- The list is rendered twice so the scroll loops seamlessly; the copy is hidden from screen readers. --}}
                    @foreach ([false, true] as $isCopy)
                        <ul class="partners-group" @if ($isCopy) aria-hidden="true" @endif>
                            @foreach ($partners as $partner)
                                <li>
                                    @php($tag = $partner['url'] ? 'a' : 'div')
                                    <{{ $tag }} class="partner-logo"
                                        @if ($partner['url']) href="{{ $partner['url'] }}" target="_blank" rel="noopener" @endif
                                        @if ($isCopy) tabindex="-1" @endif
                                        title="{{ $partner['name'] }}">
                                        @if ($partner['logo'])
                                            <img src="{{ asset($partner['logo']) }}" alt="{{ $isCopy ? '' : $partner['name'] }}" loading="lazy">
                                        @else
                                            <span class="partner-name">{{ $partner['name'] }}</span>
                                        @endif
                                    </{{ $tag }}>
                                </li>
                            @endforeach
                        </ul>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
@endif
