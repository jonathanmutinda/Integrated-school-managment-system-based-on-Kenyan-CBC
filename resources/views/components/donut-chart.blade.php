@props(['value' => 0, 'label' => '', 'color' => 'var(--green)'])

@php($pct = max(0, min(100, (int) $value)))

<div class="donut" style="background: conic-gradient({{ $color }} {{ $pct }}%, var(--gray-100) 0)">
    <div><strong>{{ $pct }}%</strong><span>{{ $label }}</span></div>
</div>
