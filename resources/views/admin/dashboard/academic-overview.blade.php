@use('App\Support\AdminUi')

@php($academic = $dash['academic'])

<x-dashboard-card class="academic-overview span-8">
    <x-section-title
        title="Academic Performance Overview"
        :subtitle="($dash['term'] ? $dash['term'].' assessment completion' : 'Assessment completion')"
        action="Academic reports"
        :href="AdminUi::url('admin.reports.academic')"
        :sample="$academic['sample'] ?? false"
    />

    @if ($academic)
        <div class="academic-content">
            <div class="completion">
                <x-donut-chart :value="$academic['percent']" label="Complete" />
                <div class="completion-copy">
                    <strong>Overall assessment completion</strong>
                    <p>{{ $academic['completed'] }} of {{ $academic['total'] }} classes have completed their current assessments.</p>
                    <div><x-status-badge tone="green">{{ $academic['completed'] }} completed</x-status-badge><x-status-badge tone="orange">{{ $academic['pending'] }} pending</x-status-badge></div>
                </div>
            </div>

            <div class="academic-chart">
                <div class="academic-kpis">
                    <div><span>Pending assessments</span><strong>{{ $academic['pending_assessments'] }}</strong></div>
                    <div><span>Subjects pending marks</span><strong>{{ $academic['pending_marks'] }}</strong></div>
                </div>
                <x-bar-chart :values="$academic['byForm']['values']" :labels="$academic['byForm']['labels']" color="violet" />
            </div>
        </div>
    @else
        <x-empty-state icon="cbc" title="No assessment data yet" text="Assessment completion will appear here once CBC assessments are recorded." />
    @endif
</x-dashboard-card>
