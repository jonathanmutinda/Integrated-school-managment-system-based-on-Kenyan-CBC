
@extends('accountant.layouts.app')

@section('title', 'Create Journal Entry')
@section('page-title', 'Create Journal Entry')

@section('content')

<style>
    .journal-form-page {
        color: #334155;
    }

    .journal-form-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        padding: 22px;
        box-shadow: 0 3px 12px rgba(15,23,42,.04);
        margin-bottom: 20px;
    }

    .journal-form-page .form-label {
        font-size: 13px;
        font-weight: 600;
        color: #334155;
    }

    .journal-form-page .form-control,
    .journal-form-page .form-select {
        min-height: 42px;
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        background: #fff;
    }

    .journal-form-page .form-control:focus,
    .journal-form-page .form-select:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37,99,235,.1);
    }

    .journal-lines-table {
        min-width: 850px;
    }

    .journal-lines-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        padding: 13px 10px;
        white-space: nowrap;
    }

    .journal-lines-table td {
        padding: 10px;
        vertical-align: middle;
    }

    .journal-total {
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
    }

    .balance-message {
        border-radius: 8px;
        padding: 12px 15px;
        font-weight: 600;
        font-size: 13px;
    }

    .balance-ok {
        background: #ecfdf5;
        color: #047857;
    }

    .balance-error {
        background: #fff7ed;
        color: #c2410c;
    }

    .journal-form-page .btn-primary {
        background: #2563eb;
        border-color: #2563eb;
        border-radius: 8px;
        font-weight: 600;
    }

    .journal-form-page .btn-outline-secondary {
        border-radius: 8px;
        font-weight: 600;
    }
</style>

<div class="journal-form-page">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h5 class="fw-bold mb-1">New Journal Entry</h5>
            <p class="text-muted small mb-0">
                Record a balanced double-entry financial transaction.
            </p>
        </div>

        <a href="{{ route('accountant.accounting.journals') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Journals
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

    <form method="POST"
          action="{{ route('accountant.accounting.journals.store') }}"
          id="journalForm">

        @csrf

        {{-- Journal information --}}
        <div class="journal-form-card">

            <h6 class="fw-bold mb-3">Journal Information</h6>

            <div class="row g-3">

                <div class="col-md-4">
                    <label class="form-label">Entry Date *</label>
                    <input type="date"
                           name="entry_date"
                           class="form-control"
                           value="{{ old('entry_date', now()->format('Y-m-d')) }}"
                           required>
                </div>

                <div class="col-md-4">
                    <label class="form-label">Reference Number</label>
                    <input type="text"
                           name="reference"
                           class="form-control"
                           value="{{ old('reference') }}"
                           placeholder="e.g. RCPT-001">
                </div>

                <div class="col-md-12">
                    <label class="form-label">Transaction Description *</label>
                    <textarea name="description"
                              class="form-control"
                              rows="2"
                              maxlength="1000"
                              required
                              placeholder="Describe the financial transaction">{{ old('description') }}</textarea>
                </div>

            </div>
        </div>

        {{-- Journal lines --}}
        <div class="journal-form-card">

            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                <div>
                    <h6 class="fw-bold mb-1">Journal Lines</h6>
                    <p class="text-muted small mb-0">
                        Each line must contain either a debit or a credit.
                    </p>
                </div>

                <button type="button"
                        class="btn btn-outline-primary btn-sm"
                        id="addLine">
                    <i class="bi bi-plus-circle"></i> Add Line
                </button>
            </div>

            <div class="table-responsive">

                <table class="table journal-lines-table" id="journalLinesTable">

                    <thead>
                        <tr>
                            <th style="width:27%">Account *</th>
                            <th style="width:25%">Description</th>
                            <th style="width:18%">Debit (KES)</th>
                            <th style="width:18%">Credit (KES)</th>
                            <th style="width:12%">Action</th>
                        </tr>
                    </thead>

                    <tbody id="journalLinesBody">

                        @php
                            $oldLines = old('lines', [
                                ['account_id' => '', 'description' => '', 'debit' => '', 'credit' => ''],
                                ['account_id' => '', 'description' => '', 'debit' => '', 'credit' => ''],
                            ]);
                        @endphp

                        @foreach($oldLines as $index => $line)
                            <tr class="journal-line">

                                <td>
                                    <select name="lines[{{ $index }}][account_id]"
                                            class="form-select account-select"
                                            required>
                                        <option value="">Select Account</option>

                                        @foreach($accounts as $account)
                                            <option value="{{ $account->id }}"
                                                {{ (string) ($line['account_id'] ?? '') === (string) $account->id ? 'selected' : '' }}>
                                                {{ $account->code }} - {{ $account->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </td>

                                <td>
                                    <input type="text"
                                           name="lines[{{ $index }}][description]"
                                           class="form-control"
                                           value="{{ $line['description'] ?? '' }}"
                                           placeholder="Optional">
                                </td>

                                <td>
                                    <input type="number"
                                           name="lines[{{ $index }}][debit]"
                                           class="form-control debit-input"
                                           value="{{ $line['debit'] ?? '' }}"
                                           min="0"
                                           step="0.01"
                                           placeholder="0.00"
                                           required>
                                </td>

                                <td>
                                    <input type="number"
                                           name="lines[{{ $index }}][credit]"
                                           class="form-control credit-input"
                                           value="{{ $line['credit'] ?? '' }}"
                                           min="0"
                                           step="0.01"
                                           placeholder="0.00"
                                           required>
                                </td>

                                <td>
                                    <button type="button"
                                            class="btn btn-sm btn-outline-danger remove-line"
                                            title="Remove line">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </td>

                            </tr>
                        @endforeach

                    </tbody>

                    <tfoot>
                        <tr class="table-light">
                            <th colspan="2" class="text-end">Totals</th>
                            <th>
                                <span class="journal-total" id="totalDebit">KES 0.00</span>
                            </th>
                            <th>
                                <span class="journal-total" id="totalCredit">KES 0.00</span>
                            </th>
                            <th></th>
                        </tr>
                    </tfoot>

                </table>

            </div>

            <div id="balanceMessage"
                 class="balance-message balance-error mt-3">
                <i class="bi bi-exclamation-circle"></i>
                Enter balanced debit and credit amounts.
            </div>

        </div>

        {{-- Submit --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('accountant.accounting.journals') }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>

            <button type="submit"
                    class="btn btn-primary"
                    id="saveJournal">
                <i class="bi bi-save"></i> Save as Draft
            </button>

        </div>

    </form>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const tbody = document.getElementById('journalLinesBody');
    const addButton = document.getElementById('addLine');
    const totalDebit = document.getElementById('totalDebit');
    const totalCredit = document.getElementById('totalCredit');
    const balanceMessage = document.getElementById('balanceMessage');
    const form = document.getElementById('journalForm');

    let nextIndex = {{ count($oldLines) }};

    function money(value) {
        return new Intl.NumberFormat('en-KE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        }).format(value);
    }

    function calculateTotals() {
        let debit = 0;
        let credit = 0;

        tbody.querySelectorAll('.debit-input').forEach(input => {
            debit += Math.round((parseFloat(input.value) || 0) * 100);
        });

        tbody.querySelectorAll('.credit-input').forEach(input => {
            credit += Math.round((parseFloat(input.value) || 0) * 100);
        });

        totalDebit.textContent = 'KES ' + money(debit / 100);
        totalCredit.textContent = 'KES ' + money(credit / 100);

        const hasTwoLines = tbody.querySelectorAll('.journal-line').length >= 2;
        const balanced = debit > 0 && debit === credit && hasTwoLines;

        balanceMessage.classList.toggle('balance-ok', balanced);
        balanceMessage.classList.toggle('balance-error', !balanced);

        balanceMessage.innerHTML = balanced
            ? '<i class="bi bi-check-circle"></i> Journal is balanced. Ready to save as draft.'
            : '<i class="bi bi-exclamation-circle"></i> Journal is not balanced. Debits and credits must be equal and greater than zero.';

        return balanced;
    }

    function addLine() {
        const index = nextIndex++;

        const row = document.createElement('tr');
        row.className = 'journal-line';

        row.innerHTML = `
            <td>
                <select name="lines[${index}][account_id]"
                        class="form-select account-select" required>
                    <option value="">Select Account</option>
                    @foreach($accounts as $account)
                        <option value="{{ $account->id }}">
                            {{ $account->code }} - {{ addslashes($account->name) }}
                        </option>
                    @endforeach
                </select>
            </td>
            <td>
                <input type="text"
                       name="lines[${index}][description]"
                       class="form-control"
                       placeholder="Optional">
            </td>
            <td>
                <input type="number"
                       name="lines[${index}][debit]"
                       class="form-control debit-input"
                       min="0" step="0.01" value="0.00" required>
            </td>
            <td>
                <input type="number"
                       name="lines[${index}][credit]"
                       class="form-control credit-input"
                       min="0" step="0.01" value="0.00" required>
            </td>
            <td>
                <button type="button"
                        class="btn btn-sm btn-outline-danger remove-line">
                    <i class="bi bi-trash"></i>
                </button>
            </td>
        `;

        tbody.appendChild(row);
        calculateTotals();
    }

    addButton.addEventListener('click', addLine);

    tbody.addEventListener('input', function (event) {
        if (
            event.target.classList.contains('debit-input') ||
            event.target.classList.contains('credit-input')
        ) {
            calculateTotals();
        }
    });

    tbody.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-line');

        if (!button) return;

        if (tbody.querySelectorAll('.journal-line').length <= 2) {
            alert('A journal must contain at least two lines.');
            return;
        }

        button.closest('tr').remove();
        calculateTotals();
    });

    form.addEventListener('submit', function (event) {
        if (!calculateTotals()) {
            event.preventDefault();
            alert('Please balance the journal before saving.');
        }
    });

    calculateTotals();
});
</script>

@endsection
