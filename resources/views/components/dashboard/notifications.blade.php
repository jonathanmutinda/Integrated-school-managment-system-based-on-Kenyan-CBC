@props(['items'])

@php
    $cfg = [
        'warning' => ['alert', 'warning'],
        'info'    => ['check-circle', 'primary'],
        'success' => ['check-circle', 'success'],
        'alert'   => ['alert', 'danger'],
    ];
    $unread = collect($items)->where('read', false)->count();
@endphp

<x-card>
    <x-card-head title="Notifications">
        <span class="badge text-bg-danger">{{ $unread }}</span>
    </x-card-head>
    <div class="list-group list-group-flush">
        @forelse ($items as $n)
            @php [$icon, $tone] = $cfg[$n['type']] ?? $cfg['info']; @endphp
            <div class="list-group-item d-flex align-items-start gap-3 py-3 {{ ! $n['read'] ? 'bg-primary bg-opacity-10' : '' }}">
                <span class="rounded-circle d-inline-flex align-items-center justify-content-center flex-shrink-0 bg-{{ $tone }} bg-opacity-10 text-{{ $tone }}"
                      style="width:30px;height:30px;">
                    <x-icon :name="$icon" style="width:16px;height:16px;"/>
                </span>
                <div class="flex-grow-1 min-w-0">
                    <p class="small mb-1 {{ $n['read'] ? 'text-secondary' : 'text-dark fw-semibold' }}">{{ $n['msg'] }}</p>
                    <p class="small text-muted mb-0">{{ $n['time'] }}</p>
                </div>
                @unless ($n['read'])
                    <span class="rounded-circle bg-primary flex-shrink-0 mt-1" style="width:8px;height:8px;"></span>
                @endunless
            </div>
        @empty
            <div class="p-4 text-center text-muted small">You have no notifications.</div>
        @endforelse
    </div>
    <div class="card-body border-top py-3">
        <x-view-all label="View All Notifications"/>
    </div>
</x-card>
