@extends('layouts.adminlte')

@section('title', 'Book Categories')
@section('page_title', 'Book Categories')
@section('page_subtitle', 'Organise and manage your school library book categories.')

@push('styles')
<style>
    .librarian-categories-page {
        color: #263449;
    }

    .librarian-categories-page .category-card,
    .librarian-categories-page .category-table-card {
        background: #fff !important;
        border: 1px solid #e5eaf1 !important;
        border-radius: 12px;
    }

    .librarian-categories-page .category-card .card-body {
        padding: 22px;
    }

    .librarian-categories-page .summary-label {
        color: #64748b !important;
        font-size: 14px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .librarian-categories-page .summary-value {
        color: #172b4d !important;
        font-size: 27px;
        font-weight: 700;
        margin: 0;
    }

    .librarian-categories-page .category-table-card .card-body {
        background: #fff !important;
        padding: 22px;
    }

    .librarian-categories-page .form-label {
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .librarian-categories-page .form-control,
    .librarian-categories-page .form-select {
        min-height: 42px;
        border: 1px solid #dbe3ed;
        border-radius: 7px;
        color: #334155;
    }

    .librarian-categories-page .form-control:focus,
    .librarian-categories-page .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .12);
    }

    .librarian-categories-page .table-responsive {
        background: #fff !important;
        overflow-x: auto;
        scrollbar-width: thin;
        scrollbar-color: #aab4c2 #f1f5f9;
    }

    .librarian-categories-page .category-table {
        width: 100%;
        min-width: 850px;
        table-layout: fixed;
        margin-bottom: 0;
    }

    .librarian-categories-page .category-table thead th {
        background: #f1f5f9 !important;
        color: #334155 !important;
        font-size: 13px;
        font-weight: 700;
        padding: 15px 12px;
        white-space: nowrap;
        border-bottom: 1px solid #dbe3ed;
    }

    .librarian-categories-page .category-table tbody td {
        background: #fff !important;
        color: #334155 !important;
        font-size: 14px;
        padding: 15px 12px;
        vertical-align: middle;
        border-bottom: 1px solid #edf0f5;
        overflow-wrap: anywhere;
    }

    .librarian-categories-page .category-table th:nth-child(1),
    .librarian-categories-page .category-table td:nth-child(1) {
        width: 75px;
    }

    .librarian-categories-page .category-table th:nth-child(2),
    .librarian-categories-page .category-table td:nth-child(2) {
        width: 190px;
    }

    .librarian-categories-page .category-table th:nth-child(3),
    .librarian-categories-page .category-table td:nth-child(3) {
        width: 300px;
    }

    .librarian-categories-page .category-table th:nth-child(4),
    .librarian-categories-page .category-table td:nth-child(4) {
        width: 110px;
    }

    .librarian-categories-page .category-table th:nth-child(5),
    .librarian-categories-page .category-table td:nth-child(5) {
        width: 140px;
    }

    .librarian-categories-page .empty-state-cell {
        text-align: center;
        padding: 50px 15px !important;
        color: #64748b !important;
    }

    .librarian-categories-page .empty-state-cell i {
        display: block;
        font-size: 34px;
        color: #94a3b8;
        margin-bottom: 10px;
    }

    .librarian-categories-page .empty-state-cell p {
        margin: 0;
    }

    .librarian-categories-page .category-actions {
        display: flex;
        gap: 6px;
        white-space: nowrap;
    }

    .librarian-categories-page .category-add-button {
        font-size: 14px;
        font-weight: 600;
        padding: 10px 18px;
        border-radius: 7px;
    }

    @media (max-width: 767px) {
        .librarian-categories-page .category-table-card .card-body {
            padding: 12px;
        }

        .librarian-categories-page .category-card .card-body {
            padding: 16px;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid librarian-categories-page">

    {{-- Add Category Button --}}
    <div class="d-flex justify-content-end mb-4">
        <a href="{{ route('librarian.categories.create') }}"
           class="btn btn-primary category-add-button">
            <i class="bi bi-plus-lg me-1"></i>
            Add Category
        </a>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card category-card shadow-sm h-100">
                <div class="card-body">
                    <div class="summary-label">Total Categories</div>
                    <h3 class="summary-value">{{ $totalCategories ?? $categories->total() }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card category-card shadow-sm h-100">
                <div class="card-body">
                    <div class="summary-label">Active Categories</div>
                    <h3 class="summary-value">{{ $activeCategories ?? 0 }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card category-card shadow-sm h-100">
                <div class="card-body">
                    <div class="summary-label">Inactive Categories</div>
                    <h3 class="summary-value">{{ $inactiveCategories ?? 0 }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Categories Table --}}
    <div class="card category-table-card shadow-sm border-0">
        <div class="card-body">

            {{-- Search and Filter --}}
            <form method="GET"
                  action="{{ route('librarian.categories.index') }}"
                  class="row g-3 align-items-end mb-4">

                <div class="col-md-6">
                    <label for="search" class="form-label">Search Categories</label>
                    <input type="text"
                           name="search"
                           id="search"
                           class="form-control"
                           placeholder="Search by category name or description"
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active" @selected(request('status') === 'active')>Active</option>
                        <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i> Search
                    </button>

                    <a href="{{ route('librarian.categories.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </form>

            {{-- Feedback Messages --}}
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

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-hover align-middle category-table">

                    <thead>
                        <tr>
                            <th>S/No.</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($categories as $category)

                            <tr>
                                <td>{{ $categories->firstItem() + $loop->index }}</td>

                                <td class="fw-semibold">
                                    {{ $category->name }}
                                </td>

                                <td>
                                    {{ $category->description ?: 'N/A' }}
                                </td>

                                <td>
                                    @if($category->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">Inactive</span>
                                    @endif
                                </td>

                                <td>
                                    <div class="category-actions">

                                        <a href="{{ route('librarian.categories.edit', $category) }}"
                                           class="btn btn-sm btn-outline-secondary"
                                           title="Edit Category">
                                            <i class="bi bi-pencil"></i>
                                        </a>

                                        <form action="{{ route('librarian.categories.destroy', $category) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Are you sure you want to delete this category?');">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    title="Delete Category">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>

                                    </div>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-state-cell">
                                    <i class="bi bi-tags"></i>
                                    <p>No book categories found.</p>
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            {{-- Pagination --}}
            <div class="d-flex justify-content-end mt-3">
                {{ $categories->withQueryString()->links() }}
            </div>

        </div>
    </div>

</div>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mt-4">

    <div style="color: #495057; font-size: 14px; font-weight: 600;">
        Showing
        <span style="color: #212529;">{{ $categories->firstItem() ?? 0 }}</span>
        to
        <span style="color: #212529;">{{ $categories->lastItem() ?? 0 }}</span>
        of
        <span style="color: #212529;">{{ $categories->total() }}</span>
        categories
    </div>

    <div>
        {{ $categories->links() }}
    </div>

</div>

@endsection
