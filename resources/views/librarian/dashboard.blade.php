
@extends('layouts.adminlte')

@section('title', 'Librarian Dashboard')
@section('page_title', 'Librarian Dashboard')
@section('page_subtitle', 'Monitor library activities, borrowing records and book inventory.')

@push('styles')
<style>
    .librarian-dashboard {
        color: #1e293b;
    }

    /* Welcome banner */
    .librarian-dashboard .dashboard-welcome {
        background: linear-gradient(115deg, #123b70, #2563a6);
        color: #fff;
        border: 0;
        border-radius: 14px;
        overflow: hidden;
    }

    .librarian-dashboard .dashboard-welcome p {
        color: rgba(255,255,255,.82);
    }

    .librarian-dashboard .welcome-icon {
        width: 64px;
        height: 64px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 16px;
        background: rgba(255,255,255,.15);
        color: #fff;
        font-size: 30px;
    }

    /* Statistics cards */
    .librarian-dashboard .stat-card {
        display: block;
        width: 100%;
        height: 100%;
        min-height: 95px;
        box-sizing: border-box;
        padding: 14px;
        border: 1px solid transparent;
        border-radius: 10px;
        text-decoration: none;
        transition: transform .2s ease, box-shadow .2s ease;
    }

    .librarian-dashboard .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 5px 14px rgba(15, 23, 42, .10);
    }

    .librarian-dashboard .stat-top {
        display: flex;
        align-items: center;
        justify-content: flex-start;
        gap: 12px;
    }

    .librarian-dashboard .stat-icon {
        width: 34px;
        height: 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        font-size: 17px;
        flex-shrink: 0;
    }

    .librarian-dashboard .stat-number {
        font-size: 23px;
        font-weight: 800;
        line-height: 1.2;
    }

    .librarian-dashboard .stat-label {
        font-size: 12px;
        font-weight: 700;
        margin-top: 12px;
        margin-bottom: 0;
    }

    /* Individual card colours */
    .librarian-dashboard .stat-blue {
        background: #eff6ff;
        border-color: #dbeafe;
    }

    .librarian-dashboard .stat-blue .stat-icon,
    .librarian-dashboard .stat-blue .stat-number,
    .librarian-dashboard .stat-blue .stat-label {
        color: #2563eb;
    }

    .librarian-dashboard .stat-green {
        background: #f0fdf4;
        border-color: #dcfce7;
    }

    .librarian-dashboard .stat-green .stat-icon,
    .librarian-dashboard .stat-green .stat-number,
    .librarian-dashboard .stat-green .stat-label {
        color: #16a34a;
    }

    .librarian-dashboard .stat-teal {
        background: #f0fdfa;
        border-color: #ccfbf1;
    }

    .librarian-dashboard .stat-teal .stat-icon,
    .librarian-dashboard .stat-teal .stat-number,
    .librarian-dashboard .stat-teal .stat-label {
        color: #0f766e;
    }

    .librarian-dashboard .stat-purple {
        background: #f5f3ff;
        border-color: #ede9fe;
    }

    .librarian-dashboard .stat-purple .stat-icon,
    .librarian-dashboard .stat-purple .stat-number,
    .librarian-dashboard .stat-purple .stat-label {
        color: #7c3aed;
    }

    .librarian-dashboard .stat-orange {
        background: #fff7ed;
        border-color: #ffedd5;
    }

    .librarian-dashboard .stat-orange .stat-icon,
    .librarian-dashboard .stat-orange .stat-number,
    .librarian-dashboard .stat-orange .stat-label {
        color: #c2410c;
    }

    .librarian-dashboard .stat-red {
        background: #fef2f2;
        border-color: #fee2e2;
    }

    .librarian-dashboard .stat-red .stat-icon,
    .librarian-dashboard .stat-red .stat-number,
    .librarian-dashboard .stat-red .stat-label {
        color: #dc2626;
    }

    /* Dashboard sections */
    .librarian-dashboard .section-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        height: 100%;
        overflow: hidden;
    }

    .librarian-dashboard .section-heading {
        padding: 18px 20px;
        border-bottom: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
    }

    .librarian-dashboard .section-heading h5 {
        color: #172554;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .librarian-dashboard .section-body {
        padding: 20px;
    }

    /* Quick actions */
    .librarian-dashboard .quick-action {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 13px;
        border: 1px solid #e8edf4;
        border-radius: 10px;
        color: #334155;
        text-decoration: none;
        transition: all .2s ease;
        height: 100%;
    }

    .librarian-dashboard .quick-action:hover {
        background: #f0f6ff;
        border-color: #bfdbfe;
        color: #1d4ed8;
    }

    .librarian-dashboard .quick-action-icon {
        width: 40px;
        height: 40px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        border-radius: 10px;
        flex-shrink: 0;
        font-size: 18px;
    }

    .librarian-dashboard .quick-action strong {
        display: block;
        font-size: 13px;
        font-weight: 700;
    }

    .librarian-dashboard .quick-action small {
        display: block;
        color: #94a3b8;
        font-size: 11px;
        margin-top: 3px;
    }

    /* Recent transactions */
    .librarian-dashboard .table {
        margin-bottom: 0;
        vertical-align: middle;
    }

    .librarian-dashboard .table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        padding: 13px 15px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .librarian-dashboard .table tbody td {
        color: #334155;
        font-size: 13px;
        font-weight: 500;
        padding: 14px 15px;
        border-bottom: 1px solid #f1f5f9;
    }

    .librarian-dashboard .table tbody tr:last-child td {
        border-bottom: 0;
    }

    .librarian-dashboard .book-title {
        color: #1e293b;
        font-weight: 700;
    }

    .librarian-dashboard .muted-text {
        color: #64748b;
        font-size: 12px;
    }

    .librarian-dashboard .status-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .librarian-dashboard .status-issued {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .librarian-dashboard .status-returned {
        background: #dcfce7;
        color: #15803d;
    }

    .librarian-dashboard .status-overdue {
        background: #fee2e2;
        color: #b91c1c;
    }

    .librarian-dashboard .status-lost {
        background: #f1f5f9;
        color: #475569;
    }

    /* Popular books */
    .librarian-dashboard .popular-book {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        padding: 13px 0;
        border-bottom: 1px solid #edf0f4;
    }

    .librarian-dashboard .popular-book:first-child {
        padding-top: 0;
    }

    .librarian-dashboard .popular-book:last-child {
        border-bottom: 0;
        padding-bottom: 0;
    }

    .librarian-dashboard .popular-book-name {
        color: #1e293b;
        font-size: 13px;
        font-weight: 700;
    }

    .librarian-dashboard .popular-book-meta {
        color: #94a3b8;
        font-size: 11px;
        margin-top: 4px;
    }

    .librarian-dashboard .borrow-count {
        background: #eff6ff;
        color: #1d4ed8;
        border-radius: 8px;
        padding: 6px 9px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    /* Overdue panel */
    .librarian-dashboard .overdue-panel {
        background: #fff7f7;
        border: 1px solid #fecaca;
        border-radius: 12px;
        padding: 18px;
    }

    .librarian-dashboard .overdue-panel h5 {
        color: #991b1b;
        font-size: 14px;
        font-weight: 700;
    }

    .librarian-dashboard .overdue-number {
        color: #b91c1c;
        font-size: 28px;
        font-weight: 800;
    }

    .librarian-dashboard .dashboard-link {
        color: #2563eb;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none;
    }

    .librarian-dashboard .dashboard-link:hover {
        color: #1e40af;
        text-decoration: underline;
    }

    .librarian-dashboard .empty-state {
        color: #94a3b8;
        text-align: center;
        padding: 28px 15px;
        font-size: 13px;
    }
    

    @media (max-width: 767px) {
        .librarian-dashboard .stat-number {
            font-size: 21px;
        }

        .librarian-dashboard .section-heading {
            padding: 15px;
        }

        .librarian-dashboard .section-body {
            padding: 15px;
        }
    }
</style>
@endpush

@section('content')
<div class="librarian-dashboard">

    {{-- Welcome banner --}}
    <div class="card dashboard-welcome shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold mb-2">
                        Welcome back, {{ auth()->user()->name }}!
                    </h4>
                    <p class="mb-0">
                        Here is an overview of your school library and today's activities.
                    </p>
                </div>

                <div class="welcome-icon">
                    <i class="bi bi-book-half"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Statistics --}}
    <div class="row row-cols-2 row-cols-md-3 row-cols-xl-6 g-2 mb-4">

        {{-- Book Titles --}}
        <div class="col">
            <a href="{{ route('librarian.inventory.index') }}"
               class="stat-card stat-blue">
                <div class="stat-top">
                    <div class="stat-icon"><i class="bi bi-book"></i></div>
                    <div class="stat-number">{{ number_format($totalTitles) }}</div>
                </div>
                <div class="stat-label">Book Titles</div>
            </a>
        </div>

        {{-- Total Copies --}}
        <div class="col">
            <a href="{{ route('librarian.inventory.index') }}"
               class="stat-card stat-green">
                <div class="stat-top">
                    <div class="stat-icon"><i class="bi bi-collection"></i></div>
                    <div class="stat-number">{{ number_format($totalCopies) }}</div>
                </div>
                <div class="stat-label">Total Copies</div>
            </a>
        </div>

        {{-- Available Copies --}}
        <div class="col">
            <a href="{{ route('librarian.inventory.index') }}"
               class="stat-card stat-teal">
                <div class="stat-top">
                    <div class="stat-icon"><i class="bi bi-check-circle"></i></div>
                    <div class="stat-number">{{ number_format($availableCopies) }}</div>
                </div>
                <div class="stat-label">Available Copies</div>
            </a>
        </div>

        {{-- Currently Issued --}}
        <div class="col">
            <a href="{{ route('librarian.reports.issued') }}"
               class="stat-card stat-purple">
                <div class="stat-top">
                    <div class="stat-icon"><i class="bi bi-journal-arrow-up"></i></div>
                    <div class="stat-number">{{ number_format($totalIssued) }}</div>
                </div>
                <div class="stat-label">Currently Issued</div>
            </a>
        </div>

        {{-- Overdue Books --}}
        <div class="col">
            <a href="{{ route('librarian.reports.overdue') }}"
               class="stat-card stat-orange">
                <div class="stat-top">
                    <div class="stat-icon"><i class="bi bi-clock-history"></i></div>
                    <div class="stat-number">{{ number_format($totalOverdue) }}</div>
                </div>
                <div class="stat-label">Overdue Books</div>
            </a>
        </div>

        {{-- Lost Books --}}
        <div class="col">
            <a href="{{ route('librarian.reports.lost') }}"
               class="stat-card stat-red">
                <div class="stat-top">
                    <div class="stat-icon"><i class="bi bi-exclamation-triangle"></i></div>
                    <div class="stat-number">{{ number_format($totalLost) }}</div>
                </div>
                <div class="stat-label">Lost Books</div>
            </a>
        </div>

    </div>
    {{-- End statistics --}}

    {{-- Quick actions --}}
    <div class="section-card mb-4">
        <div class="section-heading">
            <h5>Quick Actions</h5>
            <span class="muted-text">Frequently used library operations</span>
        </div>

        <div class="section-body">
            <div class="row g-3">

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <a href="{{ route('librarian.books.index') }}" class="quick-action">
                        <span class="quick-action-icon"><i class="bi bi-journal-plus"></i></span>
                        <span>
                            <strong>Issue a Book</strong>
                            <small>Record a new borrowing</small>
                        </span>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <a href="{{ route('librarian.inventory.index') }}" class="quick-action">
                        <span class="quick-action-icon"><i class="bi bi-collection"></i></span>
                        <span>
                            <strong>Book Inventory</strong>
                            <small>Manage library books</small>
                        </span>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <a href="{{ route('librarian.categories.index') }}" class="quick-action">
                        <span class="quick-action-icon"><i class="bi bi-grid"></i></span>
                        <span>
                            <strong>Book Categories</strong>
                            <small>Manage book categories</small>
                        </span>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <a href="{{ route('librarian.members.students.index') }}" class="quick-action">
                        <span class="quick-action-icon"><i class="bi bi-people"></i></span>
                        <span>
                            <strong>Student Members</strong>
                            <small>View student members</small>
                        </span>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <a href="{{ route('librarian.members.teachers.index') }}" class="quick-action">
                        <span class="quick-action-icon"><i class="bi bi-person-workspace"></i></span>
                        <span>
                            <strong>Teacher Members</strong>
                            <small>View teacher members</small>
                        </span>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <a href="{{ route('librarian.reports.inventory') }}" class="quick-action">
                        <span class="quick-action-icon"><i class="bi bi-file-earmark-bar-graph"></i></span>
                        <span>
                            <strong>Inventory Report</strong>
                            <small>Review book inventory</small>
                        </span>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <a href="{{ route('librarian.reports.borrowing-history') }}" class="quick-action">
                        <span class="quick-action-icon"><i class="bi bi-clock-history"></i></span>
                        <span>
                            <strong>Borrowing History</strong>
                            <small>Review borrowing activity</small>
                        </span>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-lg-4 col-xl-3">
                    <a href="{{ route('librarian.reports.overdue') }}" class="quick-action">
                        <span class="quick-action-icon"><i class="bi bi-exclamation-circle"></i></span>
                        <span>
                            <strong>Overdue Report</strong>
                            <small>Follow up overdue books</small>
                        </span>
                    </a>
                </div>

            </div>
        </div>
    </div>

    {{-- Recent transactions and popular books --}}
    <div class="row g-4 mb-4">

        <div class="col-12 col-xl-8">
            <div class="section-card">
                <div class="section-heading">
                    <h5>Recent Borrowing Transactions</h5>
                    <a href="{{ route('librarian.reports.borrowing-history') }}" class="dashboard-link">
                        View History
                    </a>
                </div>

                <div class="table-responsive">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Borrower</th>
                                <th>Book</th>
                                <th>Issued Date</th>
                                <th>Due Date</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentTransactions as $issue)
                                @php
                                    $borrower = $issue->student
                                        ? trim(implode(' ', array_filter([
                                            $issue->student->first_name,
                                            $issue->student->middle_name,
                                            $issue->student->last_name,
                                        ])))
                                        : ($issue->teacher?->user?->name ?? 'Unknown borrower');

                                    $isOverdue = $issue->status === 'issued'
                                        && $issue->due_date
                                        && $issue->due_date->lt(today());

                                    $statusLabel = $isOverdue
                                        ? 'Overdue'
                                        : ucfirst($issue->status);

                                    $statusClass = $isOverdue
                                        ? 'status-overdue'
                                        : match ($issue->status) {
                                            'issued' => 'status-issued',
                                            'returned' => 'status-returned',
                                            'lost' => 'status-lost',
                                            default => 'status-lost',
                                        };
                                @endphp

                                <tr>
                                    <td>
                                        <div class="book-title">{{ $borrower }}</div>
                                        <div class="muted-text">
                                            {{ $issue->student?->admission_number ?? $issue->teacher?->employee_number ?? '—' }}
                                        </div>
                                    </td>
                                    <td>
                                        <span class="book-title">
                                            {{ $issue->book?->title ?? 'Book unavailable' }}
                                        </span>
                                    </td>
                                    <td>
                                        {{ $issue->issued_at?->format('d M Y') ?? '—' }}
                                    </td>
                                    <td>
                                        {{ $issue->due_date?->format('d M Y') ?? '—' }}
                                    </td>
                                    <td>
                                        <span class="status-badge {{ $statusClass }}">
                                            {{ $statusLabel }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="bi bi-journal-text fs-3 d-block mb-2"></i>
                                            No borrowing transactions have been recorded yet.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-4">
            <div class="section-card">
                <div class="section-heading">
                    <h5>Popular Books</h5>
                    <a href="{{ route('librarian.inventory.index') }}" class="dashboard-link">
                        View Inventory
                    </a>
                </div>

                <div class="section-body">
                    @forelse($popularBooks as $book)
                        <div class="popular-book">
                            <div>
                                <div class="popular-book-name">
                                    {{ $book->title }}
                                </div>
                                <div class="popular-book-meta">
                                    {{ number_format($book->available_copies) }}
                                    available out of
                                    {{ number_format($book->total_copies) }} copies
                                </div>
                            </div>

                            <span class="borrow-count">
                                {{ number_format($book->borrowings_count) }} loans
                            </span>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="bi bi-book fs-3 d-block mb-2"></i>
                            No borrowing activity available yet.
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

    </div>

    {{-- Overdue attention panel --}}
    <div class="overdue-panel">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div class="d-flex align-items-center gap-3">
                <div class="stat-icon" style="background:#fee2e2;color:#b91c1c;">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <h5 class="mb-1">Overdue Books Requiring Attention</h5>
                    <div class="muted-text">
                        Books that have passed their expected return dates.
                    </div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-3">
                <div class="overdue-number">
                    {{ number_format($totalOverdue) }}
                </div>
                <a href="{{ route('librarian.reports.overdue') }}"
                   class="btn btn-danger btn-sm px-3">
                    View Overdue Report
                </a>
            </div>
        </div>
    </div>

</div>
@endsection
