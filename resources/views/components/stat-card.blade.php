@props([
    'label',
    'value',
    'meta' => null,
    'icon' => 'grid',
    'tone' => 'blue',          // blue | violet | cyan | orange | green | red
    'action' => null,          // accessible name of the arrow link
    'route' => null,           // named route; "#" is used until it exists
    'trend' => null,           // small pill text, e.g. "On track"
    'trendTone' => 'up',       // up | down
    'sample' => false,
])

@php($href = \App\Support\AdminUi::url($route))

<article class="stat-card">
    <div class="stat-head">
        <div class="stat-icon {{ $tone }}"><x-icon :name="$icon" /></div>
        @if ($trend)
            <span class="trend {{ $trendTone === 'down' ? 'down' : '' }}">{{ $trend }}</span>
        @endif
    </div>
    <p>{{ $label }}@if ($sample)<span class="sample-tag">Sample</span>@endif</p>
    <h3>{{ $value }}</h3>
    <div class="stat-footer">
        <span>{{ $meta }}</span>
        <a class="go-link {{ $href === '#' ? 'is-disabled' : '' }}" href="{{ $href }}" aria-label="{{ $action ?? $label }}" @if ($href === '#') aria-disabled="true" title="Not available yet" @endif>
            <x-icon name="arrow" :size="16" />
        </a>
    </div>
</article>
