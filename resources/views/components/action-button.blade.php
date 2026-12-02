@props(['label', 'icon', 'tone' => 'blue', 'route' => null])   {{-- tone: blue | violet | orange | cyan | green | slate --}}

@php($href = \App\Support\AdminUi::url($route))

<a class="quick-link {{ $href === '#' ? 'is-disabled' : '' }}" href="{{ $href }}" @if ($href === '#') aria-disabled="true" title="Not available yet" @endif>
    <span class="{{ $tone }}"><x-icon :name="$icon" :size="19" /></span>{{ $label }}
</a>
