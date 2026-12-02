@use('App\Support\AdminUi')

@php($attention = $dash['attention'])

<x-dashboard-card class="attention span-4">
    <div class="attention-header">
        <div class="attention-icon"><x-icon name="alert" :size="22" /></div>
        <div>
            <h2>Needs Attention @if ($attention['sample'] ?? false)<span class="sample-tag">Sample</span>@endif</h2>
            <p>{{ $attention ? $attention['total'].' issues require action' : 'Issue tracking is not set up yet' }}</p>
        </div>
    </div>

    @if ($attention)
        <div class="attention-list">
            @foreach ($attention['items'] as $item)
                <div>
                    <span class="issue-count">{{ $item['count'] }}</span>
                    <p>{{ $item['label'] }}</p>
                    <a class="row-link" href="{{ AdminUi::url($item['route']) }}">{{ $item['action'] }}</a>
                </div>
            @endforeach
        </div>

        <a class="attention-all" href="{{ AdminUi::url('admin.issues.index') }}">View all issues <x-icon name="arrow" :size="16" /></a>
    @else
        <div class="attention-empty">
            <x-empty-state icon="check" title="Nothing to review" text="Incomplete records, unassigned classes and subjects will be listed here once they can be detected." />
        </div>
    @endif
</x-dashboard-card>
