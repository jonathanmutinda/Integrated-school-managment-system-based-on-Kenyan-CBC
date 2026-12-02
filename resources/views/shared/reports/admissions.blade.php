@extends($dashboardLayout)

@section('title', 'Admission Report')
@section('page-title', 'Admission Report')

@push('styles')
<style>
    .admission-report {
        color: #334155;
        font-size: 14px;
    }

    .admission-report .report-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
        height: 100%;
    }

    .admission-report .panel-heading {
        color: #1e293b;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .admission-report .panel-description {
        color: #64748b;
        font-size: 12px;
        margin-bottom: 18px;
    }

    .admission-report .filter-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px;
        margin-bottom: 20px;
    }

    .admission-report .form-label {
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .admission-report .form-control,
    .admission-report .form-select {
        background-color: #fff !important;
        color: #334155 !important;
        border: 1px solid #cbd5e1 !important;
        border-radius: 7px;
        min-height: 39px;
        font-size: 13px;
        box-shadow: none !important;
    }

    .admission-report .form-control:focus,
    .admission-report .form-select:focus {
        border-color: #3b82f6 !important;
    }

    .admission-report .btn-filter {
        background: #2563eb;
        border: 1px solid #2563eb;
        color: #fff;
        border-radius: 7px;
        min-height: 39px;
        padding: 7px 17px;
        font-size: 13px;
        font-weight: 600;
    }

    .admission-report .btn-reset {
        background: #fff;
        border: 1px solid #cbd5e1;
        color: #475569;
        border-radius: 7px;
        min-height: 39px;
        padding: 7px 15px;
        font-size: 13px;
    }

    .admission-report .chart-row {
        margin-bottom: 20px;
    }

    .admission-report .chart-panel {
        min-height: 330px;
    }

    .admission-report .monthly-chart {
        width: 100%;
        height: 235px;
        overflow: visible;
    }

    .admission-report .chart-grid-line {
        stroke: #e2e8f0;
        stroke-width: 1;
        stroke-dasharray: 4 4;
    }

    .admission-report .chart-axis-label {
        fill: #64748b;
        font-size: 10px;
    }

    .admission-report .chart-line {
        fill: none;
        stroke: #2563eb;
        stroke-width: 3;
        stroke-linecap: round;
        stroke-linejoin: round;
    }

    .admission-report .chart-area {
        fill: rgba(37, 99, 235, .10);
    }

    .admission-report .chart-point {
        fill: #2563eb;
        stroke: #fff;
        stroke-width: 2;
    }

    .admission-report .gender-chart-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 30px;
        min-height: 235px;
        flex-wrap: wrap;
    }

    .admission-report .gender-donut {
        width: 175px;
        height: 175px;
        border-radius: 50%;
        background: #e2e8f0;
        position: relative;
        flex-shrink: 0;
    }

    .admission-report .gender-donut::after {
        content: "";
        position: absolute;
        width: 105px;
        height: 105px;
        border-radius: 50%;
        background: #fff;
        top: 35px;
        left: 35px;
    }

    .admission-report .gender-legend {
        min-width: 125px;
    }

    .admission-report .legend-item {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #475569;
        font-size: 13px;
        margin: 12px 0;
    }

    .admission-report .legend-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        flex-shrink: 0;
    }

    .admission-report .legend-count {
        margin-left: auto;
        color: #1e293b;
        font-weight: 700;
        padding-left: 12px;
    }

    .admission-report .register-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 20px;
    }

    .admission-report .table-responsive {
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f8fafc;
    }

    .admission-report .table {
        width: 100%;
        margin-bottom: 0;
        white-space: nowrap;
    }

    .admission-report .table thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        border-bottom: 1px solid #e2e8f0;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 12px 13px;
    }

    .admission-report .table tbody td {
        background: #fff !important;
        color: #334155 !important;
        border-bottom: 1px solid #edf2f7;
        font-size: 13px;
        padding: 12px 13px;
        vertical-align: middle;
    }

    .admission-report .applicant-name {
        color: #1e293b;
        font-weight: 600;
    }

    .admission-report .application-number {
        color: #2563eb;
        font-weight: 600;
    }

    .admission-report .status-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .admission-report .status-pending {
        color: #92400e;
        background: #fef3c7;
    }

    .admission-report .status-approved {
        color: #166534;
        background: #dcfce7;
    }

    .admission-report .status-enrolled {
        color: #1d4ed8;
        background: #dbeafe;
    }

    .admission-report .status-rejected {
        color: #991b1b;
        background: #fee2e2;
    }

    .admission-report .status-waitlisted {
        color: #6b21a8;
        background: #f3e8ff;
    }

    .admission-report .empty-state {
        color: #64748b;
        text-align: center;
        padding: 35px 15px !important;
    }

    .admission-report .register-heading {
        color: #1e293b;
        font-size: 16px;
        font-weight: 700;
        margin-bottom: 3px;
    }

    .admission-report .register-subheading {
        color: #64748b;
        font-size: 12px;
    }

    .admission-report .btn-print {
        background: #fff;
        border: 1px solid #cbd5e1;
        color: #334155;
        border-radius: 7px;
        font-size: 12px;
        padding: 7px 13px;
    }

    @media (max-width: 767px) {
        .admission-report .chart-panel {
            min-height: auto;
        }

        .admission-report .gender-chart-wrap {
            gap: 15px;
        }
    }

    @media print {
        body {
            background: #fff !important;
        }

        .admission-report .filter-card,
        .admission-report .no-print,
        .admission-report nav,
        .admission-report .pagination {
            display: none !important;
        }

        .admission-report .report-panel,
        .admission-report .register-panel {
            border: 1px solid #ddd !important;
            break-inside: avoid;
        }

        .admission-report .chart-row {
            display: flex !important;
        }

        .admission-report .chart-row > div {
            width: 50% !important;
        }

        .admission-report .table {
            font-size: 10px !important;
        }
    }
</style>
@endpush

@section('content')
<div class="admission-report">

    {{-- Filters --}}
    <div class="filter-card">
        <form method="GET" action="{{ url()->current() }}">
            <div class="row align-items-end g-3">

                <div class="col-lg-2 col-md-4">
                    <label class="form-label">Application Year</label>
                    <select name="year" class="form-select">
                        @foreach($years as $year)
                            <option value="{{ $year }}"
                                {{ (int) $selectedYear === (int) $year ? 'selected' : '' }}>
                                {{ $year }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-4">
                    <label class="form-label">Grade</label>
                    <select name="grade" class="form-select">
                        <option value="">All Grades</option>
                        @foreach($grades as $grade)
                            <option value="{{ $grade }}"
                                {{ $selectedGrade === $grade ? 'selected' : '' }}>
                                {{ $grade }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-4">
                    <label class="form-label">From Date</label>
                    <input type="date"
                           name="from_date"
                           class="form-control"
                           value="{{ $fromDate }}">
                </div>

                <div class="col-lg-2 col-md-4">
                    <label class="form-label">To Date</label>
                    <input type="date"
                           name="to_date"
                           class="form-control"
                           value="{{ $toDate }}">
                </div>

                <div class="col-lg-4 col-md-8 d-flex gap-2">
                    <button type="submit" class="btn-filter">
                        <i class="fas fa-filter me-1"></i> Apply Filters
                    </button>

                    <a href="{{ url()->current() }}" class="btn-reset">
                        Reset
                    </a>

                    <button type="button" onclick="window.print()" class="btn-print">
                        <i class="fas fa-print me-1"></i> Print
                    </button>
                </div>

            </div>
        </form>
    </div>

    {{-- Charts: same row --}}
    <div class="row g-3 chart-row">

        {{-- Monthly admission trend --}}
        <div class="col-lg-6">
            <div class="report-panel chart-panel">
                <div class="panel-heading">Monthly Admission Trend</div>
                <div class="panel-description">
                    Applications received by month for {{ $selectedYear }}
                </div>

                @if(count($monthlyLabels))
                    <svg id="monthlyAdmissionChart"
                         class="monthly-chart"
                         viewBox="0 0 620 250"
                         preserveAspectRatio="xMidYMid meet"
                         role="img"
                         aria-label="Monthly admission trend chart">
                    </svg>
                @else
                    <div class="empty-state">
                        No admission records found for this selection.
                    </div>
                @endif
            </div>
        </div>

        {{-- Gender distribution --}}
        <div class="col-lg-6">
            <div class="report-panel chart-panel">
                <div class="panel-heading">Gender Distribution</div>
                <div class="panel-description">
                    Applicant distribution by gender
                </div>

                @php
                    $genderTotal = array_sum($genderValues);

                    $genderColors = [
                        '#3b82f6',
                        '#ec4899',
                        '#f59e0b',
                        '#94a3b8'
                    ];

                    $genderPercentages = [];
                    foreach ($genderValues as $value) {
                        $genderPercentages[] = $genderTotal > 0
                            ? ($value / $genderTotal) * 100
                            : 0;
                    }

                    $currentAngle = 0;
                    $gradientParts = [];

                    foreach ($genderPercentages as $index => $percentage) {
                        $nextAngle = $currentAngle + ($percentage * 3.6);

                        $gradientParts[] = $genderColors[$index]
                            . ' ' . $currentAngle . 'deg '
                            . $nextAngle . 'deg';

                        $currentAngle = $nextAngle;
                    }

                    $genderGradient = $genderTotal > 0
                        ? 'conic-gradient(' . implode(', ', $gradientParts) . ')'
                        : '#e2e8f0';
                @endphp

                <div class="gender-chart-wrap">
                    <div class="gender-donut"
                         style="background: {{ $genderGradient }};">
                    </div>

                    <div class="gender-legend">
                        @foreach($genderLabels as $index => $label)
                            <div class="legend-item">
                                <span class="legend-dot"
                                      style="background: {{ $genderColors[$index] }};">
                                </span>

                                <span>{{ $label }}</span>

                                <span class="legend-count">
                                    {{ $genderValues[$index] }}
                                </span>
                            </div>
                        @endforeach

                        <div class="mt-3 pt-2 border-top">
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Total applicants</span>
                                <strong>{{ $genderTotal }}</strong>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Admission register --}}
    <div class="register-panel">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-3">
            <div>
                <div class="register-heading">Admission Register</div>
                <div class="register-subheading">
                    Detailed list of applications matching the selected filters
                </div>
            </div>

            <div class="no-print">
                <span class="text-muted small">
                    {{ $admissions->total() }} records found
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th style="width: 55px;">#</th>
                        <th>Applicant Name</th>
                        <th>Application Number</th>
                        <th>Gender</th>
                        <th>Grade</th>
                        <th>Application Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($admissions as $index => $admission)
                        <tr>
                            <td>
                                {{ $admissions->firstItem() + $index }}
                            </td>

                            <td>
                                <span class="applicant-name">
                                    {{ $admission->applicant_name }}
                                </span>
                            </td>

                            <td>
                                <span class="application-number">
                                    {{ $admission->application_number }}
                                </span>
                            </td>

                            <td>
                                {{ $admission->gender ?: 'Not specified' }}
                            </td>

                            <td>
                                {{ $admission->grade }}
                            </td>

                            <td>
                                {{ $admission->application_date?->format('d M Y') ?? '—' }}
                            </td>

                            <td>
                                @php
                                    $statusClass = match($admission->status) {
                                        'pending' => 'status-pending',
                                        'approved' => 'status-approved',
                                        'enrolled' => 'status-enrolled',
                                        'rejected' => 'status-rejected',
                                        'waitlisted' => 'status-waitlisted',
                                        default => '',
                                    };
                                @endphp

                                <span class="status-badge {{ $statusClass }}">
                                    {{ str_replace('_', ' ', $admission->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="empty-state">
                                No admission records match the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($admissions->hasPages())
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-3">
                <small class="text-muted">
                    Showing {{ $admissions->firstItem() }} to
                    {{ $admissions->lastItem() }} of
                    {{ $admissions->total() }} records
                </small>

                <div class="no-print">
                    {{ $admissions->links() }}
                </div>
            </div>
        @endif

    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const chart = document.getElementById('monthlyAdmissionChart');

    if (!chart) {
        return;
    }

    const labels = @json($monthlyLabels);
    const values = @json($monthlyValues);

    if (!labels.length) {
        return;
    }

    const width = 620;
    const height = 250;
    const left = 42;
    const right = 15;
    const top = 15;
    const bottom = 42;

    const plotWidth = width - left - right;
    const plotHeight = height - top - bottom;

    const maxValue = Math.max(...values, 1);
    const yMaximum = Math.ceil(maxValue / 5) * 5 || 1;

    const points = values.map((value, index) => {
        const x = labels.length === 1
            ? left + plotWidth / 2
            : left + (index / (labels.length - 1)) * plotWidth;

        const y = top + plotHeight - (value / yMaximum) * plotHeight;

        return { x, y, value, label: labels[index] };
    });

    let content = '';

    // Horizontal grid lines and vertical axis labels.
    for (let i = 0; i <= 4; i++) {
        const y = top + (plotHeight / 4) * i;
        const label = Math.round(yMaximum - (yMaximum / 4) * i);

        content += `
            <line class="chart-grid-line"
                  x1="${left}" y1="${y}"
                  x2="${width - right}" y2="${y}"></line>

            <text class="chart-axis-label"
                  x="${left - 10}" y="${y + 4}"
                  text-anchor="end">${label}</text>
        `;
    }

    const linePoints = points
        .map(point => `${point.x},${point.y}`)
        .join(' ');

    const areaPoints = [
        `${points[0].x},${top + plotHeight}`,
        ...points.map(point => `${point.x},${point.y}`),
        `${points[points.length - 1].x},${top + plotHeight}`
    ].join(' ');

    content += `
        <polygon class="chart-area" points="${areaPoints}"></polygon>
        <polyline class="chart-line" points="${linePoints}"></polyline>
    `;

    points.forEach(point => {
        content += `
            <circle class="chart-point"
                    cx="${point.x}" cy="${point.y}" r="5">
                <title>${point.label}: ${point.value} applications</title>
            </circle>
        `;
    });

    // Month labels.
    points.forEach(point => {
        content += `
            <text class="chart-axis-label"
                  x="${point.x}"
                  y="${height - 13}"
                  text-anchor="middle">${point.label}</text>
        `;
    });

    chart.innerHTML = content;
});
</script>
@endpush
