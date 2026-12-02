@props(['tone' => 'green'])

{{-- tone: green | orange --}}
<span {{ $attributes->class(['ed-badge', $tone]) }}>{{ $slot }}</span>
