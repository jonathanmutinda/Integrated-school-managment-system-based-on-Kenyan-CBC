
@extends('accountant.layouts.app')

@section('title', 'Journal Entries')
@section('page-title', 'Journal Entries')

@section('content')

<style>
    .journal-page {
        color: #334155;
    }

    .journal-card {
        background: #ffffff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, 0.04);
    }

    .journal-stat {
        padding: 20px;
        height: 100%;
    }

    .journal-stat-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .journal-stat-value {
        color: #0f172a;
        font-size: 25px;
        font-weight: 700;
    }

    .journal-icon {
        width: 43px;
        height: 43px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 20px;
    }

    .journal-page .form-label {
        color: #334155;
        font-weight: 600;
        font-size: 13px;
    }

    .journal-page .form-control,
    .journal-page .form-select {
        min-height: 42px;
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        background-color: #fff;
    }

    .journal-page .form-control:focus,
    .journal-page .form-select:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
    }

    .journal-table {
        min-width: 1200px;
    }

    .journal-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
        padding: 14px 12px;
        border-bottom: 1px solid #e5eaf1;
        white-space: nowrap;
    }

    .journal-table tbody td {
        padding: 14px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #eef2f7;
        font-size: 13px;
    }

    .journal-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .journal-number {
        color: #2563eb;
        font-weight: 700;
    }

    .journal-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .journal-status-draft {
        background: #fff7ed;
        color: #c2410c;
    }

    .journal-status-posted {
        background: #ecfdf5;
        color: #047857;
    }

    .journal-empty {
        padding: 55px 20px !important;
        text-align: center;
        color: #64748b;
    }

    .journal-empty i {
        font-size: 35px;
        color: #94a3b8;
        display: block;
        margin-bottom: 12px;
    }

    .journal-page .btn-primary {
        background: #2563eb;
        border-color: #2563eb;
        border-radius: 8px;
        font-weight: 600;
    }

    .journal-page .btn-outline-secondary {
        border-radius: 8px;
        font-weight: 600;
    }

    .journal-page .btn-sm {
        border-radius: 7px;
        font-weight: 600;
        white-space: nowrap;
    }
</style>

<div class="journal-page">

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="journal-card journal-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="journal-stat-label">Total Journals</div>
                        <div class="journal-stat-value">
                            {{ number_format($totalJournals) }}
                        </div>
                    </div>
                    <div class="journal-icon">
                        <i class="bi bi-journal-text"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="journal-card journal-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="journal-stat-label">Draft Journals</div>
                        <div class="journal-stat-value">
                            {{ number_format($draftJournals) }}
                        </div>
                    </div>
                    <div class="journal-icon"
                         style="background:#fff7ed;color:#ea580c;">
                        <i class="bi bi-file-earmark-text"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="journal-card journal-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="journal-stat-label">Posted Journals</div>
                        <div class="journal-stat-value">
                            {{ number_format($postedJournals) }}
                        </div>
                    </div>
                    <div class="journal-icon"
                         style="background:#ecfdf5;color:#059669;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Notifications --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Search and filters --}}
    <div class="journal-card p-3 p-md-4 mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Journal Register</h5>
                <p class="text-muted small mb-0">
                    View and monitor financial journal entries.
                </p>
            </div>

            <a href="{{ route('accountant.accounting.journals.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i>
                Create Journal
            </a>
        </div>

        <form method="GET"
              action="{{ route('accountant.accounting.journals') }}">

            <div class="row g-3 align-items-end">

                <div class="col-md-7">
                    <label class="form-label">Search Journals</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search entry number, reference or description..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <label class="form-label">Journal Status</label>
                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="draft"
                            {{ request('status') === 'draft' ? 'selected' : '' }}>
                            Draft
                        </option>
                        <option value="posted"
                            {{ request('status') === 'posted' ? 'selected' : '' }}>
                            Posted
                        </option>
                    </select>
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i> Filter
                    </button>

                    <a href="{{ route('accountant.accounting.journals') }}"
                       class="btn btn-outline-secondary"
                       title="Reset filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </div>
        </form>

    </div>

    {{-- Journal table --}}
    <div class="journal-card">

        <div class="p-3 p-md-4 border-bottom">
            <h5 class="fw-bold mb-1">Journal Entries</h5>
            <p class="text-muted small mb-0">
                {{ $journals->total() }} journal record(s) found
            </p>
        </div>

        <div class="table-responsive">

            <table class="table journal-table mb-0">

                <thead>
                    <tr>
                        <th>Entry Number</th>
                        <th>Entry Date</th>
                        <th>Description</th>
                        <th>Reference</th>
                        <th class="text-end">Total Debit</th>
                        <th class="text-end">Total Credit</th>
                        <th>Lines</th>
                        <th>Created By</th>
                        <th>Status</th>
                        <th>Actions</th>
                      
                    </tr>
                </thead>

                <tbody>

                    @forelse($journals as $journal)

                        <tr>
                            <td>
                                <span class="journal-number">
                                    {{ $journal->entry_number }}
                                </span>
                            </td>

                            <td>
                                {{ $journal->entry_date?->format('d M Y') ?? '—' }}
                            </td>

                            <td>
                                {{ $journal->description }}
                            </td>

                            <td>
                                {{ $journal->reference ?: '—' }}
                            </td>

                            <td class="text-end fw-semibold">
                                {{ number_format((float) ($journal->total_debits ?? 0), 2) }}
                            </td>

                            <td class="text-end fw-semibold">
                                {{ number_format((float) ($journal->total_credits ?? 0), 2) }}
                            </td>

                            <td>
                                {{ $journal->lines_count }}
                            </td>

                            <td>
                                {{ $journal->creator?->name ?? '—' }}
                            </td>

                            <td>
                                <span class="journal-status
                                    {{ $journal->status === 'posted'
                                        ? 'journal-status-posted'
                                        : 'journal-status-draft' }}">
                                    {{ $journal->status }}
                                </span>
                            </td>
                            <td>
    <a href="{{ route('accountant.accounting.journals.show', $journal->id) }}"
       class="btn btn-sm btn-outline-primary">
        <i class="bi bi-eye me-1"></i>
        Review
    </a>
</td>
                            <td>
                                @if($journal->status === 'draft')
                                    <form method="POST"
                                          action="{{ route('accountant.accounting.journals.post', $journal->id) }}"
                                          onsubmit="return confirm('Are you sure you want to post journal {{ $journal->entry_number }}? This action will finalize the journal entry.');">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm btn-success">
                                            <i class="bi bi-check-circle me-1"></i>
                                            Post
                                        </button>
                                    </form>
                                @else
                                    <span class="text-success fw-semibold small">
                                        <i class="bi bi-check-circle-fill me-1"></i>
                                        Posted
                                    </span>
                                @endif
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="10" class="journal-empty">
                                <i class="bi bi-journal-x"></i>
                                <strong class="d-block mb-1">
                                    No journal entries found
                                </strong>
                                <span class="small">
                                    Journal entries will appear here once they have been created.
                                </span>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($journals->hasPages())
            <div class="p-3 border-top">
                {{ $journals->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
