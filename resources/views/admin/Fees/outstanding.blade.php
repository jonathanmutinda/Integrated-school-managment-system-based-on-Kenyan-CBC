
@extends('layouts.adminlte')

@section('title', 'Outstanding Balance')

@section('content')

@php
    $money = fn ($amount) => 'KSh ' . number_format((float) $amount, 2);

    $categoryCards = [
        [
            'label' => 'Tuition Fee',
            'key' => 'tuition',
            'icon' => 'bi-book',
            'color' => 'primary',
        ],
        [
            'label' => 'Transport',
            'key' => 'transport',
            'icon' => 'bi-bus-front',
            'color' => 'warning',
        ],
        [
            'label' => 'Food',
            'key' => 'food',
            'icon' => 'bi-egg-fried',
            'color' => 'success',
        ],
        [
            'label' => 'Remedial',
            'key' => 'remedial',
            'icon' => 'bi-journal-check',
            'color' => 'info',
        ],
    ];
@endphp

<style>
    .outstanding-page {
        color: #253247;
    }

    .outstanding-page .summary-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(25, 42, 70, .04);
    }

    .outstanding-page .summary-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-size: 19px;
        margin-bottom: 15px;
    }

    .outstanding-page .summary-label {
        color: #718096;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 7px;
    }

    .outstanding-page .summary-value {
        color: #253247;
        font-size: 23px;
        font-weight: 750;
        margin: 0;
        overflow-wrap: anywhere;
    }

    .outstanding-page .content-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(25, 42, 70, .04);
        margin-bottom: 22px;
    }

    .outstanding-page .card-heading {
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f4;
    }

    .outstanding-page .card-heading h5 {
        font-size: 15px;
        font-weight: 700;
        margin: 0;
        color: #253247;
    }

    .outstanding-page .card-body-custom {
        padding: 20px;
    }

    .outstanding-page label {
        color: #344054;
        font-size: 13px;
        font-weight: 650;
        margin-bottom: 7px;
    }

    .outstanding-page .form-control,
    .outstanding-page .form-select {
        min-height: 42px;
        border: 1px solid #dce3eb;
        border-radius: 8px;
        font-size: 13px;
        box-shadow: none;
    }

    .outstanding-page .form-control:focus,
    .outstanding-page .form-select:focus {
        border-color: #3985db;
        box-shadow: 0 0 0 3px rgba(57, 133, 219, .10);
    }

    .outstanding-page .table {
        margin-bottom: 0;
        white-space: nowrap;
    }

    .outstanding-page .table thead th {
        background: #f7f9fc;
        color: #667085;
        font-size: 11px;
        font-weight: 750;
        text-transform: uppercase;
        letter-spacing: .35px;
        padding: 14px 12px;
        border-bottom: 1px solid #e8edf3;
    }

    .outstanding-page .table tbody td {
        padding: 14px 12px;
        font-size: 13px;
        color: #344054;
        vertical-align: middle;
        border-bottom: 1px solid #f0f2f5;
    }

    .outstanding-page .learner-name {
        font-weight: 700;
        color: #253247;
    }

    .outstanding-page .balance-amount {
        color: #dc3545;
        font-weight: 750;
    }

    .outstanding-page .status-badge {
        display: inline-block;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 700;
    }

    .outstanding-page .status-unpaid {
        background: #fff0f0;
        color: #d63939;
    }

    .outstanding-page .status-partial {
        background: #fff5df;
        color: #a66b00;
    }

    .outstanding-page .action-btn {
        width: 30px;
        height: 30px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #e1e7ef;
        border-radius: 7px;
        color: #53657d;
        background: #fff;
        text-decoration: none;
        margin-right: 3px;
    }

    .outstanding-page .action-btn:hover {
        background: #edf5ff;
        color: #1769c2;
        border-color: #b9d5f5;
    }

    .outstanding-page .primary-btn {
        background: #2676d2;
        border: 1px solid #2676d2;
        color: #fff;
        border-radius: 8px;
        padding: 9px 16px;
        font-size: 13px;
        font-weight: 650;
        text-decoration: none;
    }

    .outstanding-page .primary-btn:hover {
        background: #185eae;
        color: #fff;
    }

    .outstanding-page .muted-text {
        color: #8491a3;
        font-size: 12px;
    }
    
/* =========================================
   OUTSTANDING FEES - LIGHT THEME OVERRIDES
========================================= */

.outstanding-page {
    font-size: 15px;
}

/* Give the page content slightly more room */
.outstanding-page .container-fluid {
    width: 100%;
    max-width: 100%;
    padding-left: 20px;
    padding-right: 20px;
}

/* TABLE: remove dark backgrounds */
.outstanding-page .table {
    --bs-table-bg: #ffffff;
    --bs-table-color: #344054;
    --bs-table-striped-bg: #f8fafc;
    --bs-table-striped-color: #344054;
    --bs-table-hover-bg: #f1f5f9;
    --bs-table-hover-color: #344054;

    background-color: #ffffff !important;
    color: #344054 !important;
    font-size: 14px;
}

.outstanding-page .table thead th {
    background: #f1f5f9 !important;
    color: #344054 !important;
    font-size: 13px;
    font-weight: 700;
    border-color: #e5e7eb !important;
}

.outstanding-page .table tbody tr,
.outstanding-page .table tbody td {
    background-color: #ffffff !important;
    color: #344054 !important;
    border-color: #e5e7eb !important;
}

.outstanding-page .table tbody tr:hover td {
    background-color: #f8fafc !important;
}

/* SCROLLBAR: light background */
.outstanding-page .table-responsive {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f1f5f9;
}

.outstanding-page .table-responsive::-webkit-scrollbar {
    height: 9px;
    width: 9px;
}

.outstanding-page .table-responsive::-webkit-scrollbar-track {
    background: #f1f5f9 !important;
    border-radius: 10px;
}

.outstanding-page .table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 10px;
}

.outstanding-page .table-responsive::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}

/* SUMMARY CARD ICONS: remove dark backgrounds */
.outstanding-page .summary-icon {
    background: transparent !important;
    box-shadow: none !important;
    border: none !important;
}

.outstanding-page .summary-icon i {
    background: transparent !important;
    box-shadow: none !important;
    color: #2563eb !important;
}

/* Slightly improve card and table readability */
.outstanding-page .summary-value {
    font-size: 25px;
}

.outstanding-page .summary-label {
    font-size: 14px;
}

.outstanding-page .content-card {
    background: #ffffff !important;
}

.outstanding-page .card-body-custom {
    font-size: 14px;
}


/* Fix page description visibility */
.outstanding-page p,
.outstanding-page .page-description,
.outstanding-page .text-muted {
    color: #64748b !important;
}

/* Specifically improve the introductory description */
.outstanding-page {
    color: #344054;
}

.outstanding-page .page-description {
    color: #475569 !important;
    font-size: 15px !important;
    font-weight: 400;
}

/* Grade dropdown and all filter dropdowns */
.outstanding-page select,
.outstanding-page .form-select {
    background-color: #ffffff !important;
    color: #344054 !important;
    border: 1px solid #d0d5dd !important;
    font-size: 14px;
    min-height: 42px;
    box-shadow: none !important;
}

/* Dropdown options */
.outstanding-page select option,
.outstanding-page .form-select option {
    background-color: #ffffff !important;
    color: #344054 !important;
}

/* Dropdown when focused */
.outstanding-page select:focus,
.outstanding-page .form-select:focus {
    background-color: #ffffff !important;
    color: #344054 !important;
    border-color: #2563eb !important;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12) !important;
}

    .outstanding-page .chart-container {
        height: 280px;
        position: relative;
    }

    .outstanding-page .category-card {
    display: block;
    height: 100%;
    background: #fff;
    border: 1px solid #e8edf3;
    border-radius: 12px;
    padding: 20px;
    text-decoration: none;
    box-shadow: 0 3px 12px rgba(25, 42, 70, .04);
    transition: all .2s ease;
}

.outstanding-page .category-card:hover {
    border-color: #9fc5f0;
    transform: translateY(-3px);
    box-shadow: 0 7px 18px rgba(25, 42, 70, .09);
}

.outstanding-page .category-card .summary-value {
    color: #253247;
}

    @media(max-width: 767px) {
        .outstanding-page .summary-value {
            font-size: 19px;
        }

        .outstanding-page .card-body-custom {
            padding: 15px;
        }
    }
</style>

<div class="outstanding-page">

    {{-- PAGE INTRODUCTION --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Outstanding Fees Overview</h4>
            <p class="text-muted mb-0 small">
                Monitor fee collection and identify learners with unpaid balances.
            </p>
        </div>

        <a href="{{ route('admin.fees.balances') }}"
           class="btn btn-outline-primary btn-sm">
            <i class="bi bi-wallet2 me-1"></i>
            View Fee Balances
        </a>
    </div>

    {{-- GRADE SEARCH AND FILTERS --}}
    <div class="content-card">
        <div class="card-heading">
            <h5><i class="bi bi-funnel me-2 text-primary"></i>Search and Filter Fees</h5>
        </div>

        <div class="card-body-custom">
            <form method="GET"
                  action="{{ route('admin.fees.outstanding') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-3 col-md-6">
                        <label for="grade">Search Grade</label>
                        <select name="grade" id="grade" class="form-select">
                            <option value="">All Grades</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade }}"
                                    @selected(request('grade') == $grade)>
                                    {{ $grade }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="academic_year">Academic Year</label>
                        <select name="academic_year" id="academic_year"
                                class="form-select">
                            <option value="">All Years</option>
                            @foreach($academicYears as $year)
                                <option value="{{ $year }}"
                                    @selected(request('academic_year') == $year)>
                                    {{ $year }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="term">Term</label>
                        <select name="term" id="term" class="form-select">
                            <option value="">All Terms</option>
                            @foreach($terms as $term)
                                <option value="{{ $term }}"
                                    @selected(request('term') == $term)>
                                    {{ $term }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="stream">Stream</label>
                        <select name="stream" id="stream" class="form-select">
                            <option value="">All Streams</option>
                            @foreach($streams as $stream)
                                <option value="{{ $stream }}"
                                    @selected(request('stream') == $stream)>
                                    {{ $stream }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="search">Learner Search</label>
                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Name or admission number">
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2">
                        <button type="submit" class="primary-btn">
                            <i class="bi bi-search me-1"></i>
                            Apply Filters
                        </button>

                        <a href="{{ route('admin.fees.outstanding') }}"
                           class="btn btn-light border btn-sm px-3">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-4 col-md-6">
            <div class="summary-card">
                <div class="summary-icon bg-primary-subtle text-primary">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div class="summary-label">Total Fee Assigned</div>
                <h4 class="summary-value">
                    {{ $money($stats['total_assigned']) }}
                </h4>
                <div class="muted-text mt-2">Total fees assigned to learners</div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="summary-card">
                <div class="summary-icon bg-success-subtle text-success">
                    <i class="bi bi-cash-stack"></i>
                </div>
                <div class="summary-label">Amount Collected</div>
                <h4 class="summary-value">
                    {{ $money($stats['amount_collected']) }}
                </h4>
                <div class="muted-text mt-2">Payments actually received</div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="summary-card">
                <div class="summary-icon bg-danger-subtle text-danger">
                    <i class="bi bi-exclamation-circle"></i>
                </div>
                <div class="summary-label">Outstanding Balance</div>
                <h4 class="summary-value text-danger">
                    {{ $money($stats['outstanding']) }}
                </h4>
                <div class="muted-text mt-2">
                    {{ number_format($stats['learners_count']) }}
                    learners with outstanding balances
                </div>
            </div>
        </div>

        @foreach($categoryCards as $category)
    <div class="col-xl-3 col-md-6">
        <a href="{{ route('admin.fees.items.category', [
            'category' => $category['key'],
            'grade' => request('grade'),
            'academic_year' => request('academic_year'),
            'term' => request('term'),
            'stream' => request('stream'),
            'search' => request('search'),
        ]) }}"
           class="category-card">

            <div class="summary-icon bg-{{ $category['color'] }}-subtle
                        text-{{ $category['color'] }}">
                <i class="bi {{ $category['icon'] }}"></i>
            </div>

            <div class="summary-label">
                {{ $category['label'] }}
            </div>

            <h4 class="summary-value">
                {{ $money($feeCategories[$category['key']] ?? 0) }}
            </h4>

            <div class="muted-text mt-2">
                View learners and outstanding balances
                <i class="bi bi-arrow-right ms-1"></i>
            </div>
        </a>
    </div>
@endforeach

    </div>

    {{-- FEE CATEGORY CHART --}}
    <div class="content-card">
        <div class="card-heading d-flex flex-wrap justify-content-between
                    align-items-center gap-2">
            <div>
                <h5>Fee Category Overview</h5>
                <div class="muted-text mt-1">
                    Compulsory fee amounts assigned to learners
                </div>
            </div>
        </div>

        <div class="card-body-custom">
            <div class="chart-container">
                <canvas id="outstandingCategoryChart"></canvas>
            </div>
        </div>
    </div>

    {{-- LEARNER OUTSTANDING TABLE --}}
    <div class="content-card">

        <div class="card-heading d-flex flex-wrap justify-content-between
                    align-items-center gap-2">
            <div>
                <h5>Learners With Outstanding Fees</h5>
                <div class="muted-text mt-1">
                    Learners who still have unpaid fee balances
                </div>
            </div>

            <span class="badge bg-danger-subtle text-danger px-3 py-2">
                {{ $feeBalances->total() }} Learners
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">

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
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($feeBalances as $assignment)

                        @php
                            $student = $assignment->student;

                            $paid = (float) $assignment->total_amount
                                - (float) $assignment->balance_amount;

                            $balance = (float) $assignment->balance_amount;

                            $status = $paid > 0 ? 'Partial' : 'Unpaid';
                        @endphp

                        <tr>
                            <td>
                                <div class="learner-name">
                                    {{ $student?->full_name
                                        ?? trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? '')) }}
                                </div>
                                <div class="muted-text">
                                    {{ $student?->guardian_name ?? 'No guardian recorded' }}
                                </div>
                            </td>

                            <td>{{ $student?->admission_number ?? '—' }}</td>

                            <td>
                                {{ $student?->grade ?? '—' }}
                                <div class="muted-text">
                                    {{ $student?->stream ?? 'No stream' }}
                                </div>
                            </td>

                            <td>
                                {{ $assignment->academic_year }}
                                <div class="muted-text">
                                    {{ $assignment->term }}
                                </div>
                            </td>

                            <td>{{ $money($assignment->total_amount) }}</td>

                            <td class="text-success fw-semibold">
                                {{ $money($paid) }}
                            </td>

                            <td class="balance-amount">
                                {{ $money($balance) }}
                            </td>

                            <td>
                                <span class="status-badge
                                    {{ $status === 'Partial'
                                        ? 'status-partial'
                                        : 'status-unpaid' }}">
                                    {{ $status }}
                                </span>
                            </td>

                            <td>
                                @if($student)
                                    <a href="{{ route('admin.fees.statements.show', $student->id) }}"
                                       class="action-btn"
                                       title="View Fee Statement">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.fees.statements.print', $student->id) }}"
                                       target="_blank"
                                       class="action-btn"
                                       title="Print Fee Statement">
                                        <i class="bi bi-printer"></i>
                                    </a>

                                    <a href="{{-- Payment History link temporarily removed until the Admin payment history route is available --}} "
                                       class="action-btn"
                                       title="Payment History">
                                        <i class="bi bi-clock-history"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <i class="bi bi-check-circle fs-2 text-success"></i>
                                <h6 class="fw-bold mt-3">No Outstanding Fees Found</h6>
                                <p class="text-muted small mb-0">
                                    No learners have outstanding balances
                                    matching your selected filters.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if($feeBalances->hasPages())
            <div class="p-3 border-top">
                {{ $feeBalances->links() }}
            </div>
        @endif

    </div>

</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const canvas = document.getElementById('outstandingCategoryChart');

    if (!canvas || typeof Chart === 'undefined') {
        return;
    }

    const labels = ['Tuition', 'Transport', 'Food', 'Remedial'];

    const values = [
        {{ $feeCategories['tuition'] ?? 0 }},
        {{ $feeCategories['transport'] ?? 0 }},
        {{ $feeCategories['food'] ?? 0 }},
        {{ $feeCategories['remedial'] ?? 0 }}
    ];

    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Assigned Fee Amount (KSh)',
                data: values,
                backgroundColor: [
                    'rgba(54, 126, 210, 0.8)',
                    'rgba(239, 172, 54, 0.8)',
                    'rgba(35, 165, 111, 0.8)',
                    'rgba(115, 105, 205, 0.8)'
                ],
                borderRadius: 7,
                maxBarThickness: 55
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
                            return 'KSh ' + Number(context.raw)
                                .toLocaleString('en-KE');
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        callback: function(value) {
                            return 'KSh ' + Number(value).toLocaleString('en-KE');
                        }
                    },
                    grid: {
                        color: '#edf0f4'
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
});
</script>
@endpush
