@extends('layouts.adminlte')

@section('title', 'Issued Books')
@section('page_title', 'Issued Books')
@section('page_subtitle', 'Manage books issued to students and teachers.')

@push('styles')

<style>
    .librarian-issues-page { color: #263449; }

    .librarian-issues-page .issue-summary-card,
    .librarian-issues-page .issue-table-card {
        background: #fff !important;
        border: 1px solid #e5eaf1 !important;
        border-radius: 12px;
    }

    .librarian-issues-page .issue-summary-card { min-height: 112px; }
    .librarian-issues-page .issue-summary-card .card-body,
    .librarian-issues-page .issue-table-card .card-body { padding: 22px; }

    .librarian-issues-page .summary-label {
        color: #64748b !important;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .librarian-issues-page .summary-value {
        color: #172b4d !important;
        font-size: 27px;
        font-weight: 700;
        margin: 0;
    }

    .librarian-issues-page .table-responsive {
        background: #fff !important;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #aab4c2 #f1f5f9;
    }

    .librarian-issues-page .table-responsive::-webkit-scrollbar { height: 9px; }
    .librarian-issues-page .table-responsive::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 10px;
    }
    .librarian-issues-page .table-responsive::-webkit-scrollbar-thumb {
        background: #aab4c2;
        border-radius: 10px;
    }
    .librarian-issues-page .table-responsive::-webkit-scrollbar-thumb:hover {
        background: #8492a6;
    }

    .librarian-issues-page .issue-table {
        background: #fff !important;
        width: 100%;
        min-width: 1450px;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .librarian-issues-page .issue-table thead th {
        background: #f1f5f9 !important;
        color: #334155 !important;
        font-size: 13px;
        font-weight: 700;
        padding: 16px 12px;
        white-space: nowrap;
        border-bottom: 1px solid #dbe3ed;
    }

    .librarian-issues-page .issue-table tbody tr { background: #fff !important; }

    .librarian-issues-page .issue-table tbody td {
        background: #fff !important;
        color: #334155 !important;
        font-size: 14px;
        padding: 16px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #edf0f5;
    }

    .librarian-issues-page .issue-table th:nth-child(1),
    .librarian-issues-page .issue-table td:nth-child(1) { width: 65px; }

    .librarian-issues-page .issue-table th:nth-child(2),
    .librarian-issues-page .issue-table td:nth-child(2) { width: 190px; }

    .librarian-issues-page .issue-table th:nth-child(3),
    .librarian-issues-page .issue-table td:nth-child(3) { width: 220px; }

    .librarian-issues-page .issue-table th:nth-child(4),
    .librarian-issues-page .issue-table td:nth-child(4) { width: 160px; }

    .librarian-issues-page .issue-table th:nth-child(5),
    .librarian-issues-page .issue-table td:nth-child(5) { width: 130px; }

    .librarian-issues-page .issue-table th:nth-child(6),
    .librarian-issues-page .issue-table td:nth-child(6) { width: 210px; }

    .librarian-issues-page .issue-table th:nth-child(7),
    .librarian-issues-page .issue-table td:nth-child(7),
    .librarian-issues-page .issue-table th:nth-child(8),
    .librarian-issues-page .issue-table td:nth-child(8) { width: 125px; }

    .librarian-issues-page .issue-table th:nth-child(9),
    .librarian-issues-page .issue-table td:nth-child(9) { width: 105px; }

    .librarian-issues-page .issue-table th:nth-child(10),
    .librarian-issues-page .issue-table td:nth-child(10) { width: 190px; }

    .librarian-issues-page .issue-table td:nth-child(2),
    .librarian-issues-page .issue-table td:nth-child(3),
    .librarian-issues-page .issue-table td:nth-child(4) {
        white-space: normal;
        overflow-wrap: anywhere;
    }

    .librarian-issues-page .issue-table td:nth-child(5),
    .librarian-issues-page .issue-table td:nth-child(6),
    .librarian-issues-page .issue-table td:nth-child(7),
    .librarian-issues-page .issue-table td:nth-child(8) {
        overflow-wrap: anywhere;
    }

    .librarian-issues-page .issue-table td:nth-child(10) { white-space: nowrap; }

    .librarian-issues-page .empty-state-cell {
        background: #fff !important;
        color: #64748b !important;
        text-align: center;
        padding: 55px 15px !important;
    }

    .librarian-issues-page .empty-state-cell i {
        display: block;
        font-size: 35px;
        color: #94a3b8;
        margin-bottom: 12px;
    }

    .librarian-issues-page .empty-state-cell p {
        color: #64748b !important;
        font-size: 15px;
        margin: 0;
    }

    .librarian-issues-page .issue-actions {
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .librarian-issues-page .issue-actions .btn { min-width: 34px; }

    .librarian-issues-page .issue-add-button {
        font-size: 15px;
        font-weight: 600;
        padding: 11px 20px;
        border-radius: 7px;
    }

    .librarian-issues-page .badge {
        font-size: 12px;
        padding: 7px 10px;
    }

    @media (max-width: 767px) {
        .librarian-issues-page .issue-table-card .card-body { padding: 12px; }
        .librarian-issues-page .issue-summary-card .card-body { padding: 16px; }
    }
</style>
@endpush

@section('content')

<div class="container-fluid librarian-issues-page">

    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('librarian.books.create') }}"
           class="btn btn-primary issue-add-button">
            <i class="bi bi-plus-lg me-1"></i>
            Issue Book
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card issue-summary-card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="summary-label">Issued Books</div>
                    <h3 class="summary-value">{{ $issuedCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card issue-summary-card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="summary-label">Returned Books</div>
                    <h3 class="summary-value">{{ $returnedCount }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card issue-summary-card shadow-sm border-0 h-100">
                <div class="card-body">
                    <div class="summary-label">Pending Return</div>
                    <h3 class="summary-value">{{ $pendingCount }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Issued Books Table --}}
    <div class="card issue-table-card shadow-sm border-0">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle issue-table">

                    <thead>
                        <tr>
                            <th>S/No.</th>
                            <th>Name</th>
                            <th>Book Name</th>
                            <th>Book Author</th>
                            <th>Phone</th>
                            <th>Email</th>
                            <th>Issued Date</th>
                            <th>Return Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($issues as $issue)

                            @php
                                $borrowerName = $issue->student
                                    ? $issue->student->full_name
                                    : ($issue->teacher?->user?->name ?? 'N/A');

                                $phone = $issue->student
                                    ? $issue->student->guardian_phone
                                    : ($issue->teacher?->phone ?? 'N/A');

                                $email = $issue->student
                                    ? $issue->student->guardian_email
                                    : ($issue->teacher?->user?->email ?? 'N/A');

                                $status = $issue->status;

                                if ($status === 'issued' && $issue->due_date->lt(today())) {
                                    $status = 'overdue';
                                }
                            @endphp

                            <tr>
                                <td>{{ $issues->firstItem() + $loop->index }}</td>

                                <td class="fw-semibold">{{ $borrowerName }}</td>

                                <td>{{ $issue->book?->title ?? 'N/A' }}</td>

                                <td>{{ $issue->book?->author?->name ?? 'N/A' }}</td>

                                <td>{{ $phone ?: 'N/A' }}</td>

                                <td>{{ $email ?: 'N/A' }}</td>

                                <td>{{ $issue->issued_at?->format('d M Y') }}</td>

                                <td>{{ $issue->due_date?->format('d M Y') }}</td>

                                <td>
                                    @if($status === 'returned')
                                        <span class="badge bg-success">Returned</span>
                                    @elseif($status === 'overdue')
                                        <span class="badge bg-danger">Overdue</span>
                                    @elseif($status === 'lost')
                                        <span class="badge bg-dark">Lost</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Issued</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="issue-actions">

                                        {{-- View Issue --}}
                                        <a href="{{ route('librarian.books.show', $issue) }}"
                                           class="btn btn-sm btn-outline-primary"
                                           title="View Issue">
                                            <i class="bi bi-eye"></i>
                                        </a>

                                        @if($issue->status === 'issued')

                                            {{-- Return Book --}}
                                            <form action="{{ route('librarian.books.return', $issue) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Confirm that this book has been returned?');">
                                                @csrf

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-success"
                                                        title="Return Book">
                                                    <i class="bi bi-check-circle"></i>
                                                </button>
                                            </form>

                                            {{-- Edit Issue --}}
                                            <a href="{{ route('librarian.books.edit', $issue) }}"
                                               class="btn btn-sm btn-outline-secondary"
                                               title="Edit Issue">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            {{-- Delete Issue --}}
                                            <form action="{{ route('librarian.books.destroy', $issue) }}"
                                                  method="POST"
                                                  class="d-inline"
                                                  onsubmit="return confirm('Are you sure you want to delete this book issue? This action cannot be undone.');">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Delete Issue">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="10" class="empty-state-cell">
                                    <i class="bi bi-journal-bookmark"></i>
                                    <p>No book issue records found.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $issues->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
