
@extends('layouts.adminlte')

@section('title', 'Book Inventory Report')
@section('page_title', 'Book Inventory Report')
@section('page_subtitle', 'Complete overview of the school library book collection.')

@section('content')

@php
    $reportRoutePrefix = auth()->user()->role === 'admin'
        ? 'admin.reports.'
        : 'librarian.reports.';
@endphp
<div class="librarian-inventory-report">

    <style>
        .librarian-inventory-report {
            color: #334155;
        }

        .librarian-inventory-report .report-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .librarian-inventory-report .text-muted {
            color: #64748b !important;
        }

        .librarian-inventory-report .summary-card {
            padding: 18px;
            height: 100%;
        }

        .librarian-inventory-report .summary-label {
            color: #64748b;
            font-size: 13px;
            font-weight: 600;
        }

        .librarian-inventory-report .summary-value {
            color: #1e293b;
            font-size: 26px;
            font-weight: 700;
            margin-top: 8px;
        }

        .librarian-inventory-report .form-label {
            color: #334155 !important;
            font-weight: 600;
        }

        .librarian-inventory-report .form-control,
        .librarian-inventory-report .form-select {
            min-height: 42px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            color: #334155;
        }

       
/* Inventory table — force a clean light appearance */
.librarian-inventory-report .table {
    width: 100%;
    margin-bottom: 0;
    background-color: #ffffff !important;
    color: #334155 !important;
    --bs-table-bg: #ffffff;
    --bs-table-color: #334155;
    --bs-table-striped-bg: #f8fafc;
    --bs-table-striped-color: #334155;
    --bs-table-hover-bg: #eff6ff;
    --bs-table-hover-color: #1e293b;
    --bs-table-border-color: #e2e8f0;
}

.librarian-inventory-report .table thead,
.librarian-inventory-report .table thead tr,
.librarian-inventory-report .table thead th {
    background-color: #f1f5f9 !important;
    color: #1e293b !important;
}

.librarian-inventory-report .table tbody,
.librarian-inventory-report .table tbody tr,
.librarian-inventory-report .table tbody td {
    background-color: #ffffff !important;
    color: #334155 !important;
}

.librarian-inventory-report .table tbody tr:nth-child(even) td {
    background-color: #f8fafc !important;
}

.librarian-inventory-report .table tbody tr:hover td {
    background-color: #eff6ff !important;
    color: #1e293b !important;
}

.librarian-inventory-report .table tbody td {
    font-size: 14px;
    padding: 14px 12px;
    vertical-align: middle;
    border-color: #e2e8f0 !important;
}

/* Prevent dark table-cell overlays */
.librarian-inventory-report .table > :not(caption) > * > * {
    box-shadow: none !important;
}


        .librarian-inventory-report .table thead th {
            background: #f1f5f9 !important;
            color: #334155 !important;
            font-size: 12px;
            font-weight: 700;
            padding: 14px 12px;
            white-space: nowrap;
            text-transform: uppercase;
        }

        .librarian-inventory-report .table tbody tr,
        .librarian-inventory-report .table tbody td {
            background: #fff !important;
            color: #334155 !important;
        }

        .librarian-inventory-report .table tbody tr:hover td {
            background: #f8fafc !important;
        }

        .librarian-inventory-report .table tbody td {
            font-size: 14px;
            padding: 14px 12px;
            vertical-align: middle;
        }

        .librarian-inventory-report .report-status {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            white-space: nowrap;
        }

        .librarian-inventory-report .status-available {
            color: #166534;
            background: #dcfce7;
        }

        .librarian-inventory-report .status-out {
            color: #92400e;
            background: #fef3c7;
        }

        .librarian-inventory-report .status-inactive {
            color: #991b1b;
            background: #fee2e2;
        }

        .librarian-inventory-report .btn-primary {
            background: #2563eb;
            border-color: #2563eb;
        }

        .librarian-inventory-report .pagination {
            margin-bottom: 0;
            gap: 4px;
        }

        .librarian-inventory-report .pagination .page-link {
            padding: 8px 12px;
            font-size: 14px;
        }

        .librarian-inventory-report .school-heading {
            text-align: center;
            padding: 24px 15px;
        }

        .librarian-inventory-report .school-name {
            color: #1e3a8a;
            font-size: 23px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .librarian-inventory-report .report-title {
            font-size: 17px;
            font-weight: 700;
            margin-top: 8px;
        }

        .librarian-inventory-report .report-meta {
            color: #64748b;
            font-size: 13px;
            margin-top: 5px;
        }
        /* Clean light scrollbar */
.librarian-inventory-report .table-responsive {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f8fafc;
}

.librarian-inventory-report .table-responsive::-webkit-scrollbar {
    height: 8px;
    width: 8px;
}

.librarian-inventory-report .table-responsive::-webkit-scrollbar-track {
    background: #f8fafc !important;
    border-radius: 10px;
}

.librarian-inventory-report .table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 10px;
}

.librarian-inventory-report .table-responsive::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}

        @media print {
            @page {
                size: A4 landscape;
                margin: 12mm;
            }

            body {
                background: #fff !important;
            }

            .librarian-inventory-report .no-print,
            .main-sidebar,
            .main-header,
            .main-footer,
            .app-header,
            .app-sidebar {
                display: none !important;
            }

            .content-wrapper,
            .app-content,
            .content {
                margin: 0 !important;
                padding: 0 !important;
                background: #fff !important;
            }

            .librarian-inventory-report .report-card {
                box-shadow: none !important;
                border: none !important;
            }

            .librarian-inventory-report .summary-card {
                border: 1px solid #ddd;
            }

            .librarian-inventory-report .table {
                font-size: 10px;
            }

            .librarian-inventory-report .table thead th {
                background: #e2e8f0 !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .librarian-inventory-report .table tbody tr,
            .librarian-inventory-report .table tbody td {
                background: #fff !important;
            }

            .librarian-inventory-report .report-status {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            .librarian-inventory-report .pagination {
                display: none !important;
            }

        }
    </style>

    {{-- School report heading --}}
    <div class="report-card school-heading mb-4">
        <div class="school-name">
            {{ $school?->name ?? 'School Name' }}
        </div>

        <div class="report-title">
            LIBRARY BOOK INVENTORY REPORT
        </div>

        <div class="report-meta">
            Generated on {{ now()->format('d F Y, h:i A') }}
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4 no-print">

        <div class="col-md-6 col-xl">
            <div class="report-card summary-card">
                <div class="summary-label">Total Book Titles</div>
                <div class="summary-value">{{ number_format($totalBooks) }}</div>
            </div>
        </div>

        <div class="col-md-6 col-xl">
            <div class="report-card summary-card">
                <div class="summary-label">Total Copies</div>
                <div class="summary-value">{{ number_format($totalCopies) }}</div>
            </div>
        </div>

        <div class="col-md-6 col-xl">
            <div class="report-card summary-card">
                <div class="summary-label">Available Copies</div>
                <div class="summary-value">{{ number_format($availableCopies) }}</div>
            </div>
        </div>

        <div class="col-md-6 col-xl">
            <div class="report-card summary-card">
                <div class="summary-label">Issued Copies</div>
                <div class="summary-value">{{ number_format($issuedCopies) }}</div>
            </div>
        </div>

        <div class="col-md-6 col-xl">
            <div class="report-card summary-card">
                <div class="summary-label">Inactive Titles</div>
                <div class="summary-value">{{ number_format($inactiveTitles) }}</div>
            </div>
        </div>

    </div>

    {{-- Filters and report actions --}}
    <div class="report-card p-3 mb-4 no-print">
        <form method="GET"
              action="{{ route($reportRoutePrefix . 'inventory') }}"

            <div class="row g-3 align-items-end">

                <div class="col-lg-4 col-md-6">
                    <label class="form-label" for="search">
                        Search Books
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Book title, ISBN, author or category"
                    >
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label" for="category_id">
                        Category
                    </label>

                    <select name="category_id" id="category_id"
                            class="form-select">
                        <option value="">All Categories</option>

                        @foreach($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ (string) request('category_id') === (string) $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label" for="status">
                        Availability
                    </label>

                    <select name="status" id="status" class="form-select">
                        <option value="">All Books</option>
                        <option value="available"
                            {{ request('status') === 'available' ? 'selected' : '' }}>
                            Available
                        </option>
                        <option value="out_of_stock"
                            {{ request('status') === 'out_of_stock' ? 'selected' : '' }}>
                            Out of Stock
                        </option>
                        <option value="inactive"
                            {{ request('status') === 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-lg-3 col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Filter
                    </button>

                    <a href="{{ route($reportRoutePrefix . 'inventory') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>

                    <button type="button" onclick="window.print()"
                            class="btn btn-outline-dark">
                        <i class="bi bi-printer me-1"></i> Print
                    </button>
                </div>

            </div>
        </form>
    </div>

    {{-- Inventory table --}}
    <div class="report-card">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 border-bottom">
            <div>
                <h5 class="fw-semibold mb-1">Book Inventory Details</h5>
                <small class="text-muted">
                    Showing {{ $books->firstItem() ?? 0 }}
                    to {{ $books->lastItem() ?? 0 }}
                    of {{ $books->total() }} matching book titles
                </small>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover mb-0">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>ISBN</th>
                        <th>Book Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Publisher</th>
                        <th>Total Copies</th>
                        <th>Available</th>
                        <th>Issued</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($books as $book)
                        <tr>
                            <td>{{ $books->firstItem() + $loop->index }}</td>

                            <td>{{ $book->isbn ?: '—' }}</td>

                            <td class="fw-semibold">
                                {{ $book->title }}
                            </td>

                            <td>
                                {{ $book->category?->name ?? '—' }}
                            </td>

                            <td>
                                {{ $book->author?->name ?? '—' }}
                            </td>

                            <td>
                                {{ $book->publisher?->name ?? '—' }}
                            </td>

                            <td>{{ number_format($book->total_copies) }}</td>

                            <td>{{ number_format($book->available_copies) }}</td>

                            <td>
                                {{ number_format(max(0, $book->total_copies - $book->available_copies)) }}
                            </td>

                            <td>
                                @if(!$book->is_active)
                                    <span class="report-status status-inactive">
                                        Inactive
                                    </span>
                                @elseif($book->available_copies > 0)
                                    <span class="report-status status-available">
                                        Available
                                    </span>
                                @else
                                    <span class="report-status status-out">
                                        Out of Stock
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="bi bi-journal-x fs-2 text-muted"></i>

                                <p class="fw-semibold mt-2 mb-1">
                                    No books found
                                </p>

                                <small class="text-muted">
                                    Try changing your search or filters.
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3 no-print">
            <small class="text-muted">
                Page {{ $books->currentPage() }} of {{ $books->lastPage() }}
            </small>

            {{ $books->links('pagination::bootstrap-5') }}
        </div>

    </div>

    {{-- Report footer --}}
    <div class="text-center mt-4 mb-3 text-muted" style="font-size: 12px;">
        Official School Library Record |
        Generated {{ now()->format('d/m/Y') }}
    </div>

</div>

<a href="{{ route($reportRoutePrefix . 'inventory.pdf', request()->query()) }}"
   class="btn btn-danger">
    <i class="bi bi-file-earmark-pdf"></i>
    Export PDF
</a>

<a href="{{ route($reportRoutePrefix . 'inventory.excel', request()->query()) }}"
   class="btn btn-success">
    <i class="bi bi-file-earmark-excel"></i>
    Export Excel
</a>

@endsection
