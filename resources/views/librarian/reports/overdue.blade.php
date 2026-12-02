@extends('layouts.adminlte')

@section('title', 'Overdue Books Report')
@section('page_title', 'Overdue Books Report')
@section('page_subtitle', 'Monitor books that have passed their return due dates.')

@push('styles')

@php
    $reportRoutePrefix = auth()->user()->role === 'admin'
        ? 'admin.reports.'
        : 'librarian.reports.';
@endphp
<style>
    .overdue-report { color: #1e293b; }

    .overdue-report .report-card,
    .overdue-report .filter-panel,
    .overdue-report .table-panel {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
        margin-bottom: 20px;
    }

    .overdue-report .report-card h6 {
        color: #475569;
        font-size: 13px;
        font-weight: 700;
    }

    .overdue-report .report-card h3 {
        color: #0f172a;
        font-size: 25px;
        font-weight: 700;
        margin: 0;
    }

    .overdue-report label {
        color: #0f172a;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .overdue-report .form-control {
        min-height: 40px;
        background: #fff;
        color: #1e293b;
        border: 1px solid #cbd5e1;
    }

    .overdue-report .table {
        width: 100%;
        margin-bottom: 0;
        color: #1e293b;
        font-size: 15px;
        white-space: nowrap;
    }

    .overdue-report .table thead th {
        background: #e2e8f0 !important;
        color: #0f172a !important;
        font-weight: 800;
        padding: 16px 12px;
        border-color: #cbd5e1;
    }

    .overdue-report .table tbody td {
        background: #fff !important;
        color: #1e293b !important;
        font-weight: 500;
        padding: 15px 12px;
        line-height: 1.5;
        border-color: #cbd5e1;
    }

    .overdue-report .table tbody td:nth-child(3),
    .overdue-report .table tbody td:nth-child(4) {
        color: #0f172a !important;
        font-weight: 700;
    }

    .overdue-report .text-muted { color: #475569 !important; }

    .overdue-report .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        font-weight: 800;
        background: #fee2e2;
        color: #991b1b;
    }

    .overdue-report .btn-primary {
        background: #2563eb;
        border-color: #2563eb;
    }

    .overdue-report .table-responsive {
        scrollbar-color: #cbd5e1 #f1f5f9;
        scrollbar-width: thin;
    }

    .overdue-report .print-header,
    .overdue-report .print-footer {
        display: none;
    }

    .overdue-report .print-header {
        text-align: center;
        border-bottom: 2px solid #1e40af;
        padding-bottom: 12px;
        margin-bottom: 15px;
    }

    .overdue-report .print-school-name {
        font-size: 22px;
        font-weight: bold;
        color: #1e3a8a;
        margin-bottom: 5px;
    }

    .overdue-report .print-contact {
        font-size: 11px;
        color: #475569;
    }

    .overdue-report .print-title {
        font-size: 17px;
        font-weight: bold;
        color: #1e3a8a;
        margin-top: 12px;
    }

    .overdue-report .print-meta {
        margin-top: 8px;
        font-size: 10px;
        color: #334155;
    }

    .overdue-report .print-footer {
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

        .overdue-report .no-print,
        .main-sidebar,
        .main-header,
        .app-header,
        .main-footer,
        .app-footer,
        nav,
        .pagination {
            display: none !important;
        }

        .overdue-report .report-card,
        .overdue-report .filter-panel {
            display: none !important;
        }

        .overdue-report .table-panel {
            border: none;
            padding: 0;
            margin: 0;
        }

        .overdue-report .table {
            font-size: 9px;
            white-space: normal;
        }

        .overdue-report .table thead th {
            background: #1e3a8a !important;
            color: #fff !important;
            padding: 8px 6px;
        }

        .overdue-report .table tbody td {
            color: #1e293b !important;
            padding: 7px 6px;
        }

        .overdue-report .status-badge {
            font-size: 9px;
            padding: 3px 6px;
        }

        .overdue-report .print-header,
        .overdue-report .print-footer {
            display: block !important;
        }
    }
</style>
@endpush

@section('content')
<div class="container-fluid overdue-report">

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

        <div class="print-title">LIBRARY OVERDUE BOOKS REPORT</div>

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
            <div class="text-muted small">Overdue Books Report</div>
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
                <h6>Total Overdue Books</h6>
                <h3 class="text-danger">{{ number_format($totalOverdue) }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-card">
                <h6>Student Overdue Books</h6>
                <h3>{{ number_format($studentOverdue) }}</h3>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-card">
                <h6>Teacher Overdue Books</h6>
                <h3>{{ number_format($teacherOverdue) }}</h3>
            </div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="filter-panel no-print">
        <form method="GET" action="{{ route($reportRoutePrefix . 'overdue') }}">
            <div class="row g-3 align-items-end">
                <div class="col-lg-4">
                    <label for="search">Search Books or Borrowers</label>
                    <input type="text" name="search" id="search"
                           class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Book title, admission number or name">
                </div>

                <div class="col-lg-3">
                    <label for="from_date">Issue Date From</label>
                    <input type="date" name="from_date" id="from_date"
                           class="form-control" value="{{ request('from_date') }}">
                </div>

                <div class="col-lg-3">
                    <label for="to_date">Issue Date To</label>
                    <input type="date" name="to_date" id="to_date"
                           class="form-control" value="{{ request('to_date') }}">
                </div>

                <div class="col-lg-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i> Search
                    </button>

                    <a href="{{ route('librarian.reports.overdue') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>

    {{-- Overdue books table --}}
    <div class="table-panel">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3 no-print">
            <h5 class="fw-bold mb-0">Overdue Books Register</h5>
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
                        <th>Days Overdue</th>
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

                            $daysOverdue = $issue->due_date
                                ? (int) $issue->due_date->diffInDays(today())
                                : 0;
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

                            <td class="fw-bold text-danger">
                                {{ $daysOverdue }}
                            </td>

                            <td>
                                <span class="status-badge">Overdue</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5">
                                No overdue books found.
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
        Library Overdue Books Report |
        Generated {{ now()->format('d M Y') }}
    </div>

</div>
@endsection