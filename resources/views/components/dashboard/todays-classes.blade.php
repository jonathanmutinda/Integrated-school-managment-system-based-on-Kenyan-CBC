@props(['rows'])

@php
    $cfg = [
        'completed' => ['secondary', 'Completed'],
        'upcoming'  => ['primary', 'Upcoming'],
        'pending'   => ['light text-secondary border', 'Scheduled'],
    ];
@endphp

<x-card>
    <x-card-head title="Today's Classes"/>
    <div class="list-group list-group-flush">
        @forelse ($rows as $row)
            @php
                [$badgeClass, $label] = $cfg[$row['status']] ?? ['secondary', 'Scheduled'];
                $done = $row['status'] === 'completed';
            @endphp
            <div class="list-group-item d-flex align-items-center gap-3 py-3 {{ $row['status'] === 'upcoming' ? 'border-start border-3 border-primary' : '' }}">
                <span class="small fw-semibold text-nowrap {{ $done ? 'text-muted text-decoration-line-through' : 'text-dark' }}" style="width:65px;">
                    {{ $row['time'] }}
                </span>
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <x-subject-dot :subject="$row['subject']"/>
                        <span class="small fw-semibold {{ $done ? 'text-muted' : 'text-dark' }}">{{ $row['subject'] }}</span>
                        <span class="small text-secondary">{{ $row['cls'] }}</span>
                    </div>
                    <span class="small text-muted">{{ $row['room'] }}</span>
                </div>
                <span class="badge text-bg-{{ $badgeClass }}">{{ $label }}</span>
            </div>
        @empty
            <div class="p-4 text-center text-muted small">No classes scheduled for today.</div>
        @endforelse
    </div>
</x-card>
