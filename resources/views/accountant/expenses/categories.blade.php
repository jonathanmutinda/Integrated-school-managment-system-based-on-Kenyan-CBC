
@extends('accountant.layouts.app')

@section('title', 'Expense Categories')
@section('page-title', 'Expense Categories')

@section('content')

<style>
    .category-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 22px;
    }

    .category-heading {
        color: #1f2937;
        font-weight: 700;
    }

    .category-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .category-table td {
        vertical-align: middle;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="category-heading mb-1">Expense Categories</h4>

        <div class="text-muted small">
            View the expense accounts configured in your Chart of Accounts.
        </div>
    </div>

    <a href="{{ route('accountant.expenses.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Record Expense
    </a>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="category-panel">
            <div class="text-muted small fw-semibold">
                Total Categories
            </div>

            <h3 class="fw-bold mt-2 mb-0">
                {{ $categories->count() }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="category-panel">
            <div class="text-muted small fw-semibold">
                Active Categories
            </div>

            <h3 class="fw-bold text-success mt-2 mb-0">
                {{ $categories->where('is_active', true)->count() }}
            </h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="category-panel">
            <div class="text-muted small fw-semibold">
                Categories Used in Journals
            </div>

            <h3 class="fw-bold text-primary mt-2 mb-0">
                {{ $categories->where('journal_lines_count', '>', 0)->count() }}
            </h3>
        </div>
    </div>

</div>

<div class="category-panel">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="category-heading mb-0">Configured Categories</h5>

        <span class="badge bg-light text-dark">
            Chart of Accounts
        </span>
    </div>

    <div class="table-responsive">

        <table class="table table-hover category-table">

            <thead>
                <tr>
                    <th>Account Code</th>
                    <th>Category Name</th>
                    <th>Account Type</th>
                    <th>Journal Entries</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($categories as $category)

                    <tr>
                        <td class="fw-semibold">
                            {{ $category->code }}
                        </td>

                        <td>
                            {{ $category->name }}
                        </td>

                        <td>
                            <span class="badge bg-light text-dark">
                                {{ ucfirst($category->account_type) }}
                            </span>
                        </td>

                        <td>
                            {{ $category->journal_lines_count }}
                        </td>

                        <td>
                            @if($category->is_active)
                                <span class="badge bg-success">
                                    Active
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Inactive
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">
                            No expense categories have been configured.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="alert alert-info mt-3 mb-0">
        <i class="bi bi-info-circle me-2"></i>
        These categories are managed through the Chart of Accounts.
        Changes to account codes and names should be made there.
    </div>

</div>

@endsection
