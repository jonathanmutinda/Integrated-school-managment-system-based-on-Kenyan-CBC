@extends('layouts.adminlte')

@section('title', 'All Books')
@section('page_title', 'All Books')
@section('page_subtitle', 'View and manage your school library book inventory.')

@section('content')

<div class="container-fluid librarian-inventory-page">

    <style>
        .librarian-inventory-page {
            color: #344054;
        }

        .librarian-inventory-page .inventory-card,
        .librarian-inventory-page .inventory-table-card {
            background: #fff !important;
            border: 1px solid #e5eaf1 !important;
            border-radius: 12px;
        }

        .librarian-inventory-page .inventory-card .card-body {
            padding: 21px;
        }

        .librarian-inventory-page .inventory-label {
            color: #64748b;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .librarian-inventory-page .inventory-value {
            color: #172b4d;
            font-size: 27px;
            font-weight: 700;
            margin: 0;
        }

        .librarian-inventory-page .inventory-table-card .card-body {
            background: #fff !important;
            padding: 22px;
        }

        .librarian-inventory-page .filter-label {
            display: block;
            color: #344054;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .librarian-inventory-page .form-control,
        .librarian-inventory-page .form-select {
            min-height: 42px;
            border: 1px solid #d0d5dd;
            border-radius: 7px;
            background-color: #fff !important;
            color: #344054 !important;
            box-shadow: none;
        }

        .librarian-inventory-page .form-control:focus,
        .librarian-inventory-page .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, .12);
        }

        .librarian-inventory-page .table-responsive {
            background: #fff !important;
            overflow-x: auto;
            scrollbar-width: thin;
            scrollbar-color: #aab4c2 #f1f5f9;
        }

        .librarian-inventory-page .table-responsive::-webkit-scrollbar {
            height: 9px;
        }

        .librarian-inventory-page .table-responsive::-webkit-scrollbar-track {
            background: #f1f5f9;
        }

        .librarian-inventory-page .table-responsive::-webkit-scrollbar-thumb {
            background: #aab4c2;
            border-radius: 10px;
        }

        .librarian-inventory-page .inventory-table {
            width: 100%;
            min-width: 1250px;
            table-layout: fixed;
            margin-bottom: 0;
            background: #fff !important;
        }

        .librarian-inventory-page .inventory-table thead th {
            background: #f1f5f9 !important;
            color: #334155 !important;
            font-size: 13px;
            font-weight: 700;
            padding: 15px 12px;
            white-space: nowrap;
            border-bottom: 1px solid #dbe3ed;
        }

        .librarian-inventory-page .inventory-table tbody tr {
            background: #fff !important;
        }

        .librarian-inventory-page .inventory-table tbody td {
            background: #fff !important;
            color: #334155 !important;
            font-size: 14px;
            padding: 15px 12px;
            vertical-align: middle;
            border-bottom: 1px solid #edf0f5;
            overflow-wrap: anywhere;
        }

        .librarian-inventory-page .inventory-table th:nth-child(1),
        .librarian-inventory-page .inventory-table td:nth-child(1) {
            width: 65px;
        }

        .librarian-inventory-page .inventory-table th:nth-child(2),
        .librarian-inventory-page .inventory-table td:nth-child(2) {
            width: 220px;
        }

        .librarian-inventory-page .inventory-table th:nth-child(3),
        .librarian-inventory-page .inventory-table td:nth-child(3) {
            width: 155px;
        }

        .librarian-inventory-page .inventory-table th:nth-child(4),
        .librarian-inventory-page .inventory-table td:nth-child(4) {
            width: 145px;
        }

        .librarian-inventory-page .inventory-table th:nth-child(5),
        .librarian-inventory-page .inventory-table td:nth-child(5) {
            width: 140px;
        }

        .librarian-inventory-page .inventory-table th:nth-child(6),
        .librarian-inventory-page .inventory-table td:nth-child(6) {
            width: 110px;
        }

        .librarian-inventory-page .inventory-table th:nth-child(7),
        .librarian-inventory-page .inventory-table td:nth-child(7) {
            width: 110px;
        }

        .librarian-inventory-page .inventory-table th:nth-child(8),
        .librarian-inventory-page .inventory-table td:nth-child(8) {
            width: 120px;
        }

        .librarian-inventory-page .inventory-table th:nth-child(9),
        .librarian-inventory-page .inventory-table td:nth-child(9) {
            width: 120px;
        }

        .librarian-inventory-page .inventory-actions {
            display: flex;
            gap: 6px;
            white-space: nowrap;
        }

        .librarian-inventory-page .inventory-actions .btn {
            min-width: 34px;
        }

        .librarian-inventory-page .btn {
            min-height: 40px;
            border-radius: 7px;
            font-weight: 600;
        }

        .librarian-inventory-page .empty-state {
            text-align: center;
            padding: 55px 15px !important;
            color: #64748b !important;
        }

        .librarian-inventory-page .empty-state i {
            display: block;
            font-size: 35px;
            margin-bottom: 12px;
            color: #94a3b8;
        }

        .librarian-inventory-page .empty-state p {
            margin: 0;
        }

        @media (max-width: 767px) {
            .librarian-inventory-page .inventory-table-card .card-body {
                padding: 12px;
            }
        }
    </style>

    {{-- Page Actions --}}
    <div class="d-flex justify-content-end mb-4">
        @if(Route::has('librarian.inventory.create'))
            <a href="{{ route('librarian.inventory.create') }}"
               class="btn btn-primary px-4">
                <i class="bi bi-plus-lg me-1"></i>
                Add New Book
            </a>
        @endif
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card inventory-card shadow-sm h-100">
                <div class="card-body">
                    <div class="inventory-label">Total Titles</div>
                    <h3 class="inventory-value">
                        {{ $totalBooks ?? $books->total() }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card inventory-card shadow-sm h-100">
                <div class="card-body">
                    <div class="inventory-label">Total Copies</div>
                    <h3 class="inventory-value">
                        {{ $totalCopies ?? 0 }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card inventory-card shadow-sm h-100">
                <div class="card-body">
                    <div class="inventory-label">Available Copies</div>
                    <h3 class="inventory-value">
                        {{ $availableCopies ?? 0 }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card inventory-card shadow-sm h-100">
                <div class="card-body">
                    <div class="inventory-label">Issued Copies</div>
                    <h3 class="inventory-value">
                        {{ $issuedCopies ?? 0 }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Inventory Table --}}
    <div class="card inventory-table-card shadow-sm border-0">

        <div class="card-body">

            {{-- Search and Filters --}}
            <form method="GET"
                  action="{{ request()->url() }}"
                  class="mb-4">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-5 col-md-6">
                        <label for="search" class="filter-label">
                            Search Books
                        </label>

                        <input type="text"
                               name="search"
                               id="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Search by title, ISBN, author...">
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label for="category_id" class="filter-label">
                            Category
                        </label>

                        <select name="category_id"
                                id="category_id"
                                class="form-select">

                            <option value="">All Categories</option>

                            @foreach(($categories ?? []) as $category)
                                <option value="{{ $category->id }}"
                                    {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label for="status" class="filter-label">
                            Status
                        </label>

                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            <option value="active"
                                {{ request('status') === 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive"
                                {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1">
                            <i class="bi bi-search me-1"></i>
                            Search
                        </button>

                        <a href="{{ request()->url() }}"
                           class="btn btn-outline-secondary"
                           title="Reset filters">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>

            </form>

            {{-- Table --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle inventory-table">

                    <thead>
                        <tr>
                            <th>S/No.</th>
                            <th>Book Title</th>
                            <th>Author</th>
                            <th>Category</th>
                            <th>Publisher</th>
                            <th>Total Copies</th>
                            <th>Available</th>
                            <th>Shelf Location</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($books as $book)

                            <tr>
                                <td>
                                    {{ $books->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $book->title }}
                                    @if($book->isbn)
                                        <small class="d-block text-muted">
                                            ISBN: {{ $book->isbn }}
                                        </small>
                                    @endif
                                </td>

                                <td>
                                    {{ $book->author?->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $book->category?->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $book->publisher?->name ?? 'N/A' }}
                                </td>

                                <td>
                                    {{ $book->total_copies }}
                                </td>

                                <td>
                                    <span class="fw-semibold">
                                        {{ $book->available_copies }}
                                    </span>
                                </td>

                                <td>
                                    {{ $book->shelf_location ?: 'N/A' }}
                                </td>

                                <td>
                                    @if($book->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="inventory-actions">

                                        @if(Route::has('librarian.inventory.show'))
                                            <a href="{{ route('librarian.inventory.show', $book) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        @endif

                                        @if(Route::has('librarian.inventory.edit'))
                                            <a href="{{ route('librarian.inventory.edit', $book) }}"
                                               class="btn btn-sm btn-outline-secondary"
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>
                                        @endif

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="empty-state">
                                    <i class="bi bi-book"></i>
                                    <p>No books found in the library inventory.</p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $books->withQueryString()->links() }}
            </div>

        </div>
    </div>

</div>

@endsection
