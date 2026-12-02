@extends('accountant.layouts.app')

@section('title', 'Expense History')
@section('page-title', 'Expense History')

@section('content')

<style>
    .history-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 22px;
    }

    .history-heading {
        color: #1f2937;
        font-weight: 700;
    }

    .history-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        white-space: nowrap;
    }

    .history-table td {
        vertical-align: middle;
    }

    .history-number {
        font-weight: 700;
        color: #2563eb;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="history-heading mb-1">Expense History</h4>

        <div class="text-muted small">
            Review all expenses recorded by your school.
        </div>
    </div>

    <a href="{{ route('accountant.expenses.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle me-1"></i>
        Record Expense
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="bi bi-check-circle me-2"></i>
        {{ session('success') }}

        <button type="button"
                class="btn-close"
                data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- Summary cards --}}
<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="history-panel">
            <div class="text-muted small fw-semibold">
                Total Recorded Expenses
            </div>

            <h3 class="fw-bold text-primary mt-2 mb-0">
                KES {{ number_format($totalExpenses, 2) }}
            </h3>
        </div>
    </div>

    <div class="col-md-6">
        <div class="history-panel">
            <div class="text-muted small fw-semibold">
                Number of Expense Records
            </div>

            <h3 class="fw-bold mt-2 mb-0">
                {{ number_format($expenseCount) }}
            </h3>
        </div>
    </div>

</div>

{{-- Search and filters --}}
<div class="history-panel mb-4">

    <h5 class="history-heading mb-3">Search Expenses</h5>

    <form method="GET"
          action="{{ route('accountant.expenses.history') }}">

        <div class="row g-3 align-items-end">

            <div class="col-md-3">
                <label class="form-label fw-semibold">Search</label>

                <input type="text"
                       name="search"
                       class="form-control"
                       value="{{ request('search') }}"
                       placeholder="Expense number, payee or reference">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-semibold">Category</label>

                <select name="category_account_id" class="form-select">
                    <option value="">All Categories</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(request('category_account_id') == $category->id)>
                            {{ $category->code }} - {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold">Date From</label>

                <input type="date"
                       name="date_from"
                       class="form-control"
                       value="{{ request('date_from') }}">
            </div>

            <div class="col-md-2">
                <label class="form-label fw-semibold">Date To</label>

                <input type="date"
                       name="date_to"
                       class="form-control"
                       value="{{ request('date_to') }}">
            </div>

            <div class="col-md-2 d-flex gap-2">

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-search"></i>
                    Search
                </button>

                <a href="{{ route('accountant.expenses.history') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </div>

    </form>

</div>

{{-- Expense records --}}
<div class="history-panel">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="history-heading mb-0">Recorded Expenses</h5>

        <span class="text-muted small">
            {{ $expenses->total() }} records
        </span>
    </div>

    <div class="table-responsive">

        <table class="table table-hover history-table">

            <thead>
                <tr>
                    <th>Expense No.</th>
                    <th>Date</th>
                    <th>Category</th>
                    <th>Paid To</th>
                    <th>Payment Method</th>
                    <th>Amount</th>
                    <th>Recorded By</th>
                    <th>Journal Status</th>
                </tr>
            </thead>

            <tbody>

                @forelse($expenses as $expense)

                    <tr>
                        <td>
                            <span class="history-number">
                                {{ $expense->expense_number }}
                            </span>
                        </td>

                        <td>
                            {{ $expense->expense_date->format('d M Y') }}
                        </td>

                        <td>
                            {{ $expense->category?->name ?? 'Unknown category' }}
                        </td>

                        <td>
                            {{ $expense->payee ?: '—' }}
                        </td>

                        <td>
                            {{ strtoupper($expense->payment_method) }}
                        </td>

                        <td class="fw-bold">
                            KES {{ number_format((float) $expense->amount, 2) }}
                        </td>

                        <td>
                            {{ $expense->creator?->name ?? 'System' }}
                        </td>

                        <td>
                            @if($expense->journalEntry?->status === 'posted')
                                <span class="badge bg-success">
                                    Posted
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Not Posted
                                </span>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="text-center py-5">

                            <i class="bi bi-receipt text-muted"
                               style="font-size: 35px;"></i>

                            <h6 class="mt-3 fw-semibold">
                                No expenses found
                            </h6>

                            <p class="text-muted small">
                                Record an expense or change your search filters.
                            </p>

                            <a href="{{ route('accountant.expenses.create') }}"
                               class="btn btn-primary btn-sm">
                                Record First Expense
                            </a>

                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div class="mt-3">
        {{ $expenses->links() }}
    </div>

</div>

@endsection
