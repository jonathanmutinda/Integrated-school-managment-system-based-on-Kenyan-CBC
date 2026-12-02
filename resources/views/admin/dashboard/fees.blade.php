@use('App\Support\AdminUi')

@php($fees = $dash['fees'])

<x-dashboard-card class="fees-card span-4">
    <x-section-title
        title="Fees & Payments"
        :subtitle="($dash['term'] ? $dash['term'].' financial summary' : 'Financial summary')"
        action="View fees"
        :href="AdminUi::url('admin.fees.payments')"
        :sample="$fees['sample'] ?? false"
    />

    @if ($fees)
        <div class="fee-total">
            <span>Collected this term</span>
            <strong>{{ $fees['collected'] }}</strong>
            <small><b>{{ $fees['change'] }}</b> against last term</small>
        </div>

        <div class="fee-chart">
            @foreach ($fees['trend']['values'] as $i => $value)
                <div><span style="height: {{ max(0, min(100, (int) $value)) }}%"></span><small>{{ $fees['trend']['labels'][$i] ?? '' }}</small></div>
            @endforeach
        </div>

        <div class="fee-grid">
            <div><span>Collected today</span><strong>{{ $fees['today'] }}</strong></div>
            <div><span>Outstanding</span><strong>{{ $fees['outstanding'] }}</strong></div>
            <div><span>Students with balance</span><strong>{{ $fees['balances'] }}</strong></div>
            <div><span>Collection rate</span><strong>{{ $fees['rate'] }}</strong></div>
        </div>
    @else
        <x-empty-state icon="wallet" title="Fees are not tracked yet" text="Collections and balances will appear here once fee payments are recorded." />
    @endif
</x-dashboard-card>
