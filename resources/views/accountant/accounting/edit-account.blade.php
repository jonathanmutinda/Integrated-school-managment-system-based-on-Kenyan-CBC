@extends('accountant.layouts.app')

@section('title', 'Edit Account')
@section('page-title', 'Edit Account')

@section('content')

<style>
    .account-form-page {
        color: #334155;
    }

    .account-form-card {
        background: #fff;
        border: 1px solid #e8edf3;
        border-radius: 14px;
        padding: 28px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .account-form-page .form-label {
        font-weight: 600;
        color: #334155;
        margin-bottom: 8px;
    }

    .account-form-page .form-control,
    .account-form-page .form-select {
        min-height: 45px;
        border: 1px solid #dce3eb;
        border-radius: 8px;
        color: #334155;
        background: #fff;
    }

    .account-form-page .form-control:focus,
    .account-form-page .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .account-form-page textarea.form-control {
        min-height: 110px;
    }

    .account-form-page .section-heading {
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 20px;
    }

    .account-form-page .normal-balance-box {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px 15px;
        min-height: 45px;
        font-weight: 700;
    }

    .account-form-page .btn-primary {
        background: #2563eb;
        border-color: #2563eb;
        border-radius: 8px;
        padding: 10px 22px;
        font-weight: 600;
    }

    .account-form-page .btn-light {
        background: #fff;
        border: 1px solid #dce3eb;
        border-radius: 8px;
        padding: 10px 22px;
        font-weight: 600;
        color: #475569;
    }

    .account-form-page .required-mark {
        color: #dc2626;
    }
</style>

<div class="account-form-page">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
        <div>
            <span class="text-primary fw-semibold small">ACCOUNT MANAGEMENT</span>
            <h3 class="fw-bold mt-1 mb-1">Edit Account</h3>
            <p class="text-muted mb-0">
                Update the details of {{ $account->name }}.
            </p>
        </div>

        <a href="{{ route('accountant.accounting.chart') }}"
           class="btn btn-light">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Chart of Accounts
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('accountant.accounting.chart.update', $account->id) }}"
          method="POST">
        @csrf
        @method('PUT')

        <div class="account-form-card">

            <h5 class="section-heading">
                <i class="bi bi-pencil-square text-primary me-2"></i>
                Account Information
            </h5>

            <div class="row g-4">

                <div class="col-md-6">
                    <label for="code" class="form-label">
                        Account Code <span class="required-mark">*</span>
                    </label>

                    <input type="text"
                           name="code"
                           id="code"
                           class="form-control @error('code') is-invalid @enderror"
                           value="{{ old('code', $account->code) }}"
                           maxlength="30"
                           required>

                    @error('code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="name" class="form-label">
                        Account Name <span class="required-mark">*</span>
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $account->name) }}"
                           maxlength="255"
                           required>

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="account_type" class="form-label">
                        Account Type <span class="required-mark">*</span>
                    </label>

                    <select name="account_type"
                            id="account_type"
                            class="form-select @error('account_type') is-invalid @enderror"
                            required>

                        @foreach ([
                            'asset' => 'Asset',
                            'liability' => 'Liability',
                            'equity' => 'Equity',
                            'income' => 'Income',
                            'expense' => 'Expense'
                        ] as $value => $label)

                            <option value="{{ $value }}"
                                @selected(old('account_type', $account->account_type) === $value)>
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                    @error('account_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="sub_type" class="form-label">
                        Account Sub-Type
                    </label>

                    <input type="text"
                           name="sub_type"
                           id="sub_type"
                           class="form-control @error('sub_type') is-invalid @enderror"
                           value="{{ old('sub_type', $account->sub_type) }}"
                           maxlength="50">

                    @error('sub_type')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label">Normal Balance</label>

                    <div class="normal-balance-box">
                        <span id="normalBalance">
                            {{ ucfirst($account->normal_balance) }}
                        </span>
                    </div>

                    <div class="form-text">
                        Automatically determined by account type.
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="parent_id" class="form-label">
                        Parent Account
                    </label>

                    <select name="parent_id"
                            id="parent_id"
                            class="form-select @error('parent_id') is-invalid @enderror">

                        <option value="">No parent account (top-level)</option>

                        @foreach ($parentAccounts as $parent)
                            <option value="{{ $parent->id }}"
                                    data-type="{{ $parent->account_type }}"
                                    @selected((string) old('parent_id', $account->parent_id) === (string) $parent->id)>
                                {{ $parent->code }} - {{ $parent->name }}
                            </option>
                        @endforeach

                    </select>

                    @error('parent_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label for="description" class="form-label">
                        Account Description
                    </label>

                    <textarea name="description"
                              id="description"
                              class="form-control @error('description') is-invalid @enderror"
                              rows="4"
                              maxlength="1000">{{ old('description', $account->description) }}</textarea>

                    @error('description')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            <hr class="my-4">

            <div class="d-flex flex-wrap justify-content-end gap-2">

                <a href="{{ route('accountant.accounting.chart') }}"
                   class="btn btn-light">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-check-circle me-1"></i>
                    Save Changes
                </button>

            </div>

        </div>
    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const accountType = document.getElementById('account_type');
    const normalBalance = document.getElementById('normalBalance');
    const parentSelect = document.getElementById('parent_id');

    function updateAccountFields() {
        const type = accountType.value;

        if (type === 'asset' || type === 'expense') {
            normalBalance.textContent = 'Debit';
        } else {
            normalBalance.textContent = 'Credit';
        }

        Array.from(parentSelect.options).forEach(function (option) {
            if (!option.value) {
                return;
            }

            option.hidden = option.dataset.type !== type;
        });

        const selectedOption =
            parentSelect.options[parentSelect.selectedIndex];

        if (
            selectedOption &&
            selectedOption.value &&
            selectedOption.hidden
        ) {
            parentSelect.value = '';
        }
    }

    accountType.addEventListener('change', updateAccountFields);
    updateAccountFields();
});
</script>

@endsection
