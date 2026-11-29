{{-- Params: $stats (array of value/suffix/label) --}}
<section class="stats-band">
    <div class="container">
        <div class="row g-4">
            @foreach ($stats as $stat)
                <div class="col-6 col-md-3">
                    <div class="stat {{ $loop->first ? 'first' : '' }}">
                        <div class="value"><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span><span class="suffix">{{ $stat['suffix'] }}</span></div>
                        <div class="label">{{ $stat['label'] }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>
