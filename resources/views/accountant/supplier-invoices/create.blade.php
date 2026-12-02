
@extends('accountant.layouts.app')

@section('title', 'Record Supplier Invoice')
@section('page-title', 'Record Supplier Invoice')

@section('content')

<style>
    .invoice-form-page {
        color: #334155;
    }

    .invoice-form-card {
        background: #ffffff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .invoice-form-heading {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }

    .invoice-form-label {
        display: block;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .invoice-form-control {
        min-height: 43px;
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        font-size: 14px;
    }

    .invoice-form-control:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    textarea.invoice-form-control {
        min-height: 100px;
    }

    .invoice-form-section {
        color: #1e293b;
        font-size: 14px;
        font-weight: 700;
        padding-bottom: 10px;
        margin-bottom: 18px;
        border-bottom: 1px solid #e5eaf1;
    }

    .invoice-form-btn {
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .invoice-required {
        color: #dc2626;
    }

    .invoice-total-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 18px;
    }

    .invoice-total-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .invoice-total-value {
        color: #0f172a;
        font-size: 25px;
        font-weight: 800;
    }
</style>

<div class="invoice-form-page">

    <div class="mb-3">
        <a href="{{ route('accountant.supplier-invoices.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Supplier Invoices
        </a>
    </div>

    <div class="invoice-form-card">

        <div class="p-3 p-md-4 border-bottom">
            <h5 class="invoice-form-heading mb-1">
                <i class="bi bi-receipt-cutoff text-primary me-2"></i>
                Record Supplier Invoice
            </h5>

            <p class="text-muted small mb-0">
                Capture an invoice received from a registered supplier.
            </p>
        </div>

        <form method="POST" action="{{ route('accountant.supplier-invoices.store') }}">
            @csrf

            <div class="p-3 p-md-4">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please correct the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- SUPPLIER AND INVOICE INFORMATION --}}
                <div class="invoice-form-section">
                    <i class="bi bi-building me-2 text-primary"></i>
                    Supplier and Invoice Information
                </div>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="invoice-form-label">
                            Supplier <span class="invoice-required">*</span>
                        </label>

                        <select name="supplier_id"
                                class="form-select invoice-form-control @error('supplier_id') is-invalid @enderror"
                                required>
                            <option value="">Select Supplier</option>

                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}"
                                    {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->supplier_code }} - {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>

                        @error('supplier_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if($suppliers->isEmpty())
                            <small class="text-danger">
                                No active suppliers found.
                                <a href="{{ route('accountant.suppliers.create') }}">
                                    Register a supplier first.
                                </a>
                            </small>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label class="invoice-form-label">
                            Invoice Number <span class="invoice-required">*</span>
                        </label>

                        <input type="text"
                               name="invoice_number"
                               class="form-control invoice-form-control @error('invoice_number') is-invalid @enderror"
                               value="{{ old('invoice_number') }}"
                               placeholder="e.g. INV-2026-001"
                               required>

                        @error('invoice_number')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="invoice-form-label">Supplier Reference</label>

                        <input type="text"
                               name="reference"
                               class="form-control invoice-form-control @error('reference') is-invalid @enderror"
                               value="{{ old('reference') }}"
                               placeholder="Optional reference number">

                        @error('reference')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="invoice-form-label">
                            Description <span class="invoice-required">*</span>
                        </label>

                        <input type="text"
                               name="description"
                               class="form-control invoice-form-control @error('description') is-invalid @enderror"
                               value="{{ old('description') }}"
                               placeholder="e.g. Office stationery and printing paper"
                               required>

                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- DATES --}}
                <div class="invoice-form-section">
                    <i class="bi bi-calendar3 me-2 text-primary"></i>
                    Invoice Dates
                </div>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="invoice-form-label">
                            Invoice Date <span class="invoice-required">*</span>
                        </label>

                        <input type="date"
                               name="invoice_date"
                               class="form-control invoice-form-control @error('invoice_date') is-invalid @enderror"
                               value="{{ old('invoice_date', now()->toDateString()) }}"
                               required>

                        @error('invoice_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="invoice-form-label">Payment Due Date</label>

                        <input type="date"
                               name="due_date"
                               class="form-control invoice-form-control @error('due_date') is-invalid @enderror"
                               value="{{ old('due_date') }}">

                        @error('due_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- AMOUNTS --}}
                <div class="invoice-form-section">
                    <i class="bi bi-calculator me-2 text-primary"></i>
                    Invoice Amounts
                </div>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="invoice-form-label">
                            Subtotal (KES) <span class="invoice-required">*</span>
                        </label>

                        <input type="number"
                               name="subtotal"
                               id="subtotal"
                               step="0.01"
                               min="0.01"
                               class="form-control invoice-form-control @error('subtotal') is-invalid @enderror"
                               value="{{ old('subtotal') }}"
                               placeholder="0.00"
                               required>

                        @error('subtotal')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="invoice-form-label">Tax Amount (KES)</label>

                        <input type="number"
                               name="tax_amount"
                               id="tax_amount"
                               step="0.01"
                               min="0"
                               class="form-control invoice-form-control @error('tax_amount') is-invalid @enderror"
                               value="{{ old('tax_amount', '0.00') }}"
                               placeholder="0.00">

                        @error('tax_amount')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- TOTAL PREVIEW --}}
                <div class="invoice-total-box mb-4">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <div class="invoice-total-label">Invoice Total</div>
                            <div class="text-muted small">
                                Subtotal plus tax
                            </div>
                        </div>

                        <div class="invoice-total-value">
                            KES <span id="invoice_total">0.00</span>
                        </div>
                    </div>
                </div>

                {{-- NOTES --}}
                <div class="invoice-form-section">
                    <i class="bi bi-card-text me-2 text-primary"></i>
                    Additional Information
                </div>

                <div class="mb-3">
                    <label class="invoice-form-label">Notes</label>

                    <textarea name="notes"
                              class="form-control invoice-form-control @error('notes') is-invalid @enderror"
                              rows="4"
                              placeholder="Additional information about this invoice...">{{ old('notes') }}</textarea>

                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="p-3 p-md-4 border-top bg-light rounded-bottom d-flex flex-wrap justify-content-end gap-2">

                <a href="{{ route('accountant.supplier-invoices.index') }}"
                   class="btn btn-light border invoice-form-btn">
                    <i class="bi bi-x-circle me-1"></i>
                    Cancel
                </a>

                <button type="submit"
                        class="btn btn-primary invoice-form-btn"
                        {{ $suppliers->isEmpty() ? 'disabled' : '' }}>
                    <i class="bi bi-save me-1"></i>
                    Save Invoice
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const subtotalInput = document.getElementById('subtotal');
        const taxInput = document.getElementById('tax_amount');
        const totalDisplay = document.getElementById('invoice_total');

        function updateInvoiceTotal() {
            const subtotal = parseFloat(subtotalInput.value) || 0;
            const tax = parseFloat(taxInput.value) || 0;

            totalDisplay.textContent = (subtotal + tax).toLocaleString('en-KE', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
        }

        subtotalInput.addEventListener('input', updateInvoiceTotal);
        taxInput.addEventListener('input', updateInvoiceTotal);

        updateInvoiceTotal();
    });
</script>

@endsection
