
@extends('layouts.adminlte')

@section('title', 'Authors')
@section('page_title', 'Authors')
@section('page_subtitle', 'Manage authors and their books in the school library.')

@section('content')

<div class="container-fluid librarian-authors-page">

    <style>
        .librarian-authors-page {
            color: #334155 !important;
            font-size: 14px;
        }

        .librarian-authors-page .summary-card,
        .librarian-authors-page .table-card {
            background: #fff !important;
            color: #334155 !important;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
        }

        .librarian-authors-page .summary-card {
            padding: 20px;
            height: 100%;
        }

        .librarian-authors-page .summary-icon {
            width: 42px;
            height: 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            font-size: 19px;
            margin-bottom: 12px;
        }

        .librarian-authors-page .summary-number {
            font-size: 25px;
            font-weight: 700;
            color: #1e293b !important;
            line-height: 1.3;
        }

        .librarian-authors-page .summary-label {
            color: #64748b !important;
            font-size: 13px;
            font-weight: 600;
        }

        .librarian-authors-page h4,
        .librarian-authors-page h6 {
            color: #1e293b !important;
        }

        .librarian-authors-page p,
        .librarian-authors-page small {
            color: #64748b;
        }

        .librarian-authors-page .table-card {
            overflow: hidden;
        }

        .librarian-authors-page .table-card-header {
            padding: 18px 20px;
            background: #fff !important;
            border-bottom: 1px solid #e2e8f0;
        }

        /* Table scrolling */
        .librarian-authors-page .table-responsive {
            overflow-x: auto;
            background: #fff !important;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
        }

        .librarian-authors-page .table-responsive::-webkit-scrollbar {
            height: 9px;
            background: #f1f5f9;
        }

        .librarian-authors-page .table-responsive::-webkit-scrollbar-track {
            background: #f1f5f9;
            border-radius: 10px;
        }

        .librarian-authors-page .table-responsive::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
            border: 2px solid #f1f5f9;
        }

        .librarian-authors-page .table-responsive::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Table */
        .librarian-authors-page table {
            width: 100%;
            min-width: 700px;
            margin-bottom: 0 !important;
            background: #fff !important;
            border-collapse: separate;
            border-spacing: 0;
        }

        .librarian-authors-page table thead th {
            background: #f1f5f9 !important;
            color: #334155 !important;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .35px;
            padding: 15px 16px !important;
            white-space: nowrap;
            border-bottom: 1px solid #dbe3ed !important;
            border-top: none !important;
        }

        .librarian-authors-page table tbody tr {
            background: #fff !important;
        }

        .librarian-authors-page table tbody td {
            background: #fff !important;
            color: #475569 !important;
            padding: 15px 16px !important;
            vertical-align: middle;
            font-size: 13px;
            border-bottom: 1px solid #edf0f4 !important;
        }

        .librarian-authors-page table tbody tr:hover td {
            background: #f8fafc !important;
        }

        .librarian-authors-page .author-name {
            color: #1e293b !important;
            font-weight: 600;
        }

        .librarian-authors-page .author-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #eff6ff !important;
            color: #2563eb !important;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            flex-shrink: 0;
        }

        .librarian-authors-page .status-badge {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .librarian-authors-page .status-active {
            background: #dcfce7 !important;
            color: #166534 !important;
        }

        .librarian-authors-page .status-inactive {
            background: #fee2e2 !important;
            color: #991b1b !important;
        }

        .librarian-authors-page .btn-action {
            width: 32px;
            height: 32px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 6px;
            margin-right: 3px;
        }

        /* Search */
        .librarian-authors-page .filter-label {
            display: block;
            font-size: 12px;
            font-weight: 700;
            color: #334155 !important;
            margin-bottom: 7px;
        }

        .librarian-authors-page .form-control,
        .librarian-authors-page .form-select {
            min-height: 40px;
            background-color: #fff !important;
            color: #334155 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 7px;
            font-size: 13px;
        }

        .librarian-authors-page .form-control::placeholder {
            color: #94a3b8 !important;
        }

        .librarian-authors-page .form-control:focus,
        .librarian-authors-page .form-select:focus {
            border-color: #60a5fa !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12) !important;
        }

        .librarian-authors-page .btn-primary {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #fff !important;
        }

        .librarian-authors-page .btn-outline-secondary {
            color: #475569 !important;
            border-color: #cbd5e1 !important;
            background: #fff !important;
        }

       .librarian-authors-page .empty-state {
    padding: 0px !important;
    text-align: center;
    color: #64748b !important;
    background: #fff !important;
}

.librarian-authors-page .empty-state i {
    font-size: 15px;
    color: #94a3b8;
    margin-bottom: 2px;
}

        .librarian-authors-page .pagination {
            margin-bottom: 0;
        }

        .librarian-authors-page .pagination .page-link {
            color: #2563eb;
            background: #fff;
            border-color: #e2e8f0;
        }

        .librarian-authors-page .pagination .active .page-link {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #fff !important;
        }

        .librarian-authors-page .table-footer {
            padding: 15px 20px;
            background: #fff !important;
            border-top: 1px solid #e2e8f0;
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

    {{-- Page Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Author Directory</h4>
            <p class="small mb-0">View and manage all registered library authors.</p>
        </div>

        <a href="{{ route('librarian.authors.create') }}" class="btn btn-primary px-3">
            <i class="bi bi-plus-lg me-1"></i> Add Author
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon" style="background:#eff6ff;color:#2563eb;">
                    <i class="bi bi-people"></i>
                </div>
                <div class="summary-number">{{ number_format($totalAuthors) }}</div>
                <div class="summary-label">Total Authors</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon" style="background:#ecfdf5;color:#059669;">
                    <i class="bi bi-book"></i>
                </div>
                <div class="summary-number">{{ number_format($totalBooks) }}</div>
                <div class="summary-label">Books by Authors</div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="summary-card">
                <div class="summary-icon" style="background:#fff7ed;color:#ea580c;">
                    <i class="bi bi-person-check"></i>
                </div>
                <div class="summary-number">{{ number_format($authorsWithBooks) }}</div>
                <div class="summary-label">Authors with Books</div>
            </div>
        </div>

    </div>

    {{-- Search and Filters --}}
    <div class="table-card mb-4">
        <div class="table-card-header">
            <h6 class="fw-bold mb-0">
                <i class="bi bi-funnel me-2 text-primary"></i>
                Search and Filter Authors
            </h6>
        </div>

        <div class="p-3">
            <form method="GET" action="{{ route('librarian.authors.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-7">
                        <label class="filter-label">Search Authors</label>
                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search by author name..."
                               value="{{ request('search') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="filter-label">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Authors</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search"></i> Search
                        </button>

                        <a href="{{ route('librarian.authors.index') }}"
                           class="btn btn-outline-secondary"
                           title="Reset filters">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Authors Table --}}
    <div class="table-card">

        <div class="table-card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h6 class="fw-bold mb-1">Registered Authors</h6>
                <small>{{ $authors->total() }} author record(s) found</small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th class="text-center" style="width:80px; min-width:80px;">S/No.</th>
                        <th>Author Name</th>
                        <th class="text-center">Books Written</th>
                        <th>Status</th>
                        <th style="width:145px;">Action</th>
                    </tr>
                </thead>

                
<tbody>
    @forelse($authors as $author)
        <tr>
            <td class="text-center fw-semibold">
                {{ $authors->firstItem() + $loop->index }}
            </td>

            <td>
                <div class="d-flex align-items-center gap-2">
                    <div class="author-avatar">
                        {{ strtoupper(substr($author->name, 0, 1)) }}
                    </div>
                    <div class="author-name">{{ $author->name }}</div>
                </div>
            </td>

            <td class="text-center">
                <span class="fw-semibold">{{ $author->books_count }}</span>
            </td>

            <td>
                @if($author->is_active)
                    <span class="status-badge status-active">Active</span>
                @else
                    <span class="status-badge status-inactive">Inactive</span>
                @endif
            </td>

            <td>
                <a href="{{ route('librarian.authors.show', $author) }}"
                   class="btn btn-outline-info btn-sm btn-action" title="View">
                    <i class="bi bi-eye"></i>
                </a>

                <a href="{{ route('librarian.authors.edit', $author) }}"
                   class="btn btn-outline-primary btn-sm btn-action" title="Edit">
                    <i class="bi bi-pencil"></i>
                </a>

                @if($author->books_count == 0)
                    <form action="{{ route('librarian.authors.destroy', $author) }}"
                          method="POST" class="d-inline"
                          onsubmit="return confirm('Are you sure you want to delete this author?');">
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
                            title="Cannot delete an author with linked books"
                            disabled>
                        <i class="bi bi-lock"></i>
                    </button>
                @endif
            </td>
        </tr>
    @empty
    <tr>
        <td colspan="5" class="text-center py-3">
            <div class="empty-state py-2">
                <i class="bi bi-person-x text-muted fs-4"></i>
                <div class="fw-semibold mt-1">No Authors Found</div>
                <small class="text-muted">
                    Add an author or adjust your search.
                </small>
            </div>
        </td>
    </tr>
    @endforelse
</tbody>

            </table>
        </div>

        {{-- Pagination --}}
        @if($authors->hasPages())
            <div class="table-footer d-flex justify-content-between align-items-center flex-wrap gap-3">
                <small>
                    Showing {{ $authors->firstItem() }} to {{ $authors->lastItem() }}
                    of {{ $authors->total() }} authors
                </small>

                {{ $authors->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
