{{-- Params: $stats (array of value/suffix/label) --}}
<section class="stats-band">
    <div class="container">
        <ul class="stats-row">
            @foreach ($stats as $stat)
                <li class="stat">
                    <div class="value"><span data-count="{{ $stat['value'] }}">{{ $stat['value'] }}</span><span class="suffix">{{ $stat['suffix'] }}</span></div>
                    <div class="label">{{ $stat['label'] }}</div>
                </li>
            @endforeach
        </ul>
    </div>
</section>
