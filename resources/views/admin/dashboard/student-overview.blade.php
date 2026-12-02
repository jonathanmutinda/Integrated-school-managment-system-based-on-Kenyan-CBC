@use('App\Support\AdminUi')

@php($students = $dash['students'])

<x-dashboard-card class="student-overview span-8">
    <x-section-title
        title="Student Overview"
        subtitle="Current enrolment and distribution"
        action="View all students"
        :href="AdminUi::url('admin.students.index')"
        :sample="$students['sample'] ?? false"
    />

    @if ($students)
        <div class="overview-content">
            <div class="metric-list">
                @foreach ($students['metrics'] as $metric)
                    <div>
                        <span>{{ $metric['label'] }}</span>
                        <strong>{{ $metric['value'] }}</strong>
                        <small class="{{ $metric['tone'] }}">{{ $metric['note'] }}</small>
                    </div>
                @endforeach
            </div>

            <div class="chart-panel">
                <div class="chart-heading">
                    <div><strong>Students by form</strong><span>Compared with capacity</span></div>
                    <div class="legend"><i class="dot blue"></i>Students<i class="dot gray"></i>Capacity</div>
                </div>

                @if ($students['byForm'])
                    <x-bar-chart :values="$students['byForm']['values']" :labels="$students['byForm']['labels']" />
                @else
                    <x-empty-state class="chart-empty" icon="chart" title="No class breakdown yet" text="Link students to classes to see enrolment by form." />
                @endif
            </div>
        </div>
    @else
        <x-empty-state icon="students" title="Student data unavailable" text="No students table with a school_id column was found for this school." />
    @endif
</x-dashboard-card>
