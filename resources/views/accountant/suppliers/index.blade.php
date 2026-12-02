@extends('accountant.layouts.app')

@section('title', 'Suppliers')
@section('page-title', 'Suppliers')

@section('content')

<style>
    .supplier-page {
        color: #334155;
    }

    .supplier-card {
        background: #ffffff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .supplier-stat {
        padding: 20px;
        height: 100%;
    }

    .supplier-stat-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .supplier-stat-value {
        color: #0f172a;
        font-size: 26px;
        font-weight: 700;
    }

    .supplier-icon {
        width: 43px;
        height: 43px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        background: #eff6ff;
        color: #2563eb;
    }

    .supplier-heading {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }

    .supplier-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 7px;
    }

    .supplier-input {
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        min-height: 42px;
        font-size: 14px;
    }

    .supplier-input:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .supplier-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 14px 12px;
        white-space: nowrap;
    }

    .supplier-table td {
        padding: 14px 12px;
        vertical-align: middle;
        font-size: 13px;
        color: #475569;
    }

    .supplier-name {
        color: #1e293b;
        font-weight: 700;
    }

    .supplier-code {
        color: #64748b;
        font-size: 12px;
    }

    .supplier-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .supplier-status.active {
        background: #dcfce7;
        color: #166534;
    }

    .supplier-status.inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .supplier-btn {
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 14px;
    }

    .supplier-empty {
        padding: 45px 15px !important;
        text-align: center;
        color: #94a3b8 !important;
    }
</style>

<div class="supplier-page">

    {{-- SUCCESS MESSAGE --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- STATISTICS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="supplier-card supplier-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="supplier-stat-label">Total Suppliers</div>
                        <div class="supplier-stat-value">
                            {{ number_format($totalSuppliers) }}
                        </div>
                    </div>
                    <div class="supplier-icon">
                        <i class="bi bi-buildings"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="supplier-card supplier-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="supplier-stat-label">Active Suppliers</div>
                        <div class="supplier-stat-value">
                            {{ number_format($activeSuppliers) }}
                        </div>
                    </div>
                    <div class="supplier-icon" style="background:#dcfce7;color:#15803d;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="supplier-card supplier-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="supplier-stat-label">Inactive Suppliers</div>
                        <div class="supplier-stat-value">
                            {{ number_format($inactiveSuppliers) }}
                        </div>
                    </div>
                    <div class="supplier-icon" style="background:#fee2e2;color:#dc2626;">
                        <i class="bi bi-person-x"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- SUPPLIER LIST --}}
    <div class="supplier-card">

        <div class="p-3 p-md-4 border-bottom">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div>
                    <h5 class="supplier-heading mb-1">Supplier Directory</h5>
                    <div class="text-muted small">
                        Manage school suppliers and their contact information.
                    </div>
                </div>

                <a href="{{ route('accountant.suppliers.create') }}"
                   class="btn btn-primary supplier-btn">
                    <i class="bi bi-plus-lg me-1"></i>
                    Add Supplier
                </a>

            </div>
        </div>

        {{-- SEARCH AND FILTER --}}
        <div class="p-3 p-md-4 border-bottom">

            <form method="GET" action="{{ route('accountant.suppliers.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-7">
                        <label class="supplier-label">Search Suppliers</label>
                        <input type="text"
                               name="search"
                               class="form-control supplier-input"
                               value="{{ $search }}"
                               placeholder="Search by supplier name, code, phone or email...">
                    </div>

                    <div class="col-md-3">
                        <label class="supplier-label">Supplier Status</label>
                        <select name="status" class="form-select supplier-input">
                            <option value="">All Statuses</option>
                            <option value="active" {{ $status === 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive" {{ $status === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary supplier-btn flex-grow-1">
                            <i class="bi bi-search"></i>
                            Search
                        </button>

                        <a href="{{ route('accountant.suppliers.index') }}"
                           class="btn btn-light border supplier-btn"
                           title="Reset filters">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>

            </form>

        </div>

        {{-- TABLE --}}
        <div class="table-responsive">

            <table class="table table-hover mb-0 supplier-table">

                <thead>
                    <tr>
                        <th>Supplier</th>
                        <th>Contact Person</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Invoices</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($suppliers as $supplier)

                        <tr>

                            <td>
                                <div class="supplier-name">
                                    {{ $supplier->name }}
                                </div>
                                <div class="supplier-code">
                                    {{ $supplier->supplier_code }}
                                </div>
                            </td>

                            <td>{{ $supplier->contact_person ?: '—' }}</td>

                            <td>{{ $supplier->phone ?: '—' }}</td>

                            <td>{{ $supplier->email ?: '—' }}</td>

                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ $supplier->invoices_count }}
                                </span>
                            </td>

                            <td>
                                <span class="supplier-status {{ $supplier->status }}">
                                    {{ ucfirst($supplier->status) }}
                                </span>
                            </td>

                            <td class="text-end">

                                <a href="{{ route('accountant.suppliers.edit', $supplier->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit supplier">
                                    <i class="bi bi-pencil-square"></i>
                                </a>

                                <form action="{{ route('accountant.suppliers.status', $supplier->id) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to change this supplier status?')">
                                    @csrf
                                    @method('PATCH')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-secondary"
                                            title="Change supplier status">
                                        <i class="bi bi-arrow-repeat"></i>
                                    </button>
                                </form>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="supplier-empty">
                                <i class="bi bi-buildings fs-1 d-block mb-3"></i>
                                <strong>No suppliers found</strong>
                                <div class="small mt-1">
                                    Register your first supplier to get started.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- PAGINATION --}}
        @if($suppliers->hasPages())
            <div class="p-3 border-top">
                {{ $suppliers->links() }}
            </div>
        @endif

        <div class="px-3 pb-3 text-muted small">
            Showing {{ $suppliers->firstItem() ?? 0 }}
            to {{ $suppliers->lastItem() ?? 0 }}
            of {{ $suppliers->total() }} suppliers
        </div>

    </div>

</div>

@endsection
