
@extends('layouts.adminlte')

@section('title', 'balances')

@section('content')

<style>
   .fee-page .table th {
    background: #f8fafc;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    white-space: nowrap;
    padding: 14px 12px;
    border-bottom: 1px solid #e8edf3;
}

.fee-page .table td {
    padding: 14px 12px;
    font-size: 13px;
    vertical-align: middle;
    color: #475569;
}

.fee-page .table tbody tr:hover {
    background: #f8fafc;
}
/* ==========================================
   FORCE FEE BALANCES TABLE TO WHITE
   Override Bootstrap 5 / AdminLTE table theme
========================================== */

.fee-page .table-responsive {
    background: #ffffff !important;
}

.fee-page table.table {
    --bs-table-bg: #ffffff;
    --bs-table-color: #475569;
    --bs-table-border-color: #e8edf3;
    --bs-table-hover-bg: #f1f5f9;
    --bs-table-hover-color: #334155;
    --bs-table-striped-bg: #f8fafc;
    --bs-table-striped-color: #475569;

    background: #ffffff !important;
    color: #475569 !important;
    box-shadow: none !important;
}

.fee-page .table > thead > tr > th {
    background: #f1f5f9 !important;
    background-color: #f1f5f9 !important;
    color: #475569 !important;
    box-shadow: none !important;
    border-color: #e2e8f0 !important;
    font-weight: 700;
    font-size: 11px;
    padding: 14px 12px;
    white-space: nowrap;
}

.fee-page .table > tbody > tr > td {
    background: #ffffff !important;
    background-color: #ffffff !important;
    color: #475569 !important;
    box-shadow: none !important;
    border-color: #edf0f4 !important;
    font-size: 13px;
    padding: 14px 12px;
    vertical-align: middle;
}

.fee-page .table.table-hover > tbody > tr:hover > td {
    background: #f8fafc !important;
    background-color: #f8fafc !important;
    color: #475569 !important;
    box-shadow: none !important;
}

.fee-page .table tbody td .text-dark {
    color: #1e293b !important;
}

.fee-page .table tbody td.text-success {
    color: #15803d !important;
}

.fee-page .table tbody td.text-danger {
    color: #dc2626 !important;
}
/* ==========================================
   FEE BALANCES PAGE TEXT AND SCROLLBAR FIX
========================================== */

/* Page description */
.fee-page .fee-page-description {
    color: #64748b !important;
    font-size: 13px !important;
    font-weight: 500;
    opacity: 1 !important;
}

/* Main page background */
.fee-page {
    background: #ffffff !important;
    color: #334155 !important;
}

/* Table wrapper */
.fee-page .table-responsive {
    background: #ffffff !important;
    scrollbar-color: #cbd5e1 #f8fafc !important;
    scrollbar-width: thin;
}

/* Chrome, Edge and other WebKit browsers */
.fee-page .table-responsive::-webkit-scrollbar {
    width: 9px;
    height: 9px;
}

.fee-page .table-responsive::-webkit-scrollbar-track {
    background: #f8fafc !important;
}

.fee-page .table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 10px;
    border: 2px solid #f8fafc;
}

.fee-page .table-responsive::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}

/* Table background */
.fee-page .table,
.fee-page .table thead,
.fee-page .table tbody,
.fee-page .table tr,
.fee-page .table th,
.fee-page .table td {
    background-color: #ffffff !important;
    color: #475569 !important;
    box-shadow: none !important;
}

.fee-page .table thead th {
    background-color: #f1f5f9 !important;
    color: #475569 !important;
}

/* Keep hover light */
.fee-page .table tbody tr:hover,
.fee-page .table tbody tr:hover td {
    background-color: #f8fafc !important;
}

/* Preserve coloured amounts */
.fee-page .table td.text-success {
    color: #15803d !important;
}

.fee-page .table td.text-danger {
    color: #dc2626 !important;
}
</style>

<div class="container-fluid fee-page">

    {{-- PAGE INTRODUCTION --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Fee Balances</h4>
            <p class="fee-page-description mb-0">
                Monitor learner fee collections, payments and outstanding balances.
            </p>
        </div>
    </div>


    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-4 col-md-4">
            <div class="fee-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fee-stat-label">Total Fees Assigned</div>
                        <h3 class="fee-stat-value">
                            KES {{ number_format($stats['total_fees'], 2) }}
                        </h3>
                        <small class="text-muted">Total expected collection</small>
                    </div>

                    <div class="fee-stat-icon text-primary"
                         style="background:#eff6ff;">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-4">
            <div class="fee-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fee-stat-label">Amount Paid</div>
                        <h3 class="fee-stat-value text-success">
                            KES {{ number_format($stats['amount_paid'], 2) }}
                        </h3>
                        <small class="text-muted">Payments received</small>
                    </div>

                    <div class="fee-stat-icon text-success"
                         style="background:#ecfdf5;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-4">
            <div class="fee-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="fee-stat-label">Outstanding Balance</div>
                        <h3 class="fee-stat-value text-danger">
                            KES {{ number_format($stats['outstanding'], 2) }}
                        </h3>
                        <small class="text-muted">Fees not yet paid</small>
                    </div>

                    <div class="fee-stat-icon text-danger"
                         style="background:#fef2f2;">
                        <i class="bi bi-exclamation-circle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>


    {{-- CHARTS --}}
    <div class="row g-4 mb-4">

        {{-- BAR CHART --}}
        <div class="col-lg-8">
            <div class="fee-card h-100">

                <div class="p-3 border-bottom">
                    <h5 class="fee-section-title">
                        Fee Collection Overview
                    </h5>
                    <div class="fee-section-subtitle">
                        Total fees compared with payments and outstanding balances
                    </div>
                </div>

                <div class="p-3">
                    <div class="fee-chart-container">
                        <canvas id="feeBalanceChart"></canvas>
                    </div>
                </div>

            </div>
        </div>


        {{-- PAYMENT MODE DOUGHNUT CHART --}}
        <div class="col-lg-4">
            <div class="fee-card h-100">

                <div class="p-3 border-bottom">
                    <h5 class="fee-section-title">
                        Payment Mode Distribution
                    </h5>
                    <div class="fee-section-subtitle">
                        Breakdown of payments by method
                    </div>
                </div>

                <div class="p-3">
                    <div class="fee-chart-container doughnut">
                        <canvas id="paymentModeChart"></canvas>
                    </div>
                </div>

            </div>
        </div>

    </div>


    {{-- COLLECTION RATE --}}
    @php
        $collectionRate = $stats['total_fees'] > 0
            ? ($stats['amount_paid'] / $stats['total_fees']) * 100
            : 0;
    @endphp

    <div class="fee-card p-3 mb-4">

        <div class="d-flex justify-content-between align-items-center mb-2">
            <div>
                <div class="fw-bold">Overall Fee Collection Rate</div>
                <small class="text-muted">
                    Percentage of assigned fees already collected
                </small>
            </div>

            <h5 class="fw-bold text-success mb-0">
                {{ number_format($collectionRate, 1) }}%
            </h5>
        </div>

        <div class="progress" style="height: 11px; background:#edf2f7;">
            <div class="progress-bar bg-success"
                 role="progressbar"
                 style="width: {{ min($collectionRate, 100) }}%;">
            </div>
        </div>

    </div>


    {{-- FILTERS --}}
    <div class="fee-card mb-4">

        <div class="p-3 border-bottom">
            <h5 class="fee-section-title mb-0">
                Filter Fee Balances
            </h5>
        </div>

        <div class="p-3">

            <form method="GET"
                  action="{{ route('accountant.fees.balances') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-xl-3 col-md-6">
                        <label class="form-label">Search Learner</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Name or admission number"
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Academic Year</label>
                        <select name="academic_year" class="form-select">
                            <option value="">All Years</option>

                            @foreach($academicYears as $year)
                                <option value="{{ $year }}"
                                    @selected(request('academic_year') == $year)>
                                    {{ $year }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Term</label>
                        <select name="term" class="form-select">
                            <option value="">All Terms</option>

                            @foreach($terms as $term)
                                <option value="{{ $term }}"
                                    @selected(request('term') == $term)>
                                    {{ $term }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Grade</label>
                        <select name="grade" class="form-select">
                            <option value="">All Grades</option>

                            @foreach($grades as $grade)
                                <option value="{{ $grade }}"
                                    @selected(request('grade') == $grade)>
                                    {{ $grade }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-xl-2 col-md-6">
                        <label class="form-label">Stream</label>
                        <select name="stream" class="form-select">
                            <option value="">All Streams</option>

                            @foreach($streams as $stream)
                                <option value="{{ $stream }}"
                                    @selected(request('stream') == $stream)>
                                    {{ $stream }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-xl-1 col-md-6 d-grid">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search"></i> Filter
                        </button>
                    </div>

                </div>

                <div class="mt-3">
                    <a href="{{ route('accountant.fees.balances') }}"
                       class="btn btn-outline-secondary btn-sm">
                        <i class="bi bi-arrow-counterclockwise"></i>
                        Reset Filters
                    </a>
                </div>

            </form>

        </div>
    </div>


    {{-- INDIVIDUAL LEARNER BALANCES --}}
    
{{-- INDIVIDUAL LEARNER BALANCES --}}
<div class="fee-card mb-4">

    <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fee-section-title mb-1">
                Individual Learner Fee Balances
            </h5>
            <div class="fee-section-subtitle">
                Fee assignments and outstanding balances for each learner
            </div>
        </div>

        <a href="{{ route('accountant.fees.statements') }}"
           class="btn btn-outline-primary btn-sm">
            <i class="bi bi-file-earmark-text"></i>
            Fee Statements
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover mb-0">

            <thead>
                <tr>
                    <th>Learner</th>
                    <th>Admission No.</th>
                    <th>Grade / Stream</th>
                    <th>Academic Year</th>
                    <th>Total Fee</th>
                    <th>Amount Paid</th>
                    <th>Outstanding</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse($feeBalances as $assignment)

                    @php
                        $student = $assignment->student;
                        $learnerPaid = $assignment->payments->sum('amount_paid');
                        $balance = (float) $assignment->balance_amount;
                    @endphp

                    <tr>
                        <td>
                            <div class="fw-bold text-dark">
                                {{ $student?->full_name ?? 'Unknown Learner' }}
                            </div>
                        </td>

                        <td>{{ $student?->admission_number ?? '—' }}</td>

                        <td>
                            {{ $student?->grade ?? '—' }} /
                            {{ $student?->stream ?? '—' }}
                        </td>

                        <td>{{ $assignment->academic_year }}</td>

                        <td class="fw-semibold">
                            KES {{ number_format($assignment->total_amount, 2) }}
                        </td>

                        <td class="text-success fw-semibold">
                            KES {{ number_format($learnerPaid, 2) }}
                        </td>

                        <td class="text-danger fw-semibold">
                            KES {{ number_format($balance, 2) }}
                        </td>

                        <td>
                            @if($balance <= 0)
                                <span class="badge bg-success">Paid</span>
                            @elseif($learnerPaid > 0)
                                <span class="badge bg-warning text-dark">Partial</span>
                            @else
                                <span class="badge bg-danger">Unpaid</span>
                            @endif
                        </td>

                        <td class="text-end">—</td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <div class="mb-2">
                                <i class="bi bi-wallet2 text-muted"
                                   style="font-size:35px;"></i>
                            </div>

                            <div class="fw-semibold text-muted">
                                No learner fee balances found.
                            </div>

                            <small class="text-muted">
                                Try changing your filters or assigning fees to learners.
                            </small>
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="p-3 border-top">
        {{ $feeBalances->links() }}
    </div>

</div>



{{-- CHART.JS --}}
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // 1. FEE BALANCE BAR CHART
    // ==========================================

    const balanceCanvas = document.getElementById('feeBalanceChart');

    if (balanceCanvas) {

        new Chart(balanceCanvas, {

            type: 'bar',

            data: {
                labels: [
                    'Total Fees',
                    'Amount Paid',
                    'Outstanding Balance'
                ],

                datasets: [{
                    label: 'Amount (KES)',

                    data: [
                        {{ $stats['total_fees'] }},
                        {{ $stats['amount_paid'] }},
                        {{ $stats['outstanding'] }}
                    ],

                    backgroundColor: [
                        '#2563eb',
                        '#16a34a',
                        '#dc3545'
                    ],

                    borderRadius: 7,
                    borderSkipped: false,
                    maxBarThickness: 90
                }]
            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                plugins: {

                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {
                                return 'KES ' +
                                    Number(context.raw).toLocaleString();
                            }
                        }
                    }
                },

                scales: {

                    y: {
                        beginAtZero: true,

                        ticks: {
                            callback: function(value) {
                                return 'KES ' +
                                    Number(value).toLocaleString();
                            }
                        },

                        grid: {
                            color: '#edf0f5'
                        }
                    },

                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }


    // ==========================================
    // 2. PAYMENT MODE DOUGHNUT CHART
    // ==========================================

    const paymentCanvas = document.getElementById('paymentModeChart');

    if (paymentCanvas) {

        const paymentLabels = @json(
    ($paymentModes ?? collect())->pluck('payment_method')->values()
);

const paymentValues = @json(
    ($paymentModes ?? collect())->pluck('total')->values()
);

        const formattedLabels = paymentLabels.map(function(method) {

            const value = String(method).toLowerCase();

            if (value.includes('mpesa') || value.includes('m-pesa')) {
                return 'M-Pesa';
            }

            if (value.includes('bank')) {
                return 'Bank';
            }

            if (value.includes('cash')) {
                return 'Cash';
            }

            return method;
        });

        new Chart(paymentCanvas, {

            type: 'doughnut',

            data: {

                labels: formattedLabels,

                datasets: [{
                    data: paymentValues,

                    backgroundColor: [
                        '#16a34a',
                        '#2563eb',
                        '#f59e0b',
                        '#9333ea'
                    ],

                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 8
                }]
            },

            options: {

                responsive: true,
                maintainAspectRatio: false,

                cutout: '65%',

                plugins: {

                    legend: {
                        position: 'bottom',

                        labels: {
                            padding: 18,
                            usePointStyle: true,
                            font: {
                                size: 12
                            }
                        }
                    },

                    tooltip: {
                        callbacks: {
                            label: function(context) {

                                return context.label + ': KES ' +
                                    Number(context.raw).toLocaleString();
                            }
                        }
                    }
                }
            }
        });
    }

});
</script>

@endsection
