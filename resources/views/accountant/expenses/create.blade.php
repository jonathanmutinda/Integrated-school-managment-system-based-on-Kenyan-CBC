@extends('accountant.layouts.app')

@section('title', 'Record Expense')
@section('page-title', 'Record Expense')

@section('content')

<style>
    .expense-panel {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 25px;
        margin-bottom: 22px;
    }

    .expense-heading {
        font-weight: 700;
        color: #1f2937;
    }

    .expense-label {
        font-weight: 600;
        color: #374151;
        margin-bottom: 7px;
    }

    .expense-help {
        font-size: 12px;
        color: #64748b;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="expense-heading mb-1">Record New Expense</h4>
        <div class="text-muted small">
            Record school expenditure and post it to the accounting ledger.
        </div>
    </div>

    <a href="{{ route('accountant.expenses.history') }}"
       class="btn btn-outline-secondary">
        <i class="bi bi-clock-history me-1"></i>
        Expense History
    </a>
</div>

@if($errors->any())
    <div class="alert alert-danger">
        <strong>Please correct the following:</strong>
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form method="POST" action="{{ route('accountant.expenses.store') }}">
    @csrf

    <div class="expense-panel">

        <h5 class="expense-heading mb-4">
            <i class="bi bi-receipt text-primary me-2"></i>
            Expense Information
        </h5>

        <div class="row g-3">

            <div class="col-md-6">
                <label class="expense-label">Expense Date *</label>

                <input type="date"
                       name="expense_date"
                       class="form-control"
                       value="{{ old('expense_date', now()->toDateString()) }}"
                       max="{{ now()->toDateString() }}"
                       required>
            </div>

            <div class="col-md-6">
                <label class="expense-label">Expense Category *</label>

                <select name="category_account_id"
                        class="form-select"
                        required>
                    <option value="">Select expense category</option>

                    @foreach($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected(old('category_account_id') == $category->id)>
                            {{ $category->code }} - {{ $category->name }}
                        </option>
                    @endforeach
                </select>

                <div class="expense-help mt-1">
                    Select an existing expense account.
                </div>
            </div>

            <div class="col-md-6">
                <label class="expense-label">Amount (KES) *</label>

                <input type="number"
                       name="amount"
                       class="form-control"
                       min="0.01"
                       step="0.01"
                       value="{{ old('amount') }}"
                       placeholder="Enter amount"
                       required>
            </div>

            <div class="col-md-6">
                <label class="expense-label">Paid To / Supplier</label>

                <input type="text"
                       name="payee"
                       class="form-control"
                       value="{{ old('payee') }}"
                       maxlength="150"
                       placeholder="Enter recipient or supplier">
            </div>

            <div class="col-md-6">
                <label class="expense-label">Payment Method *</label>

                <select name="payment_method"
                        class="form-select"
                        required>
                    <option value="">Select payment method</option>

                    <option value="cash" @selected(old('payment_method') === 'cash')>
                        Cash
                    </option>

                    <option value="bank" @selected(old('payment_method') === 'bank')>
                        Bank Transfer
                    </option>

                    <option value="mpesa" @selected(old('payment_method') === 'mpesa')>
                        M-Pesa
                    </option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="expense-label">Paid From Account *</label>

                <select name="payment_account_id"
                        class="form-select"
                        required>
                    <option value="">Select payment account</option>

                    @foreach($paymentAccounts as $account)
                        <option value="{{ $account->id }}"
                            @selected(old('payment_account_id') == $account->id)>
                            {{ $account->code }} - {{ $account->name }}
                        </option>
                    @endforeach
                </select>

                <div class="expense-help mt-1">
                    Select the cash, bank or M-Pesa account used.
                </div>
            </div>

            <div class="col-md-12">
                <label class="expense-label">
                    Transaction Reference
                </label>

                <input type="text"
                       name="reference"
                       class="form-control"
                       value="{{ old('reference') }}"
                       maxlength="100"
                       placeholder="Receipt number, M-Pesa code or bank reference">
            </div>

            <div class="col-md-12">
                <label class="expense-label">Description / Purpose *</label>

                <textarea name="description"
                          class="form-control"
                          rows="4"
                          maxlength="2000"
                          required
                          placeholder="Explain what the school expenditure was for...">{{ old('description') }}</textarea>
            </div>

        </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mb-4">

        <a href="{{ route('accountant.dashboard') }}"
           class="btn btn-outline-secondary">
            Cancel
        </a>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-circle me-1"></i>
            Record and Post Expense
        </button>

    </div>

    <div class="alert alert-info">
        <i class="bi bi-info-circle me-2"></i>
        Submitting this form creates and posts a balanced journal entry.
        Please verify the amount, category and payment account before saving.
    </div>

</form>

@endsection
