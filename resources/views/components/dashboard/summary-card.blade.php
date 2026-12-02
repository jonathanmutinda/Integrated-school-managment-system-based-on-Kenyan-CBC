@props(['card'])

@php
    $themes = [
        'blue'    => ['#dbeafe', '#2563eb', '#1d4ed8'],
        'indigo'  => ['#e0e7ff', '#4f46e5', '#4338ca'],
        'violet'  => ['#ede9fe', '#7c3aed', '#6d28d9'],
        'amber'   => ['#fef3c7', '#d97706', '#b45309'],
        'emerald' => ['#d1fae5', '#059669', '#047857'],
    ];
    $theme = $themes[$card['color'] ?? 'blue'] ?? $themes['blue'];
@endphp

<div class="card h-100 border-0 border-top border-4 shadow-sm rounded-3"
     style="border-top-color: {{ $theme[1] }} !important;">
    <div class="card-body p-3">
        <div class="d-flex align-items-start justify-content-between gap-2">
            <div class="min-w-0">
                <p class="small fw-semibold text-uppercase text-secondary mb-2" style="letter-spacing:.06em;">
                    {{ $card['title'] }}
                </p>
                <p class="h2 fw-bold mb-1" style="color: {{ $theme[2] }};">
                    {{ $card['value'] }}
                </p>
                <p class="small text-muted mb-0">{{ $card['sub'] }}</p>
            </div>
            <span class="rounded-3 d-inline-flex align-items-center justify-content-center flex-shrink-0 p-2"
                  style="background: {{ $theme[0] }}; color: {{ $theme[1] }};">
                <x-icon :name="$card['icon']" style="width:21px;height:21px;"/>
            </span>
        </div>
    </div>
</div>
