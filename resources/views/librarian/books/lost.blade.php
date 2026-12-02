@extends('layouts.adminlte')

@section('title', 'Lost Books')
@section('page_title', 'Lost Books')
@section('page_subtitle', 'Track books reported lost by students and teachers.')

@push('styles')
<style>
    .librarian-lost-page {
        color: #263449;
    }

    /* Summary cards */
    .librarian-lost-page .lost-summary-card {
        background: #fff !important;
        border: 1px solid #e5eaf1 !important;
        border-radius: 12px;
        min-height: 112px;
    }

    .librarian-lost-page .lost-summary-card .card-body {
        padding: 22px;
    }

    .librarian-lost-page .summary-label {
        color: #64748b !important;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .librarian-lost-page .summary-value {
        color: #172b4d !important;
        font-size: 27px;
        font-weight: 700;
        margin: 0;
    }

    /* Table card */
    .librarian-lost-page .lost-table-card {
        background: #fff !important;
        border: 1px solid #e5eaf1 !important;
        border-radius: 12px;
    }

    .librarian-lost-page .lost-table-card .card-body {
        background: #fff !important;
        padding: 22px;
    }

    /* Search */
    .librarian-lost-page .search-label {
        color: #334155 !important;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .librarian-lost-page .form-control {
        background-color: #fff !important;
        color: #334155 !important;
        border: 1px solid #cbd5e1;
        min-height: 42px;
        box-shadow: none !important;
    }

    .librarian-lost-page .form-control:focus {
        border-color: #86b7fe;
    }

    .librarian-lost-page .lost-search-button {
        min-height: 42px;
        font-weight: 600;
        padding: 8px 20px;
    }

    /* Table wrapper and scrollbar */
    .librarian-lost-page .table-responsive {
        background: #fff !important;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #aab4c2 #f1f5f9;
    }

    .librarian-lost-page .table-responsive::-webkit-scrollbar {
        height: 9px;
    }

    .librarian-lost-page .table-responsive::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }

    .librarian-lost-page .table-responsive::-webkit-scrollbar-thumb {
        background: #aab4c2;
        border-radius: 10px;
    }

    .librarian-lost-page .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #8492a6;
    }

    /* Main table */
    .librarian-lost-page .lost-table {
        background: #fff !important;
        width: 100%;
        min-width: 1550px;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .librarian-lost-page .lost-table thead th {
        background: #f1f5f9 !important;
        color: #334155 !important;
        font-size: 13px;
        font-weight: 700;
        padding: 16px 12px;
        white-space: nowrap;
        border-bottom: 1px solid #dbe3ed;
    }

    .librarian-lost-page .lost-table tbody tr {
        background: #fff !important;
    }

    .librarian-lost-page .lost-table tbody td {
        background: #fff !important;
        color: #334155 !important;
        font-size: 14px;
        padding: 16px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #edf0f5;
    }

    /* Column widths */
    .librarian-lost-page .lost-table th:nth-child(1),
    .librarian-lost-page .lost-table td:nth-child(1) {
        width: 65px;
    }

    .librarian-lost-page .lost-table th:nth-child(2),
    .librarian-lost-page .lost-table td:nth-child(2) {
        width: 220px;
    }

    .librarian-lost-page .lost-table th:nth-child(3),
    .librarian-lost-page .lost-table td:nth-child(3) {
        width: 160px;
    }

    .librarian-lost-page .lost-table th:nth-child(4),
    .librarian-lost-page .lost-table td:nth-child(4) {
        width: 190px;
    }

    .librarian-lost-page .lost-table th:nth-child(5),
    .librarian-lost-page .lost-table td:nth-child(5) {
        width: 170px;
    }

    .librarian-lost-page .lost-table th:nth-child(6),
    .librarian-lost-page .lost-table td:nth-child(6) {
        width: 135px;
    }

    .librarian-lost-page .lost-table th:nth-child(7),
    .librarian-lost-page .lost-table td:nth-child(7),
    .librarian-lost-page .lost-table th:nth-child(8),
    .librarian-lost-page .lost-table td:nth-child(8),
    .librarian-lost-page .lost-table th:nth-child(9),
    .librarian-lost-page .lost-table td:nth-child(9) {
        width: 130px;
    }

    .librarian-lost-page .lost-table th:nth-child(10),
    .librarian-lost-page .lost-table td:nth-child(10) {
        width: 105px;
    }

    .librarian-lost-page .lost-table th:nth-child(11),
    .librarian-lost-page .lost-table td:nth-child(11) {
        width: 100px;
    }

    /* Allow long text to wrap */
    .librarian-lost-page .lost-table td:nth-child(2),
    .librarian-lost-page .lost-table td:nth-child(3),
    .librarian-lost-page .lost-table td:nth-child(4),
    .librarian-lost-page .lost-table td:nth-child(5),
    .librarian-lost-page .lost-table td:nth-child(6) {
        white-space: normal;
        overflow-wrap: anywhere;
    }

    /* Keep dates and action readable */
    .librarian-lost-page .lost-table td:nth-child(7),
    .librarian-lost-page .lost-table td:nth-child(8),
    .librarian-lost-page .lost-table td:nth-child(9),
    .librarian-lost-page .lost-table td:nth-child(10),
    .librarian-lost-page .lost-table td:nth-child(11) {
        white-space: nowrap;
    }

    /* Status */
    .librarian-lost-page .badge {
        font-size: 12px;
        padding: 7px 10px;
    }

    /* Empty state */
    .librarian-lost-page .empty-state-cell {
        background: #fff !important;
        color: #64748b !important;
        text-align: center;
        padding: 55px 15px !important;
    }

    .librarian-lost-page .empty-state-cell i {
        display: block;
        font-size: 35px;
        color: #94a3b8;
        margin-bottom: 12px;
    }

    .librarian-lost-page .empty-state-cell p {
        color: #64748b !important;
        font-size: 15px;
        margin: 0;
    }

    @media (max-width: 767px) {
        .librarian-lost-page .lost-table-card .card-body {
            padding: 12px;
        }

        .librarian-lost-page .lost-summary-card .card-body {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid librarian-lost-page">

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card lost-summary-card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="summary-label">Total Lost Records</div>
                    <h3 class="summary-value">{{ $lostCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card lost-summary-card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="summary-label">Lost Copies</div>
                    <h3 class="summary-value">{{ $lostCopiesCount }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Lost Books Table --}}
    <div class="card lost-table-card shadow-sm border-0">

        <div class="card-body">

            {{-- Search --}}
            <form action="{{ route('librarian.books.lost') }}"
                  method="GET"
                  class="row g-3 align-items-end mb-4">

                <div class="col-md-7">
                    <label for="search" class="search-label">
                        Search Lost Books
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Search book, author, borrower, admission or employee number..."
                    >
                </div>

                <div class="col-md-3">
                    <button type="submit"
                            class="btn btn-primary lost-search-button w-100">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>
                </div>

                <div class="col-md-2">
                    <a href="{{ route('librarian.books.lost') }}"
                       class="btn btn-outline-secondary lost-search-button w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                </div>

            </form>

            {{-- Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle lost-table">

                    <thead>
                        <tr>
                            <th>S/No.</th>
                            <th>Book Name</th>
                            <th>Author</th>
                            <th>Borrower</th>
                            <th>Adm. / Emp. No.</th>
                            <th>Phone</th>
                            <th>Issued Date</th>
                            <th>Due Date</th>
                            <th>Reported Lost</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($lostBooks as $issue)

                            @php
                                $borrowerName = $issue->student
                                    ? $issue->student->full_name
                                    : ($issue->teacher?->user?->name ?? 'N/A');

                                $borrowerNumber = $issue->student
                                    ? $issue->student->admission_number
                                    : ($issue->teacher?->employee_number ?? 'N/A');

                                $phone = $issue->student
                                    ? $issue->student->guardian_phone
                                    : ($issue->teacher?->phone ?? 'N/A');
                            @endphp

                            <tr>
                                <td>
                                    {{ $lostBooks->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $issue->book?->title ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $issue->book?->author?->name ?? 'N/A' }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $borrowerName }}
                                </td>

                                <td>
                                    {{ $borrowerNumber ?: 'N/A' }}
                                </td>

                                <td>
                                    {{ $phone ?: 'N/A' }}
                                </td>

                                <td>
                                    {{ $issue->issued_at?->format('d M Y') ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $issue->due_date?->format('d M Y') ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $issue->lost_at?->format('d M Y') ?? 'N/A' }}
                                </td>

                                <td>
                                    <span class="badge bg-danger">
                                        Lost
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('librarian.books.show', $issue) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View Issue">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="11" class="empty-state-cell">
                                    <i class="bi bi-journal-x"></i>
                                    <p>No lost-book records found.</p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mt-3 gap-2">

                <div class="text-muted small fw-semibold">
                    Showing {{ $lostBooks->firstItem() ?? 0 }}
                    to {{ $lostBooks->lastItem() ?? 0 }}
                    of {{ $lostBooks->total() }} lost records
                </div>

                <div>
                    {{ $lostBooks->links() }}
                </div>

            </div>

        </div>
    </div>

</div>

@endsection
