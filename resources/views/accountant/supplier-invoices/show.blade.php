@extends('accountant.layouts.app')

@section('title', 'Invoice Details')
@section('page-title', 'Invoice Details')

@section('content')

<style>
    .invoice-detail-page {
        color: #334155;
    }

    .invoice-detail-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .invoice-detail-heading {
        color: #1e293b;
        font-size: 18px;
        font-weight: 700;
    }

    .invoice-detail-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 5px;
        text-transform: uppercase;
    }

    .invoice-detail-value {
        color: #1e293b;
        font-size: 14px;
        font-weight: 600;
    }

    .invoice-detail-section {
        color: #1e293b;
        font-size: 14px;
        font-weight: 700;
        padding-bottom: 12px;
        margin-bottom: 18px;
        border-bottom: 1px solid #e5eaf1;
    }

    .invoice-detail-stat {
        padding: 18px;
        height: 100%;
        background: #f8fafc;
        border: 1px solid #e5eaf1;
        border-radius: 10px;
    }

    .invoice-detail-stat-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .invoice-detail-stat-value {
        color: #0f172a;
        font-size: 22px;
        font-weight: 800;
    }

    .invoice-detail-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        padding: 13px;
        white-space: nowrap;
    }

    .invoice-detail-table td {
        padding: 13px;
        font-size: 13px;
        color: #475569;
        vertical-align: middle;
    }

    .invoice-detail-btn {
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        padding: 9px 14px;
    }

    .invoice-detail-status {
        display: inline-block;
        padding: 6px 11px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .invoice-detail-status.paid {
        background: #dcfce7;
        color: #166534;
    }

    .invoice-detail-status.unpaid {
        background: #fee2e2;
        color: #991b1b;
    }

    .invoice-detail-status.partial {
        background: #fef3c7;
        color: #92400e;
    }

    .invoice-detail-status.overdue {
        background: #fee2e2;
        color: #991b1b;
    }
</style>

@php
    $isOverdue = $invoice->balance_amount > 0
        && $invoice->due_date
        && $invoice->due_date->lt(today());

    $displayStatus = $isOverdue ? 'overdue' : $invoice->status;
@endphp

<div class="invoice-detail-page">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

        <a href="{{ route('accountant.supplier-invoices.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Supplier Invoices
        </a>

        <span class="invoice-detail-status {{ $displayStatus }}">
            {{ ucfirst($displayStatus) }}
        </span>

    </div>

    {{-- INVOICE SUMMARY --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="invoice-detail-stat">
                <div class="invoice-detail-stat-label">Invoice Total</div>
                <div class="invoice-detail-stat-value">
                    KES {{ number_format($invoice->total_amount, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="invoice-detail-stat">
                <div class="invoice-detail-stat-label">Amount Paid</div>
                <div class="invoice-detail-stat-value text-success">
                    KES {{ number_format($invoice->amount_paid, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="invoice-detail-stat">
                <div class="invoice-detail-stat-label">Outstanding Balance</div>
                <div class="invoice-detail-stat-value text-primary">
                    KES {{ number_format($invoice->balance_amount, 2) }}
                </div>
            </div>
        </div>

    </div>

    {{-- INVOICE INFORMATION --}}
    <div class="invoice-detail-card mb-4">

        <div class="p-3 p-md-4 border-bottom">
            <h5 class="invoice-detail-heading mb-1">
                <i class="bi bi-receipt text-primary me-2"></i>
                Invoice {{ $invoice->invoice_number }}
            </h5>

            <p class="text-muted small mb-0">
                Supplier invoice information and payment status.
            </p>
        </div>

        <div class="p-3 p-md-4">

            <div class="invoice-detail-section">
                <i class="bi bi-building text-primary me-2"></i>
                Supplier Information
            </div>

            <div class="row g-4 mb-4">

                <div class="col-md-6">
                    <div class="invoice-detail-label">Supplier Name</div>
                    <div class="invoice-detail-value">
                        {{ $invoice->supplier->name }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="invoice-detail-label">Supplier Code</div>
                    <div class="invoice-detail-value">
                        {{ $invoice->supplier->supplier_code }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="invoice-detail-label">Contact Person</div>
                    <div class="invoice-detail-value">
                        {{ $invoice->supplier->contact_person ?: '—' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="invoice-detail-label">Phone</div>
                    <div class="invoice-detail-value">
                        {{ $invoice->supplier->phone ?: '—' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="invoice-detail-label">Email</div>
                    <div class="invoice-detail-value">
                        {{ $invoice->supplier->email ?: '—' }}
                    </div>
                </div>

            </div>

            <div class="invoice-detail-section">
                <i class="bi bi-file-earmark-text text-primary me-2"></i>
                Invoice Information
            </div>

            <div class="row g-4 mb-4">

                <div class="col-md-4">
                    <div class="invoice-detail-label">Invoice Number</div>
                    <div class="invoice-detail-value">
                        {{ $invoice->invoice_number }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="invoice-detail-label">Reference</div>
                    <div class="invoice-detail-value">
                        {{ $invoice->reference ?: '—' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="invoice-detail-label">Invoice Date</div>
                    <div class="invoice-detail-value">
                        {{ $invoice->invoice_date->format('d M Y') }}
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="invoice-detail-label">Due Date</div>
                    <div class="invoice-detail-value">
                        {{ $invoice->due_date?->format('d M Y') ?? 'Not specified' }}
                    </div>
                </div>

                <div class="col-md-8">
                    <div class="invoice-detail-label">Description</div>
                    <div class="invoice-detail-value">
                        {{ $invoice->description }}
                    </div>
                </div>

            </div>

            <div class="invoice-detail-section">
                <i class="bi bi-calculator text-primary me-2"></i>
                Financial Breakdown
            </div>

            <div class="table-responsive">
                <table class="table table-bordered mb-0">
                    <tbody>
                        <tr>
                            <td class="text-muted">Subtotal</td>
                            <td class="text-end fw-semibold">
                                KES {{ number_format($invoice->subtotal, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="text-muted">Tax Amount</td>
                            <td class="text-end fw-semibold">
                                KES {{ number_format($invoice->tax_amount, 2) }}
                            </td>
                        </tr>

                        <tr class="table-light">
                            <td class="fw-bold">Invoice Total</td>
                            <td class="text-end fw-bold">
                                KES {{ number_format($invoice->total_amount, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="text-muted">Amount Paid</td>
                            <td class="text-end text-success fw-semibold">
                                KES {{ number_format($invoice->amount_paid, 2) }}
                            </td>
                        </tr>

                        <tr>
                            <td class="fw-bold">Outstanding Balance</td>
                            <td class="text-end text-primary fw-bold">
                                KES {{ number_format($invoice->balance_amount, 2) }}
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            @if($invoice->notes)
                <div class="mt-4">
                    <div class="invoice-detail-label">Additional Notes</div>
                    <p class="mb-0">{{ $invoice->notes }}</p>
                </div>
            @endif

        </div>

    </div>

    {{-- PAYMENT HISTORY --}}
    <div class="invoice-detail-card">

        <div class="p-3 p-md-4 border-bottom">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">

                <div>
                    <h5 class="invoice-detail-heading mb-1">
                        <i class="bi bi-cash-stack text-primary me-2"></i>
                        Payment History
                    </h5>

                    <p class="text-muted small mb-0">
                        Payments recorded against this supplier invoice.
                    </p>
                </div>

                @if($invoice->balance_amount > 0)
                    <span class="badge bg-warning-subtle text-warning-emphasis">
                        Payment recording will be enabled in the next step.
                    </span>
                @endif

            </div>
        </div>

        <div class="table-responsive">

            <table class="table table-hover mb-0 invoice-detail-table">

                <thead>
                    <tr>
                        <th>Payment Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Transaction Reference</th>
                        <th>Receipt Number</th>
                        <th>Recorded By</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($invoice->payments as $payment)

                        <tr>
                            <td>{{ $payment->payment_date->format('d M Y') }}</td>

                            <td class="fw-semibold text-success">
                                KES {{ number_format($payment->amount, 2) }}
                            </td>

                            <td>{{ ucwords(str_replace('_', ' ', $payment->payment_method)) }}</td>

                            <td>{{ $payment->transaction_reference ?: '—' }}</td>

                            <td>{{ $payment->receipt_number ?: '—' }}</td>

                            <td>{{ $payment->recorder->name ?? '—' }}</td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                <i class="bi bi-cash-stack fs-3 d-block mb-2"></i>
                                No payments have been recorded for this invoice.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
