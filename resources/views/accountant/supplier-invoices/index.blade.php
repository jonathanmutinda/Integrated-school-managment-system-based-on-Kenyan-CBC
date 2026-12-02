
@extends('accountant.layouts.app')

@section('title', 'Supplier Invoices')
@section('page-title', 'Supplier Invoices')

@section('content')

<style>
    .invoice-page {
        color: #334155;
    }

    .invoice-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .invoice-stat {
        padding: 19px;
        height: 100%;
    }

    .invoice-stat-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .invoice-stat-value {
        color: #0f172a;
        font-size: 23px;
        font-weight: 700;
    }

    .invoice-stat-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
        background: #eff6ff;
        color: #2563eb;
    }

    .invoice-heading {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }

    .invoice-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 7px;
    }

    .invoice-input {
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        min-height: 42px;
        font-size: 14px;
    }

    .invoice-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 14px 12px;
        white-space: nowrap;
    }

    .invoice-table td {
        padding: 14px 12px;
        vertical-align: middle;
        font-size: 13px;
        color: #475569;
    }

    .invoice-number {
        color: #1e293b;
        font-weight: 700;
    }

    .invoice-status {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .invoice-status.paid {
        background: #dcfce7;
        color: #166534;
    }

    .invoice-status.unpaid {
        background: #fee2e2;
        color: #991b1b;
    }

    .invoice-status.partial {
        background: #fef3c7;
        color: #92400e;
    }

    .invoice-status.overdue {
        background: #fee2e2;
        color: #991b1b;
    }

    .invoice-btn {
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 14px;
    }

    .invoice-empty {
        padding: 45px 15px !important;
        text-align: center;
        color: #94a3b8 !important;
    }
</style>

<div class="invoice-page">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4 col-xl">
            <div class="invoice-card invoice-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="invoice-stat-label">Total Invoices</div>
                        <div class="invoice-stat-value">
                            {{ number_format($totalInvoices) }}
                        </div>
                    </div>
                    <div class="invoice-stat-icon">
                        <i class="bi bi-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-xl">
            <div class="invoice-card invoice-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="invoice-stat-label">Invoice Value</div>
                        <div class="invoice-stat-value">
                            {{ number_format($totalAmount, 2) }}
                        </div>
                    </div>
                    <div class="invoice-stat-icon">
                        <i class="bi bi-cash-stack"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-xl">
            <div class="invoice-card invoice-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="invoice-stat-label">Total Paid</div>
                        <div class="invoice-stat-value text-success">
                            {{ number_format($totalPaid, 2) }}
                        </div>
                    </div>
                    <div class="invoice-stat-icon" style="background:#dcfce7;color:#15803d;">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-xl">
            <div class="invoice-card invoice-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="invoice-stat-label">Outstanding</div>
                        <div class="invoice-stat-value text-primary">
                            {{ number_format($totalOutstanding, 2) }}
                        </div>
                    </div>
                    <div class="invoice-stat-icon">
                        <i class="bi bi-wallet2"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-xl">
            <div class="invoice-card invoice-stat">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="invoice-stat-label">Overdue</div>
                        <div class="invoice-stat-value text-danger">
                            {{ number_format($overdueAmount, 2) }}
                        </div>
                    </div>
                    <div class="invoice-stat-icon" style="background:#fee2e2;color:#dc2626;">
                        <i class="bi bi-exclamation-triangle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- INVOICE REGISTER --}}
    <div class="invoice-card">

        <div class="p-3 p-md-4 border-bottom">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">

                <div>
                    <h5 class="invoice-heading mb-1">Supplier Invoice Register</h5>
                    <div class="text-muted small">
                        Track supplier invoices, payments and outstanding balances.
                    </div>
                </div>

                <a href="{{ route('accountant.supplier-invoices.create') }}"
                   class="btn btn-primary invoice-btn">
                    <i class="bi bi-plus-lg me-1"></i>
                    Record Invoice
                </a>

            </div>
        </div>

        {{-- FILTERS --}}
        <div class="p-3 p-md-4 border-bottom">

            <form method="GET" action="{{ route('accountant.supplier-invoices.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-7">
                        <label class="invoice-label">Search Invoices</label>
                        <input type="text"
                               name="search"
                               class="form-control invoice-input"
                               value="{{ $search }}"
                               placeholder="Invoice number, supplier or description...">
                    </div>

                    <div class="col-md-3">
                        <label class="invoice-label">Invoice Status</label>
                        <select name="status" class="form-select invoice-input">
                            <option value="">All Statuses</option>
                            <option value="unpaid" {{ $status === 'unpaid' ? 'selected' : '' }}>Unpaid</option>
                            <option value="partial" {{ $status === 'partial' ? 'selected' : '' }}>Partially Paid</option>
                            <option value="paid" {{ $status === 'paid' ? 'selected' : '' }}>Paid</option>
                            <option value="overdue" {{ $status === 'overdue' ? 'selected' : '' }}>Overdue</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary invoice-btn flex-grow-1">
                            <i class="bi bi-search"></i>
                            Search
                        </button>

                        <a href="{{ route('accountant.supplier-invoices.index') }}"
                           class="btn btn-light border invoice-btn"
                           title="Reset filters">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    </div>

                </div>

            </form>

        </div>

        {{-- TABLE --}}
        <div class="table-responsive">

            <table class="table table-hover mb-0 invoice-table">

                <thead>
                    <tr>
                        <th>Invoice</th>
                        <th>Supplier</th>
                        <th>Invoice Date</th>
                        <th>Due Date</th>
                        <th>Total Amount</th>
                        <th>Paid</th>
                        <th>Balance</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($invoices as $invoice)

                        @php
                            $isOverdue = $invoice->balance_amount > 0
                                && $invoice->due_date
                                && $invoice->due_date->isPast()
                                && !$invoice->due_date->isToday();

                            $displayStatus = $isOverdue
                                ? 'overdue'
                                : $invoice->status;
                        @endphp

                        <tr>

                            <td>
                                <div class="invoice-number">
                                    {{ $invoice->invoice_number }}
                                </div>
                                <div class="text-muted small">
                                    {{ $invoice->reference ?: 'No reference' }}
                                </div>
                            </td>

                            <td>
                                <strong class="text-dark">
                                    {{ $invoice->supplier->name }}
                                </strong>
                            </td>

                            <td>{{ $invoice->invoice_date->format('d M Y') }}</td>

                            <td>
                                {{ $invoice->due_date?->format('d M Y') ?? '—' }}
                            </td>

                            <td class="fw-semibold">
                                {{ number_format($invoice->total_amount, 2) }}
                            </td>

                            <td class="text-success">
                                {{ number_format($invoice->amount_paid, 2) }}
                            </td>

                            <td class="fw-semibold text-primary">
                                {{ number_format($invoice->balance_amount, 2) }}
                            </td>

                            <td>
                                <span class="invoice-status {{ $displayStatus }}">
                                    {{ ucfirst($displayStatus) }}
                                </span>
                            </td>

                            <td class="text-end">
                                <a href="{{ route('accountant.supplier-invoices.show', $invoice->id) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="View invoice">
                                    <i class="bi bi-eye"></i>
                                    View
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="invoice-empty">
                                <i class="bi bi-receipt fs-1 d-block mb-3"></i>
                                <strong>No supplier invoices found</strong>
                                <div class="small mt-1">
                                    Record your first supplier invoice to get started.
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($invoices->hasPages())
            <div class="p-3 border-top">
                {{ $invoices->links() }}
            </div>
        @endif

        <div class="px-3 pb-3 text-muted small">
            Showing {{ $invoices->firstItem() ?? 0 }}
            to {{ $invoices->lastItem() ?? 0 }}
            of {{ $invoices->total() }} invoices
        </div>

    </div>

</div>

@endsection
