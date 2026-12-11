{{--
    Single-series column chart, server-rendered SVG.
    Params: $data (['Jul 2026' => 3, ...]), $label (what is counted), $id
    Hover/focus on a column shows its value (resources/js/admin.js); the latest
    month is labelled directly and a table view carries every value.
--}}
@php
    $w = 560; $h = 220; $padL = 36; $padR = 8; $padT = 22; $padB = 28;
    $values = array_values($data);
    $labels = array_keys($data);
    $max = max(1, ...$values);
    // Clean tick step: 1, 2, 5, 10, 20, 50 ...
    $raw = $max / 4;
    $mag = 10 ** floor(log10(max($raw, 1)));
    $step = max(1, collect([1, 2, 5, 10])->map(fn ($m) => $m * $mag)->first(fn ($s) => $s >= $raw));
    $top = (int) (ceil($max / $step) * $step);
    $plotW = $w - $padL - $padR; $plotH = $h - $padT - $padB;
    $slot = $plotW / count($values);
    $barW = min(24, $slot * 0.5);
    $y = fn ($v) => $padT + $plotH - ($v / $top) * $plotH;
    $total = array_sum($values);
@endphp
<figure class="admin-chart mb-0" id="{{ $id }}">
    <svg viewBox="0 0 {{ $w }} {{ $h }}" class="w-100" role="img" aria-label="{{ $label }} per month: {{ collect($data)->map(fn ($v, $k) => "$k $v")->implode(', ') }}">
        @for ($t = 0; $t <= $top; $t += $step)
            <line x1="{{ $padL }}" x2="{{ $w - $padR }}" y1="{{ $y($t) }}" y2="{{ $y($t) }}" class="chart-grid {{ $t === 0 ? 'chart-baseline' : '' }}" />
            <text x="{{ $padL - 8 }}" y="{{ $y($t) + 4 }}" text-anchor="end" class="chart-tick">{{ number_format($t) }}</text>
        @endfor

        @foreach ($values as $i => $v)
            @php
                $cx = $padL + $slot * $i + $slot / 2;
                $bh = ($v / $top) * $plotH;
                $by = $padT + $plotH - $bh;
                $r = min(4, $bh);
                $x0 = $cx - $barW / 2; $x1 = $cx + $barW / 2; $base = $padT + $plotH;
                $isLast = $loop->last;
            @endphp
            <g class="chart-col {{ $isLast ? 'is-current' : '' }}" tabindex="0" data-tip-value="{{ number_format($v) }}" data-tip-label="{{ $labels[$i] }}">
                <rect x="{{ $padL + $slot * $i }}" y="{{ $padT }}" width="{{ $slot }}" height="{{ $plotH }}" class="chart-hit" />
                @if ($v > 0)
                    {{-- 4px rounded data-end, square at the baseline --}}
                    <path class="chart-bar" d="M{{ $x0 }},{{ $base }} V{{ $by + $r }} Q{{ $x0 }},{{ $by }} {{ $x0 + $r }},{{ $by }} H{{ $x1 - $r }} Q{{ $x1 }},{{ $by }} {{ $x1 }},{{ $by + $r }} V{{ $base }} Z" />
                @endif
                @if ($isLast)
                    <text x="{{ $cx }}" y="{{ $by - 7 }}" text-anchor="middle" class="chart-value">{{ number_format($v) }}</text>
                @endif
                <text x="{{ $cx }}" y="{{ $h - 8 }}" text-anchor="middle" class="chart-tick">{{ \Illuminate\Support\Str::before($labels[$i], ' ') }}</text>
            </g>
        @endforeach
    </svg>
    <div class="chart-tooltip" role="status" hidden><strong data-tip-value></strong><span data-tip-label></span></div>

    <details class="chart-table mt-2">
        <summary class="small text-body-secondary">View as table</summary>
        <table class="table table-sm small mt-2 mb-0">
            <thead><tr><th scope="col">Month</th><th scope="col" class="text-end">{{ $label }}</th></tr></thead>
            <tbody>
                @foreach ($data as $month => $v)
                    <tr><td>{{ $month }}</td><td class="text-end">{{ number_format($v) }}</td></tr>
                @endforeach
                <tr class="fw-semibold"><td>Total</td><td class="text-end">{{ number_format($total) }}</td></tr>
            </tbody>
        </table>
    </details>
</figure>
