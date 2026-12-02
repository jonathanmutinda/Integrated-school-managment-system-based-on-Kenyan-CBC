@props(['values' => [], 'labels' => [], 'color' => 'blue'])   {{-- color: blue | violet; values are 0-100 (%) --}}

<div class="mini-chart">
    <div class="chart-grid"><span></span><span></span><span></span><span></span></div>
    <div class="bars">
        @foreach ($values as $i => $value)
            @php($pct = max(0, min(100, (int) $value)))
            <div class="bar-column">
                <div class="bar-fill {{ $color }}" style="height: {{ $pct }}%"><span>{{ $pct }}%</span></div>
                <small>{{ $labels[$i] ?? '' }}</small>
            </div>
        @endforeach
    </div>
</div>
