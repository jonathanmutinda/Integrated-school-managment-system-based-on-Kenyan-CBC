@use('App\Support\AdminUi')

@php($attendance = $dash['attendance'])

<x-dashboard-card class="attendance-card span-4">
    <x-section-title
        title="Attendance Today"
        :subtitle="$attendance ? 'Updated at '.$attendance['updated'] : 'Daily student attendance'"
        action="View details"
        :href="AdminUi::url('admin.attendance.students')"
        :sample="$attendance['sample'] ?? false"
    />

    @if ($attendance)
        <div class="attendance-main">
            <x-donut-chart :value="$attendance['percent']" label="Present" />
            <div>
                <strong>{{ $attendance['present'] }}</strong>
                <span>of {{ $attendance['total'] }} students</span>
                <x-status-badge tone="green">{{ $attendance['rate'] }} attendance</x-status-badge>
            </div>
        </div>

        <div class="attendance-breakdown">
            <div><i class="dot green"></i><span>Present</span><strong>{{ $attendance['present'] }}</strong></div>
            <div><i class="dot red"></i><span>Absent</span><strong>{{ $attendance['absent'] }}</strong></div>
            <div><i class="dot orange"></i><span>Late</span><strong>{{ $attendance['late'] }}</strong></div>
            <div><i class="dot gray"></i><span>Not recorded</span><strong>{{ $attendance['not_recorded'] }}</strong></div>
        </div>
    @else
        <x-empty-state icon="attendance" title="Attendance is not tracked yet" text="Today's attendance will appear here once registers are recorded." />
    @endif
</x-dashboard-card>
