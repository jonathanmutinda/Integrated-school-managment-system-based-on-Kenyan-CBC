@props(['assessments'])

@php
    $color = fn (int $p) => $p >= 80 ? '#059669' : ($p >= 55 ? '#2563eb' : '#d97706');
    $state = fn (int $p) => $p >= 80
        ? ['Completed', 'success']
        : ($p >= 55 ? ['In Progress', 'primary'] : ['Pending', 'warning']);
@endphp

<x-card>
    <x-card-head title="Assessment Progress"/>
    <div class="card-body">
        @forelse ($assessments as $item)
            @php [$stateLabel, $stateClass] = $state((int) $item['pct']); @endphp
            <div class="mb-4">
                <div class="d-flex align-items-start justify-content-between gap-2 mb-2">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <x-subject-dot :subject="$item['subject']"/>
                        <span class="fw-semibold small text-dark">{{ $item['subject'] }}</span>
                        <span class="text-muted">·</span>
                        <span class="small text-secondary">{{ $item['cls'] }}</span>
                        <span class="text-muted">·</span>
                        <span class="small text-secondary">{{ $item['name'] }}</span>
                    </div>
                    <span class="badge text-bg-{{ $stateClass }} flex-shrink-0">{{ $stateLabel }}</span>
                </div>
                <div class="d-flex justify-content-between small text-secondary mb-1">
                    <span>{{ $item['done'] }} / {{ $item['total'] }} students</span>
                    <span class="fw-bold text-dark">{{ $item['pct'] }}%</span>
                </div>
                <div class="progress" role="progressbar" aria-valuenow="{{ $item['pct'] }}" aria-valuemin="0" aria-valuemax="100" style="height:7px;">
                    <div class="progress-bar" style="width: {{ $item['pct'] }}%; background-color: {{ $color((int) $item['pct']) }};"></div>
                </div>
                <a href="#" class="small fw-semibold text-primary text-decoration-none d-inline-block mt-2">Continue →</a>
            </div>
        @empty
            <p class="text-muted small mb-0">No assessment progress to display.</p>
        @endforelse
    </div>
</x-card>
