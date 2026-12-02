
@extends('layouts.adminlte')

@section('title', 'Publishers')
@section('page_title', 'Publishers')
@section('page_subtitle', 'Manage publishers registered in the school library.')

@section('content')

<div class="container-fluid librarian-publishers-page">

    <style>
        .librarian-publishers-page {
            color: #334155;
            font-size: 14px;
        }

        .librarian-publishers-page .summary-card,
        .librarian-publishers-page .table-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
        }

        .librarian-publishers-page .summary-card {
            padding: 20px;
            height: 100%;
        }

        .librarian-publishers-page .summary-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 19px;
            margin-bottom: 12px;
        }

        .librarian-publishers-page .summary-number {
            font-size: 25px;
            font-weight: 700;
            color: #1e293b;
        }

        .librarian-publishers-page .summary-label {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .librarian-publishers-page .table-card {
            overflow: hidden;
        }

        .librarian-publishers-page .table-card-header {
            padding: 18px 20px;
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
        }

        .librarian-publishers-page .table-responsive {
            overflow-x: auto;
            background: #fff;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
        }

        .librarian-publishers-page table {
            width: 100%;
            min-width: 750px;
            margin-bottom: 0;
            background: #fff;
        }

        /* Keep muted text readable on white backgrounds */
.librarian-publishers-page .text-muted {
    color: #64748b !important;
}

/* Improve search and filter placeholder visibility */
.librarian-publishers-page .form-control::placeholder,
.librarian-publishers-page .form-select::placeholder {
    color: #94a3b8 !important;
    opacity: 1;
}

/* Keep form labels readable */
.librarian-publishers-page .form-label {
    color: #334155 !important;
}

        .librarian-publishers-page table thead th {
            background: #f1f5f9;
            color: #334155;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .35px;
            padding: 15px 16px;
            white-space: nowrap;
            border-bottom: 1px solid #dbe3ed;
        }

        .librarian-publishers-page table tbody td {
            background: #fff;
            color: #475569;
            padding: 14px 16px;
            vertical-align: middle;
            font-size: 13px;
            border-bottom: 1px solid #edf0f4;
        }

        .librarian-publishers-page table tbody tr:hover td {
            background: #f8fafc;
        }

        .librarian-publishers-page .publisher-name {
            color: #1e293b;
            font-weight: 600;
        }

        .librarian-publishers-page .publisher-avatar {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .librarian-publishers-page .status-badge {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .librarian-publishers-page .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .librarian-publishers-page .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .librarian-publishers-page .btn-action {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            margin-right: 3px;
        }

        .librarian-publishers-page .filter-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #334155;
            margin-bottom: 7px;
        }

        .librarian-publishers-page .form-control,
        .librarian-publishers-page .form-select {
            min-height: 40px;
            background: #fff !important;
            color: #334155 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 7px;
            font-size: 13px;
        }

        .librarian-publishers-page .form-control::placeholder {
            color: #94a3b8;
        }

        .librarian-publishers-page .btn-primary {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #fff !important;
        }

        .librarian-publishers-page .btn-outline-secondary {
            color: #475569 !important;
            border-color: #cbd5e1 !important;
            background: #fff !important;
        }

        .librarian-publishers-page .empty-state {
            padding: 8px !important;
            text-align: center;
            color: #64748b;
            background: #fff;
        }

        .librarian-publishers-page .empty-state i {
            font-size: 20px;
            color: #94a3b8;
        }

        .librarian-publishers-page .table-footer {
            padding: 15px 20px;
            background: #fff;
            border-top: 1px solid #e2e8f0;
        }

        .librarian-publishers-page .pagination {
            margin-bottom: 0;
        }

        .librarian-publishers-page .pagination .page-link {
            color: #2563eb;
            background: #fff;
            border-color: #e2e8f0;
        }

        .librarian-publishers-page .pagination .active .page-link {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }
    </style>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Publisher Directory</h4>
            <p class="text-muted small mb-0">View and manage registered library publishers.</p>
        </div>

        <a href="{{ route('librarian.publishers.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Add Publisher
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon" style="background:#eff6ff;color:#2563eb;">
                    <i class="bi bi-building"></i>
                </div>
                <div class="summary-number">{{ number_format($totalPublishers) }}</div>
                <div class="summary-label">Total Publishers</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon" style="background:#ecfdf5;color:#059669;">
                    <i class="bi bi-book"></i>
                </div>
                <div class="summary-number">{{ number_format($totalBooks) }}</div>
                <div class="summary-label">Books by Publishers</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon" style="background:#fff7ed;color:#ea580c;">
                    <i class="bi bi-building-check"></i>
                </div>
                <div class="summary-number">{{ number_format($publishersWithBooks) }}</div>
                <div class="summary-label">Publishers with Books</div>
            </div>
        </div>

    </div>

    {{-- Search and Filters --}}
    <div class="table-card mb-4">
        <div class="table-card-header">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-funnel me-2 text-primary"></i>
                Search and Filter Publishers
            </h6>
        </div>

        <div class="p-3">
            <form method="GET" action="{{ route('librarian.publishers.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-7">
                        <label class="filter-label">Search Publishers</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by publisher name..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="filter-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Publishers</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search"></i> Search
                        </button>

                        <a href="{{ route('librarian.publishers.index') }}"
                           class="btn btn-outline-secondary"
                           title="Reset filters">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Publishers Table --}}
    <div class="table-card">

        <div class="table-card-header">
            <h6 class="fw-bold mb-1">Registered Publishers</h6>
            <small class="text-muted">{{ $publishers->total() }} publisher record(s) found</small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th class="text-center" style="width:80px;">S/No.</th>
                        <th>Publisher Name</th>
                        <th>Date of Publication</th>
                        <th class="text-center">Books Published</th>
                        <th>Status</th>
                        <th style="width:145px;">Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($publishers as $publisher)
                        <tr>
                            <td class="text-center fw-semibold">
                                {{ $publishers->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="publisher-avatar">
                                        {{ strtoupper(substr($publisher->name, 0, 1)) }}
                                    </div>
                                    <div class="publisher-name">{{ $publisher->name }}</div>
                                </div>
                            </td>

                            <td>
                                {{ $publisher->publication_date?->format('d M Y') ?? '—' }}
                            </td>

                            <td class="text-center fw-semibold">
                                {{ $publisher->books_count }}
                            </td>

                            <td>
                                @if($publisher->is_active)
                                    <span class="status-badge status-active">Active</span>
                                @else
                                    <span class="status-badge status-inactive">Inactive</span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('librarian.publishers.show', $publisher) }}"
                                   class="btn btn-outline-info btn-sm btn-action"
                                   title="View">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('librarian.publishers.edit', $publisher) }}"
                                   class="btn btn-outline-primary btn-sm btn-action"
                                   title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                @if($publisher->books_count == 0)
                                    <form action="{{ route('librarian.publishers.destroy', $publisher) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this publisher?');">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-outline-danger btn-sm btn-action"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                @else
                                    <button type="button"
                                            class="btn btn-outline-secondary btn-sm btn-action"
                                            title="Cannot delete a publisher with linked books"
                                            disabled>
                                        <i class="bi bi-lock"></i>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-2">
                                <div class="empty-state">
                                    <i class="bi bi-building"></i>
                                    <div class="fw-semibold mt-1">No Publishers Found</div>
                                    <small>Add a publisher or adjust your search.</small>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if($publishers->hasPages())
            <div class="table-footer d-flex justify-content-between align-items-center flex-wrap gap-3">
                <small class="text-muted">
                    Showing {{ $publishers->firstItem() }} to {{ $publishers->lastItem() }}
                    of {{ $publishers->total() }} publishers
                </small>

                {{ $publishers->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
