@props(['items'])

@php
    $color = fn (int $p) => $p >= 82 ? '#0d9488' : ($p >= 75 ? '#0891b2' : '#2563eb');
@endphp

<x-card>
    <x-card-head title="CBC Progress Overview"/>
    <div class="card-body">
        <div class="alert alert-info d-flex align-items-start gap-2 py-2 small">
            <x-icon name="target" style="width:16px;height:16px;flex-shrink:0;"/>
            <span>Competency indicators reflect holistic learner development across CBC strands — not examination scores.</span>
        </div>
        @forelse ($items as $c)
            <div class="mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="small fw-semibold text-dark">{{ $c['label'] }}</span>
                    <span class="small fw-bold" style="color:{{ $color((int) $c['pct']) }}">{{ $c['pct'] }}%</span>
                </div>
                <div class="progress" style="height:8px;">
                    <div class="progress-bar" role="progressbar" style="width:{{ $c['pct'] }}%;background:{{ $color((int) $c['pct']) }};"
                         aria-valuenow="{{ $c['pct'] }}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
            </div>
        @empty
            <p class="text-muted small">No CBC progress data available.</p>
        @endforelse
        <a href="#" class="btn btn-outline-info w-100 mt-2">View CBC Progress →</a>
    </div>
</x-card>
