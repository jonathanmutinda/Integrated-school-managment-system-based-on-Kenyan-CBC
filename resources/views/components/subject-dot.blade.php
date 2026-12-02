@props(['subject'])

@php
    $color = [
        'Mathematics' => '#3b82f6',
        'Physics'     => '#8b5cf6',
        'Chemistry'   => '#10b981',
        'Biology'     => '#22c55e',
    ][$subject] ?? '#9ca3af';
@endphp

<span {{ $attributes->merge(['class' => 'd-inline-block rounded-circle flex-shrink-0']) }}
      style="width: 9px; height: 9px; background-color: {{ $color }};"></span>
