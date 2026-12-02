@props(['students'])

@php
    $badge = [
        'warning' => 'warning',
        'danger'  => 'danger',
    ];
    $avatarColors = ['#2563eb', '#7c3aed', '#059669', '#ea580c'];
@endphp

<x-card>
    <x-card-head title="Students Requiring Attention">
        <x-view-all/>
    </x-card-head>
    <div class="list-group list-group-flush">
        @forelse ($students as $i => $s)
            <div class="list-group-item d-flex align-items-center gap-3 py-3">
                <div class="rounded-circle d-flex align-items-center justify-content-center text-white fw-semibold flex-shrink-0"
                     style="width:34px;height:34px;background:{{ $avatarColors[$i % count($avatarColors)] }};font-size:11px;">
                    {{ $s['init'] }}
                </div>
                <div class="flex-grow-1 min-w-0">
                    <div class="d-flex align-items-center flex-wrap gap-2">
                        <span class="small fw-semibold text-dark">{{ $s['name'] }}</span>
                        <span class="small text-muted">{{ $s['cls'] }}</span>
                    </div>
                    <span class="small text-secondary">{{ $s['area'] }}</span>
                </div>
                <span class="badge text-bg-{{ $badge[$s['type']] ?? 'secondary' }}">{{ $s['status'] }}</span>
                <a href="#" aria-label="View student" class="btn btn-sm btn-light text-secondary">
                    <x-icon name="eye" style="width:16px;height:16px;"/>
                </a>
            </div>
        @empty
            <div class="p-4 text-center text-muted small">No students currently require attention.</div>
        @endforelse
    </div>
    <div class="card-body border-top py-3">
        <x-view-all label="View All Students"/>
    </div>
</x-card>
