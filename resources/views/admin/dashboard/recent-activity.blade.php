@use('App\Support\AdminUi')

@php($activity = $dash['activity'])

<x-dashboard-card class="activity-card span-4">
    <x-section-title
        title="Recent Activity"
        subtitle="Latest actions in your school"
        action="View audit log"
        :href="AdminUi::url('admin.audit.index')"
        :sample="$activity['sample'] ?? false"
    />

    @if ($activity)
        <div class="activity-timeline">
            @foreach ($activity['items'] as $item)
                <div class="timeline-item">
                    <span class="timeline-icon {{ $item['tone'] }}"><x-icon :name="$item['icon']" :size="16" /></span>
                    <div>
                        <strong>{{ $item['title'] }}</strong>
                        <p>{{ $item['detail'] }}</p>
                        <small>{{ $item['time'] }}</small>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <x-empty-state icon="clock" title="No activity log yet" text="Actions taken by school users will be listed here once auditing is enabled." />
    @endif
</x-dashboard-card>
