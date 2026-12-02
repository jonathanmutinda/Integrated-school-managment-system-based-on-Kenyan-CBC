
@extends('layouts.adminlte')

@section('title', 'Returned Books')
@section('page_title', 'Returned Books')
@section('page_subtitle', 'View books successfully returned to the library.')

@push('styles')
<style>
    .librarian-returned-page { color: #263449; }

    .librarian-returned-page .summary-card,
    .librarian-returned-page .table-card {
        background: #fff !important;
        border: 1px solid #e5eaf1 !important;
        border-radius: 12px;
    }

    .librarian-returned-page .summary-card { min-height: 110px; }

    .librarian-returned-page .card-body { padding: 22px; }

    .librarian-returned-page .summary-label {
        color: #64748b !important;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .librarian-returned-page .summary-value {
        color: #172b4d !important;
        font-size: 27px;
        font-weight: 700;
        margin: 0;
    }

    .librarian-returned-page .table-responsive {
        background: #fff !important;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #aab4c2 #f1f5f9;
    }

    .librarian-returned-page .table-responsive::-webkit-scrollbar {
        height: 9px;
    }

    .librarian-returned-page .table-responsive::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }

    .librarian-returned-page .table-responsive::-webkit-scrollbar-thumb {
        background: #aab4c2;
        border-radius: 10px;
    }

    .librarian-returned-page .returned-table {
        width: 100%;
        min-width: 1250px;
        table-layout: fixed;
        margin-bottom: 0;
        background: #fff !important;
    }

    .librarian-returned-page .returned-table thead th {
        background: #f1f5f9 !important;
        color: #334155 !important;
        font-size: 13px;
        font-weight: 700;
        padding: 15px 12px;
        white-space: nowrap;
        border-bottom: 1px solid #dbe3ed;
    }

    .librarian-returned-page .returned-table tbody td {
        background: #fff !important;
        color: #334155 !important;
        font-size: 14px;
        padding: 15px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #edf0f5;
    }

    .librarian-returned-page .returned-table th:nth-child(1),
    .librarian-returned-page .returned-table td:nth-child(1) { width: 65px; }

    .librarian-returned-page .returned-table th:nth-child(2),
    .librarian-returned-page .returned-table td:nth-child(2) { width: 180px; }

    .librarian-returned-page .returned-table th:nth-child(3),
    .librarian-returned-page .returned-table td:nth-child(3) { width: 210px; }

    .librarian-returned-page .returned-table th:nth-child(4),
    .librarian-returned-page .returned-table td:nth-child(4) { width: 150px; }

    .librarian-returned-page .returned-table th:nth-child(5),
    .librarian-returned-page .returned-table td:nth-child(5) { width: 155px; }

    .librarian-returned-page .returned-table th:nth-child(6),
    .librarian-returned-page .returned-table td:nth-child(6) { width: 135px; }

    .librarian-returned-page .returned-table th:nth-child(7),
    .librarian-returned-page .returned-table td:nth-child(7) { width: 135px; }

    .librarian-returned-page .returned-table th:nth-child(8),
    .librarian-returned-page .returned-table td:nth-child(8) { width: 115px; }

    .librarian-returned-page .returned-table td:nth-child(2),
    .librarian-returned-page .returned-table td:nth-child(3),
    .librarian-returned-page .returned-table td:nth-child(4) {
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .librarian-returned-page .empty-state {
        text-align: center;
        padding: 55px 15px !important;
        color: #64748b !important;
    }

    .librarian-returned-page .empty-state i {
        display: block;
        font-size: 35px;
        color: #94a3b8;
        margin-bottom: 12px;
    }

    .librarian-returned-page .empty-state p {
        margin: 0;
        font-size: 15px;
    }

    .librarian-returned-page .search-label {
        color: #334155;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .librarian-returned-page .form-control {
        min-height: 42px;
        background: #fff !important;
        color: #334155 !important;
        border: 1px solid #ced4da;
    }

    @media (max-width: 767px) {
        .librarian-returned-page .card-body { padding: 14px; }
    }
</style>
@endpush

@section('content')

<div class="container-fluid librarian-returned-page">

    {{-- Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card summary-card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="summary-label">Total Returned Records</div>
                    <h3 class="summary-value">{{ $returnedCount }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Returned Books Table --}}
    <div class="card table-card shadow-sm border-0">
        <div class="card-body">

            {{-- Search --}}
            <form method="GET"
                  action="{{ route('librarian.books.returned') }}"
                  class="row g-3 align-items-end mb-4">

                <div class="col-md-6">
                    <label for="search" class="search-label">Search Returned Books</label>
                    <input type="text"
                           name="search"
                           id="search"
                           class="form-control"
                           value="{{ request('search') }}"
                           placeholder="Search book, borrower or admission number...">
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-search me-1"></i>
                        Search
                    </button>
                </div>

                <div class="col-md-3">
                    <a href="{{ route('librarian.books.returned') }}"
                       class="btn btn-outline-secondary w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle returned-table">

                    <thead>
                        <tr>
                            <th>S/No.</th>
                            <th>Borrower Name</th>
                            <th>Book Name</th>
                            <th>Author</th>
                            <th>Adm. / Emp. No.</th>
                            <th>Issued Date</th>
                            <th>Due Date</th>
                            <th>Returned</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($returnedBooks as $issue)

                            @php
                                $borrowerName = $issue->student
                                    ? $issue->student->full_name
                                    : ($issue->teacher?->user?->name ?? 'N/A');

                                $borrowerNumber = $issue->student
                                    ? $issue->student->admission_number
                                    : ($issue->teacher?->employee_number ?? 'N/A');
                            @endphp

                            <tr>
                                <td>{{ $returnedBooks->firstItem() + $loop->index }}</td>

                                <td class="fw-semibold">{{ $borrowerName }}</td>

                                <td>{{ $issue->book?->title ?? 'N/A' }}</td>

                                <td>{{ $issue->book?->author?->name ?? 'N/A' }}</td>

                                <td>{{ $borrowerNumber ?: 'N/A' }}</td>

                                <td>{{ $issue->issued_at?->format('d M Y') }}</td>

                                <td>{{ $issue->due_date?->format('d M Y') }}</td>

                                <td>
                                    <span class="badge bg-success">
                                        {{ $issue->returned_at?->format('d M Y') ?? 'N/A' }}
                                    </span>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="8" class="empty-state">
                                    <i class="bi bi-journal-check"></i>
                                    <p>No returned books found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-between align-items-center flex-wrap mt-3">
                <div class="text-muted small">
                    Showing {{ $returnedBooks->firstItem() ?? 0 }}
                    to {{ $returnedBooks->lastItem() ?? 0 }}
                    of {{ $returnedBooks->total() }} returned records
                </div>

                {{ $returnedBooks->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
