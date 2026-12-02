@extends('accountant.layouts.app')

@section('title', 'Chart of Accounts')
@section('page-title', 'Chart of Accounts')

@section('content')

<style>
    .coa-page {
        color: #334155;
    }

    .coa-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 13px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .coa-stat {
        padding: 20px;
        height: 100%;
    }

    .coa-stat-label {
        font-size: 12px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .5px;
    }

    .coa-stat-value {
        font-size: 27px;
        font-weight: 750;
        color: #172554;
        margin-top: 8px;
    }

    .coa-stat-icon {
        width: 43px;
        height: 43px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .coa-heading {
        font-size: 17px;
        font-weight: 700;
        color: #1e293b;
    }

    .coa-muted {
        color: #64748b;
        font-size: 13px;
    }

    .coa-filter-label {
        font-size: 12px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 7px;
    }

    .coa-control {
        min-height: 42px;
        border: 1px solid #dbe3ed;
        border-radius: 8px;
        font-size: 13px;
        color: #334155;
    }

    .coa-control:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59,130,246,.10);
    }

    .coa-btn {
        min-height: 41px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 16px;
    }

    .coa-table {
        min-width: 1050px;
    }

    .coa-table thead th {
        background: #f8fafc;
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 14px 16px;
        white-space: nowrap;
        border-bottom: 1px solid #e8edf3;
    }

    .coa-table tbody td {
        padding: 14px 16px;
        vertical-align: middle;
        font-size: 13px;
        border-bottom: 1px solid #f1f5f9;
    }

    .coa-code {
        font-weight: 700;
        color: #2563eb;
    }

    .coa-account-name {
        font-weight: 650;
        color: #1e293b;
    }

    .coa-badge {
        display: inline-flex;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .type-asset { background: #dbeafe; color: #1d4ed8; }
    .type-liability { background: #fee2e2; color: #b91c1c; }
    .type-equity { background: #ede9fe; color: #6d28d9; }
    .type-income { background: #dcfce7; color: #15803d; }
    .type-expense { background: #ffedd5; color: #c2410c; }

    .status-active { background: #dcfce7; color: #15803d; }
    .status-inactive { background: #f1f5f9; color: #64748b; }

    .coa-empty {
        padding: 45px 20px;
        text-align: center;
        color: #64748b;
    }

    .coa-empty i {
        font-size: 35px;
        display: block;
        margin-bottom: 12px;
        color: #94a3b8;
    }

    .coa-pagination nav {
        display: flex;
        justify-content: flex-end;
    }

    .coa-actions {
        display: flex;
        gap: 6px;
        white-space: nowrap;
    }

    .coa-actions .btn {
        font-size: 12px;
        border-radius: 7px;
    }

    @media(max-width: 767px) {
        .coa-stat-value { font-size: 23px; }
    }
</style>

<div class="container-fluid coa-page">

    {{-- Page heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">

        <div>
            <span class="text-primary fw-bold small">ACCOUNTING MANAGEMENT</span>

            <h4 class="fw-bold mt-1 mb-1">Chart of Accounts</h4>

            <p class="coa-muted mb-0">
                Manage your school's financial accounts and account categories.
            </p>
        </div>

        <a href="{{ route('accountant.accounting.chart.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle me-1"></i>
            Add New Account
        </a>

    </div>

    {{-- Notifications --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please check the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-4 col-md-6">
            <div class="coa-card coa-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="coa-stat-label">Total Accounts</div>
                        <div class="coa-stat-value">
                            {{ number_format($totalAccounts) }}
                        </div>
                    </div>

                    <div class="coa-stat-icon bg-primary-subtle text-primary">
                        <i class="bi bi-journal-bookmark"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="coa-card coa-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="coa-stat-label">Active Accounts</div>
                        <div class="coa-stat-value text-success">
                            {{ number_format($activeAccounts) }}
                        </div>
                    </div>

                    <div class="coa-stat-icon bg-success-subtle text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="coa-card coa-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="coa-stat-label">Inactive Accounts</div>
                        <div class="coa-stat-value text-secondary">
                            {{ number_format($inactiveAccounts) }}
                        </div>
                    </div>

                    <div class="coa-stat-icon bg-secondary-subtle text-secondary">
                        <i class="bi bi-pause-circle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Account category summary --}}
    <div class="row g-3 mb-4">

        @php
            $categories = [
                'asset' => ['Assets', 'bi-wallet2', 'primary'],
                'liability' => ['Liabilities', 'bi-credit-card', 'danger'],
                'equity' => ['Equity', 'bi-pie-chart', 'purple'],
                'income' => ['Income', 'bi-graph-up-arrow', 'success'],
                'expense' => ['Expenses', 'bi-graph-down-arrow', 'warning'],
            ];
        @endphp

        @foreach($categories as $key => $category)
            <div class="col-xl col-md-4 col-6">
                <div class="coa-card p-3 h-100">

                    <div class="coa-muted mb-2">
                        <i class="bi {{ $category[1] }} me-1"></i>
                        {{ $category[0] }}
                    </div>

                    <div class="fs-4 fw-bold text-dark">
                        {{ number_format($summary[$key] ?? 0) }}
                    </div>

                    <small class="text-muted">Accounts</small>

                </div>
            </div>
        @endforeach

    </div>

    {{-- Filters --}}
    <div class="coa-card p-3 p-md-4 mb-4">

        <div class="coa-heading mb-3">
            <i class="bi bi-funnel text-primary me-2"></i>
            Search and Filter Accounts
        </div>

        <form method="GET" action="{{ route('accountant.accounting.chart') }}">

            <div class="row g-3 align-items-end">

                <div class="col-lg-5 col-md-6">
                    <label class="coa-filter-label">Search Accounts</label>

                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           class="form-control coa-control"
                           placeholder="Search account code or name...">
                </div>

                <div class="col-lg-3 col-md-3">
                    <label class="coa-filter-label">Account Type</label>

                    <select name="type" class="form-select coa-control">
                        <option value="">All Account Types</option>

                        @foreach(['asset','liability','equity','income','expense'] as $type)
                            <option value="{{ $type }}"
                                @selected(request('type') === $type)>
                                {{ ucfirst($type) }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="col-lg-2 col-md-3">
                    <label class="coa-filter-label">Status</label>

                    <select name="status" class="form-select coa-control">
                        <option value="">All Statuses</option>

                        <option value="1"
                            @selected(request('status') === '1')>
                            Active
                        </option>

                        <option value="0"
                            @selected(request('status') === '0')>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-12 d-flex gap-2">

                    <button type="submit"
                            class="btn btn-primary coa-btn flex-grow-1">
                        <i class="bi bi-search"></i>
                        Search
                    </button>

                    <a href="{{ route('accountant.accounting.chart') }}"
                       class="btn btn-light border coa-btn"
                       title="Reset filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>

                </div>

            </div>

        </form>

    </div>

    {{-- Accounts table --}}
    <div class="coa-card overflow-hidden">

        <div class="p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center gap-2">

            <div>
                <div class="coa-heading">Account Register</div>

                <div class="coa-muted">
                    Showing {{ $accounts->firstItem() ?? 0 }}–{{ $accounts->lastItem() ?? 0 }}
                    of {{ $accounts->total() }} accounts
                </div>
            </div>

            <span class="badge bg-primary-subtle text-primary px-3 py-2">
                <i class="bi bi-database me-1"></i>
                School Accounts
            </span>

        </div>

        <div class="table-responsive">

            <table class="table coa-table mb-0">

                <thead>
                    <tr>
                        <th>Account Code</th>
                        <th>Account Name</th>
                        <th>Account Type</th>
                        <th>Parent Account</th>
                        <th>Normal Balance</th>
                        <th>Subaccounts</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($accounts as $account)

                        <tr>

                            <td>
                                <span class="coa-code">
                                    {{ $account->code }}
                                </span>
                            </td>

                            <td>
                                <div class="coa-account-name">
                                    {{ $account->name }}
                                </div>

                                @if($account->is_control)
                                    <small class="text-muted">
                                        Control account
                                    </small>
                                @endif
                            </td>

                            <td>
                                <span class="coa-badge type-{{ $account->account_type }}">
                                    {{ ucfirst($account->account_type) }}
                                </span>
                            </td>

                            <td>
                                {{ $account->parent?->name ?? '—' }}
                            </td>

                            <td class="text-capitalize">
                                {{ $account->normal_balance }}
                            </td>

                            <td>
                                {{ $account->children_count }}
                            </td>

                            <td>
                                <span class="coa-badge {{ $account->is_active ? 'status-active' : 'status-inactive' }}">
                                    {{ $account->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            {{-- Actions --}}
                            <td>
                                <div class="coa-actions">

                                    <a href="{{ route('accountant.accounting.chart.edit', $account->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="Edit Account">
                                        <i class="bi bi-pencil-square"></i>
                                        Edit
                                    </a>

                                    <form action="{{ route('accountant.accounting.chart.status', $account->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Are you sure you want to {{ $account->is_active ? 'deactivate' : 'activate' }} this account?');">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-sm {{ $account->is_active ? 'btn-outline-danger' : 'btn-outline-success' }}">

                                            <i class="bi {{ $account->is_active ? 'bi-pause-circle' : 'bi-check-circle' }}"></i>

                                            {{ $account->is_active ? 'Deactivate' : 'Activate' }}

                                        </button>

                                    </form>

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8">

                                <div class="coa-empty">
                                    <i class="bi bi-journal-x"></i>

                                    <strong>No accounts found</strong>

                                    <p class="mb-0 mt-2">
                                        Try changing your search or filter settings.
                                    </p>
                                </div>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($accounts->hasPages())
            <div class="p-3 border-top coa-pagination">
                {{ $accounts->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
