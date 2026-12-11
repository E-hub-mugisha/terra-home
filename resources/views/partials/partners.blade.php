{{-- Partner logo wall (managed in Admin → Partners). Hidden when there are no active partners. --}}
@php($partners = \App\Models\Partner::active()->ordered()->get())

@if ($partners->isNotEmpty())
    <section class="section partners-section {{ $class ?? '' }}" id="partners">
        <div class="container">
            <div class="section-head" data-reveal>
                <div>
                    <p class="eyebrow">Our partners</p>
                    <h2 class="section-title">Working together to grow Rwanda's property market</h2>
                </div>
                <p class="section-lead">Banks, developers, professionals and institutions we work with to make property simpler and safer.</p>
            </div>

            <ul class="partner-wall" data-reveal>
                @foreach ($partners as $partner)
                    <li>
                        @php($tag = $partner->url ? 'a' : 'div')
                        <{{ $tag }} class="partner-logo" title="{{ $partner->name }}"
                            @if ($partner->url) href="{{ $partner->url }}" target="_blank" rel="noopener" @endif>
                            @if ($partner->logo)
                                <img src="{{ $partner->logoUrl() }}" alt="{{ $partner->name }}" loading="lazy">
                            @else
                                <span class="partner-name">{{ $partner->name }}</span>
                            @endif
                        </{{ $tag }}>
                    </li>
                @endforeach
            </ul>
        </div>
    </section>
@endif
