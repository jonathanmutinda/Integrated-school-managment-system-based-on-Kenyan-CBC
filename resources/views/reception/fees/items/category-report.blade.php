@extends('reception.layouts.app')


@section('title', $categoryLabel . ' Outstanding Report')
@section('breadcrumb', 'Fee Category Report')

@section('content')

<div class="container-fluid py-4 category-report-page">

    {{-- PAGE HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="text-primary fw-bold small text-uppercase mb-1">
                Fee Management / Category Report
            </div>
            <h3 class="fw-bold mb-1">{{ $categoryLabel }} Report</h3>
            <p class="text-muted mb-0">
                Student allocations, payments and outstanding balances
            </p>
        </div>
    </div>

    {{-- FILTERS --}}
    <div class="card border-0 shadow-sm mb-4 report-filters">
        <div class="card-body p-4">

            <form method="GET"
                  action="{{ route('reception.fees.items.category', $category) }}"
                  id="categoryReportForm">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">Grade</label>

                        <select name="grade"
                                class="form-select"
                                required
                                onchange="document.getElementById('categoryReportForm').submit()">

                            <option value="">Select Grade</option>

                            @foreach($grades as $grade)
                                <option value="{{ $grade }}"
                                    @selected((string) $selectedGrade === (string) $grade)>
                                    {{ $grade }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-semibold">Academic Year</label>
                        <input type="text"
                               name="academic_year"
                               class="form-control"
                               value="{{ $filters['academic_year'] ?? '' }}"
                               placeholder="e.g. 2026">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-semibold">Term</label>
                        <input type="text"
                               name="term"
                               class="form-control"
                               value="{{ $filters['term'] ?? '' }}"
                               placeholder="e.g. Term 1">
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label fw-semibold">Stream</label>
                        <input type="text"
                               name="stream"
                               class="form-control"
                               value="{{ $filters['stream'] ?? '' }}"
                               placeholder="Stream">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label fw-semibold">Search Student</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               value="{{ $filters['search'] ?? '' }}"
                               placeholder="Name or admission number">
                    </div>

                    <div class="col-12 d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            View Students
                        </button>

                        <a href="{{ route('reception.fees.items.category', $category) }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset Filters
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- REPORT --}}
    @if($selectedGrade)

        {{-- SUMMARY CARDS --}}
        <div class="row g-3 mb-4">

            <div class="col-md-4">
                <div class="card summary-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="summary-label">Total Allocated</div>
                        <h4 class="fw-bold mb-0">
                            KSh {{ number_format($totals['charged'], 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card summary-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="summary-label">Total Paid</div>
                        <h4 class="fw-bold text-success mb-0">
                            KSh {{ number_format($totals['paid'], 2) }}
                        </h4>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card summary-card border-0 shadow-sm h-100">
                    <div class="card-body p-4">
                        <div class="summary-label">Outstanding Balance</div>
                        <h4 class="fw-bold text-danger mb-0">
                            KSh {{ number_format($totals['balance'], 2) }}
                        </h4>
                    </div>
                </div>
            </div>

        </div>

        {{-- STUDENT TABLE --}}
        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h5 class="fw-bold mb-1">
                            {{ $categoryLabel }} — {{ $selectedGrade }}
                        </h5>
                        <small class="text-muted">
                            All active students in this grade
                        </small>
                    </div>

                    <span class="badge bg-primary">
                        {{ $learners->count() }} Students
                    </span>
                </div>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">S/No.</th>
                                <th>Admin No.</th>
                                <th>Student Name</th>
                                <th class="text-end">Total Allocated Amount</th>
                                <th class="text-end">Amount Paid</th>
                                <th class="text-end pe-4">Balance</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($learners as $index => $learner)

                                @php
                                    $charged = (float) ($learner->amount_charged ?? 0);
                                    $paid = (float) ($learner->amount_paid ?? 0);
                                    $balance = (float) ($learner->balance_amount ?? 0);
                                @endphp

                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>

                                    <td class="fw-semibold">
                                        {{ $learner->student->admission_number ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $learner->student->full_name
                                            ?? $learner->student->first_name
                                            ?? 'Unknown Student' }}
                                    </td>

                                    <td class="text-end">
                                        @if($charged > 0)
                                            KSh {{ number_format($charged, 2) }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td class="text-end text-success">
                                        @if($paid > 0)
                                            KSh {{ number_format($paid, 2) }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td class="text-end pe-4 fw-semibold">
                                        @if($charged > 0)
                                            KSh {{ number_format($balance, 2) }}
                                        @else
                                            —
                                        @endif
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="6" class="text-center py-5">
                                        <i class="bi bi-people fs-2 text-muted"></i>
                                        <h6 class="fw-bold mt-2">
                                            No students found
                                        </h6>
                                        <p class="text-muted mb-0">
                                            There are no active students matching this grade and your selected filters.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                        @if($learners->count())
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="3" class="ps-4">TOTAL</td>

                                    <td class="text-end">
                                        KSh {{ number_format($totals['charged'], 2) }}
                                    </td>

                                    <td class="text-end text-success">
                                        KSh {{ number_format($totals['paid'], 2) }}
                                    </td>

                                    <td class="text-end pe-4">
                                        KSh {{ number_format($totals['balance'], 2) }}
                                    </td>
                                </tr>
                            </tfoot>
                        @endif

                    </table>
                </div>

            </div>

        </div>

        {{-- ACTION BUTTONS BELOW TABLE --}}
        <div class="d-flex flex-wrap justify-content-between gap-2 mt-4 report-actions">

            <a href="{{ route('reception.fees.outstanding') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back to Outstanding Fees
            </a>

            <a href="{{ route(
                    'reception.fees.items.category.print',
                    array_merge(
                        ['category' => $category],
                        request()->query()
                    )
                ) }}"
               class="btn btn-primary">
                <i class="bi bi-printer me-1"></i>
                Print Report
            </a>

        </div>

    @else

        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-people fs-1 text-primary"></i>
                <h5 class="fw-bold mt-3">Select a Grade</h5>
                <p class="text-muted mb-0">
                    Choose a grade to display all active students and their
                    {{ strtolower($categoryLabel) }} allocations.
                </p>
            </div>
        </div>

    @endif

</div>


<style>
    .category-report-page {
        color: #344054;
        font-size: 14px;
    }

    .category-report-page .card {
        border-radius: 12px;
        background: #ffffff !important;
        color: #344054 !important;
    }

    /* Page heading and description */
    .category-report-page h3,
    .category-report-page h5,
    .category-report-page h6 {
        color: #1d2939 !important;
    }

    .category-report-page p.text-muted,
    .category-report-page small.text-muted,
    .category-report-page .text-muted {
        color: #667085 !important;
        opacity: 1 !important;
    }

    /* Summary cards */
    .category-report-page .summary-card {
        background: #ffffff !important;
    }

    .category-report-page .summary-label {
        color: #667085 !important;
        font-size: 14px;
        margin-bottom: 9px;
    }

    .category-report-page .summary-card h4 {
        color: #1d2939;
        font-size: 24px;
    }

    /* Form labels */
    .category-report-page .form-label {
        color: #344054 !important;
        font-size: 14px;
        font-weight: 600;
    }

    /* Inputs and dropdown */
    .category-report-page .form-control,
    .category-report-page .form-select {
        min-height: 44px;
        background-color: #ffffff !important;
        color: #344054 !important;
        border: 1px solid #dce2ea !important;
        font-size: 14px;
        box-shadow: none !important;
    }

    .category-report-page .form-select option {
        background: #ffffff !important;
        color: #344054 !important;
    }

    .category-report-page .form-control:focus,
    .category-report-page .form-select:focus {
        border-color: #2563eb !important;
        background-color: #ffffff !important;
        color: #344054 !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12) !important;
    }

    /* Table */
    .category-report-page .table {
        --bs-table-bg: #ffffff;
        --bs-table-color: #344054;
        --bs-table-striped-bg: #f8fafc;
        --bs-table-striped-color: #344054;
        --bs-table-hover-bg: #f1f5f9;
        --bs-table-hover-color: #344054;

        background: #ffffff !important;
        color: #344054 !important;
        font-size: 14px;
    }

    .category-report-page .table thead th,
    .category-report-page .table tfoot td {
        background: #f1f5f9 !important;
        color: #344054 !important;
        border-color: #e5e7eb !important;
    }

    .category-report-page .table tbody tr,
    .category-report-page .table tbody td {
        background: #ffffff !important;
        color: #344054 !important;
        border-color: #e5e7eb !important;
    }

    .category-report-page .table tbody tr:hover td {
        background: #f8fafc !important;
    }

    .category-report-page .table th {
        white-space: nowrap;
        font-size: 13px;
        font-weight: 700;
    }

    .category-report-page .table td {
        font-size: 14px;
    }

    /* Table scrollbar */
    .category-report-page .table-responsive {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 #f1f5f9;
    }

    .category-report-page .table-responsive::-webkit-scrollbar {
        height: 9px;
        width: 9px;
    }

    .category-report-page .table-responsive::-webkit-scrollbar-track {
        background: #f1f5f9 !important;
    }

    .category-report-page .table-responsive::-webkit-scrollbar-thumb {
        background: #cbd5e1 !important;
        border-radius: 10px;
    }

    /* Print */
    @media print {
        .report-actions,
        .report-filters,
        .sidebar,
        .main-header,
        .main-footer,
        nav,
        .btn {
            display: none !important;
        }

        .category-report-page {
            padding: 0 !important;
        }

        .category-report-page .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        body {
            background: #fff !important;
        }

        .table {
            width: 100% !important;
        }
    }
</style>


@endsection
