@extends('accountant.layouts.app')

@section('title', 'Accounts Receivable')
@section('page-title', 'Accounts Receivable')

@section('content')

<style>
    .receivable-page {
        color: #334155;
    }

    .receivable-card {
        background: #ffffff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    }

    .receivable-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .receivable-value {
        color: #0f172a;
        font-size: 23px;
        font-weight: 700;
    }

    .receivable-filter {
        background: #ffffff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 20px;
    }

    .receivable-filter label {
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .receivable-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 13px 10px;
    }

    .receivable-table td {
        padding: 12px 10px;
        font-size: 13px;
        vertical-align: middle;
    }

    .receivable-table tfoot td {
        background: #f8fafc;
        font-weight: 700;
        border-top: 2px solid #dbe3ed;
    }

    .receivable-balance {
        color: #b45309;
        font-weight: 700;
    }

    .receivable-paid {
        color: #15803d;
        font-weight: 600;
    }

    .receivable-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .receivable-status.outstanding {
        background: #fef3c7;
        color: #92400e;
    }

    .receivable-status.cleared {
        background: #dcfce7;
        color: #166534;
    }

    @media print {
        .receivable-no-print,
        .main-sidebar,
        .main-header,
        .app-header,
        .app-sidebar,
        .btn {
            display: none !important;
        }

        .receivable-card,
        .receivable-filter {
            box-shadow: none;
            border: 1px solid #ddd;
        }

        body {
            background: #ffffff !important;
        }
    }
</style>

<div class="receivable-page">

    {{-- Page heading --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Accounts Receivable</h4>
            <p class="text-muted mb-0">
                Track outstanding school fees owed by students.
            </p>
        </div>

        <button type="button"
                onclick="window.print()"
                class="btn btn-primary receivable-no-print">
            <i class="bi bi-printer me-1"></i>
            Print Report
        </button>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="receivable-card">
                <div class="receivable-label">Students with Fee Assignments</div>
                <div class="receivable-value">
                    {{ number_format($studentCount) }}
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="receivable-card">
                <div class="receivable-label">Total Fees Assigned</div>
                <div class="receivable-value">
                    KES {{ number_format($totalAssigned, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="receivable-card">
                <div class="receivable-label">Total Paid</div>
                <div class="receivable-value receivable-paid">
                    KES {{ number_format($totalPaid, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="receivable-card">
                <div class="receivable-label">Outstanding Fees</div>
                <div class="receivable-value receivable-balance">
                    KES {{ number_format($totalOutstanding, 2) }}
                </div>
            </div>
        </div>

    </div>

    {{-- Search --}}
    <div class="receivable-filter receivable-no-print">
        <form method="GET"
              action="{{ route('accountant.statements.receivable') }}">

            <div class="row g-3 align-items-end">

                <div class="col-md-9">
                    <label for="search">Search Student</label>
                    <input type="text"
                           name="search"
                           id="search"
                           class="form-control"
                           value="{{ $search }}"
                           placeholder="Search by admission number or student name">
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>

                    <a href="{{ route('accountant.statements.receivable') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Receivables table --}}
    <div class="receivable-card">

        <div class="mb-3">
            <h5 class="fw-bold mb-1">Student Fee Balances</h5>
            <p class="text-muted small mb-0">
                Fee assignments and outstanding balances for this school.
            </p>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover receivable-table mb-0">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Admission No.</th>
                        <th>Student Name</th>
                        <th>Grade</th>
                        <th>Academic Year</th>
                        <th>Term</th>
                        <th class="text-end">Assigned (KES)</th>
                        <th class="text-end">Paid (KES)</th>
                        <th class="text-end">Balance (KES)</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($assignments as $index => $assignment)

                        @php
                            $assigned = (float) $assignment->total_amount;
                            $balance = (float) $assignment->balance_amount;
                            $paid = $assigned - $balance;
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td class="fw-semibold">
                                {{ $assignment->admission_number }}
                            </td>

                            <td>
                                {{ $assignment->first_name }}
                                {{ $assignment->middle_name }}
                                {{ $assignment->last_name }}
                            </td>

                            <td>
                                {{ $assignment->grade ?? '-' }}
                                @if($assignment->stream)
                                    - {{ $assignment->stream }}
                                @endif
                            </td>

                            <td>{{ $assignment->academic_year }}</td>

                            <td>{{ $assignment->term }}</td>

                            <td class="text-end">
                                {{ number_format($assigned, 2) }}
                            </td>

                            <td class="text-end receivable-paid">
                                {{ number_format($paid, 2) }}
                            </td>

                            <td class="text-end receivable-balance">
                                {{ number_format($balance, 2) }}
                            </td>

                            <td>
                                @if($balance > 0)
                                    <span class="receivable-status outstanding">
                                        Outstanding
                                    </span>
                                @else
                                    <span class="receivable-status cleared">
                                        Cleared
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="10" class="text-center text-muted py-4">
                                No fee assignment records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="6">TOTAL</td>

                        <td class="text-end">
                            {{ number_format($totalAssigned, 2) }}
                        </td>

                        <td class="text-end">
                            {{ number_format($totalPaid, 2) }}
                        </td>

                        <td class="text-end">
                            {{ number_format($totalOutstanding, 2) }}
                        </td>

                        <td></td>
                    </tr>
                </tfoot>

            </table>
        </div>

        <div class="mt-3 text-muted small">
            Showing {{ $assignments->count() }} fee assignment record(s).
        </div>

    </div>

</div>

@endsection
