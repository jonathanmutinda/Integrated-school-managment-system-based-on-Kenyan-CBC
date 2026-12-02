@extends('layouts.adminlte')

@section('title', 'Returned Books Report')
@section('page_title', 'Returned Books Report')
@section('page_subtitle', 'Track books returned by students and teachers.')

@push('styles')

@php
    $reportRoutePrefix = auth()->user()->role === 'admin'
        ? 'admin.reports.'
        : 'librarian.reports.';
@endphp
<style>
    .returned-report { color: #1e293b; }

    .returned-report .report-card,
    .returned-report .filter-panel,
    .returned-report .table-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 20px;
    }

    .returned-report .report-card h6 {
        color: #475569;
        font-size: 13px;
        font-weight: 700;
    }

    .returned-report .report-card h3 {
        color: #0f172a;
        font-size: 25px;
        font-weight: 700;
        margin: 0;
    }

    .returned-report label {
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .returned-report .form-control {
        min-height: 40px;
        background: #fff;
        color: #1e293b;
        border: 1px solid #cbd5e1;
    }

    .returned-report .table {
        width: 100%;
        margin-bottom: 0;
        color: #1e293b;
        font-size: 15px;
        white-space: nowrap;
    }

    .returned-report .table thead th {
        background: #e2e8f0 !important;
        color: #0f172a !important;
        font-weight: 800;
        padding: 16px 12px;
        border-color: #cbd5e1;
    }

    .returned-report .table tbody td {
        background: #fff !important;
        color: #1e293b !important;
        font-weight: 500;
        padding: 15px 12px;
        line-height: 1.5;
        border-color: #cbd5e1;
    }

    .returned-report .table tbody td:nth-child(3),
    .returned-report .table tbody td:nth-child(4) {
        color: #0f172a !important;
        font-weight: 700;
    }

    .returned-report .text-muted { color: #475569 !important; }

    .returned-report .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 800;
        background: #dcfce7;
        color: #166534;
    }

    .returned-report .btn-primary {
        background: #2563eb;
        border-color: #2563eb;
    }

    .returned-report .table-responsive {
        scrollbar-color: #cbd5e1 #f1f5f9;
        scrollbar-width: thin;
    }

    .returned-report .print-header,
    .returned-report .print-footer {
        display: none;
    }

    .returned-report .print-header {
        text-align: center;
        border-bottom: 2px solid #1e40af;
        padding-bottom: 12px;
        margin-bottom: 15px;
    }

    .returned-report .print-school-name {
        font-size: 22px;
        font-weight: bold;
        color: #1e3a8a;
        margin-bottom: 5px;
    }

    .returned-report .print-contact {
        font-size: 11px;
        color: #475569;
    }

    .returned-report .print-title {
        font-size: 17px;
        font-weight: bold;
        color: #1e3a8a;
        margin-top: 12px;
    }

    .returned-report .print-meta {
        margin-top: 8px;
        font-size: 10px;
        color: #334155;
    }

    .returned-report .print-footer {
        margin-top: 20px;
        border-top: 1px solid #cbd5e1;
        padding-top: 8px;
        font-size: 9px;
        color: #64748b;
    }

    @media print {
        @page {
            size: A4 landscape;
            margin: 15mm;
        }

        body { background: #fff !important; }

        .returned-report .no-print,
        .main-sidebar,
        .main-header,
        .app-header,
        .main-footer,
        .app-footer,
        nav,
        .pagination {
            display: none !important;
        }

        .returned-report .report-card,
        .returned-report .filter-panel {
            display: none !important;
        }

        .returned-report .table-panel {
            border: none;
            padding: 0;
            margin: 0;
        }

        .returned-report .table {
            font-size: 9px;
            white-space: normal;
        }

        .returned-report .table thead th {
            background: #1e3a8a !important;
            color: #fff !important;
            padding: 8px 6px;
        }

        .returned-report .table tbody td {
            color: #1e293b !important;
            padding: 7px 6px;
        }

        .returned-report .status-badge {
            font-size: 9px;
            padding: 3px 6px;
        }

        .returned-report .print-header,
        .returned-report .print-footer {
            display: block !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid returned-report">

    {{-- Print school header --}}
    <div class="print-header">
        <div class="print-school-name">
            {{ $school?->name ?? 'School Name' }}
        </div>

        <div class="print-contact">
            {{ $school?->address ?? '' }}

            @if($school?->phone)
                | Phone: {{ $school->phone }}
            @endif

            @if($school?->email)
                | Email: {{ $school->email }}
            @endif
        </div>

        <div class="print-title">LIBRARY RETURNED BOOKS REPORT</div>

        <div class="print-meta">
            Generated: {{ now()->format('d M Y, h:i A') }}
            &nbsp; | &nbsp;
            Total Records: {{ $issues->total() }}
        </div>
    </div>

    {{-- Screen heading --}}
    <div class="d-flex justify-content-between align-items-start flex-wrap gap-3 mb-4 no-print">
        <div>
            <h4 class="fw-bold mb-1">{{ $school->name ?? 'School Name' }}</h4>
            <div class="text-muted small">Library Management Department</div>
            <div class="text-muted small">Returned Books Report</div>
            <div class="text-muted small">
                Generated: {{ now()->format('d M Y, h:i A') }}
            </div>
        </div>

        <button type="button" onclick="window.print()" class="btn btn-outline-secondary">
            <i class="bi bi-printer me-1"></i> Print Report
        </button>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4 no-print">
        <div class="col-md-4">
            <div class="report-card">
                <h6>Total Returned Books</h6>
                <h3>{{ number_format($totalReturned) }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-card">
                <h6>Student Returns</h6>
                <h3>{{ number_format($studentReturns) }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-card">
                <h6>Teacher Returns</h6>
                <h3>{{ number_format($teacherReturns) }}</h3>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="filter-panel no-print">
        <form method="GET" action="{{ route($reportRoutePrefix . 'returned') }}">
            <div class="row g-3 align-items-end">
                <div class="col-lg-4">
                    <label for="search">Search Books or Borrowers</label>
                    <input type="text" name="search" id="search"
                           class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Book title, admission number or name">
                </div>

                <div class="col-lg-3">
                    <label for="from_date">Return Date From</label>
                    <input type="date" name="from_date" id="from_date"
                           class="form-control" value="{{ request('from_date') }}">
                </div>

                <div class="col-lg-3">
                    <label for="to_date">Return Date To</label>
                    <input type="date" name="to_date" id="to_date"
                           class="form-control" value="{{ request('to_date') }}">
                </div>

                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i> Search
                    </button>

                    <a href="{{ route('librarian.reports.returned') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Returned books table --}}
    <div class="table-panel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 no-print">
            <h5 class="fw-bold mb-0">Returned Books Register</h5>
            <span class="text-muted small">
                {{ $issues->total() }} records found
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Member Number</th>
                        <th>Borrower Name</th>
                        <th>Book Title</th>
                        <th>Issue Date</th>
                        <th>Due Date</th>
                        <th>Return Date</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($issues as $issue)
                        @php
                            $borrowerName = $issue->student
                                ? trim(implode(' ', array_filter([
                                    $issue->student->first_name,
                                    $issue->student->middle_name,
                                    $issue->student->last_name,
                                ])))
                                : ($issue->teacher?->user?->name ?? '—');
                        @endphp

                        <tr>
                            <td>{{ $issues->firstItem() + $loop->index }}</td>

                            <td>
                                {{ $issue->student?->admission_number
                                    ?? $issue->teacher?->employee_number
                                    ?? '—' }}
                            </td>

                            <td>{{ $borrowerName }}</td>
                            <td>{{ $issue->book?->title ?? '—' }}</td>

                            <td>{{ $issue->issued_at?->format('d M Y') ?? '—' }}</td>
                            <td>{{ $issue->due_date?->format('d M Y') ?? '—' }}</td>
                            <td>{{ $issue->returned_at?->format('d M Y') ?? '—' }}</td>

                            <td>
                                <span class="status-badge">Returned</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                No returned books found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-3 no-print">
            <div class="text-muted small">
                Showing {{ $issues->firstItem() ?? 0 }}
                to {{ $issues->lastItem() ?? 0 }}
                of {{ $issues->total() }} records
            </div>

            {{ $issues->links() }}
        </div>
    </div>

    {{-- Print footer --}}
    <div class="print-footer">
        {{ $school?->name ?? 'School Name' }} |
        Library Returned Books Report |
        Generated {{ now()->format('d M Y') }}
    </div>

</div>
@endsection