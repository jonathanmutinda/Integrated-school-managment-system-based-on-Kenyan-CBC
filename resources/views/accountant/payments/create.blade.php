
@extends('accountant.layouts.app')

@section('title', 'Record Fee Payment')
@section('page-title', 'Record Fee Payment')

@section('content')
<div class="container-fluid py-3">

    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
        <div>
            <h4 class="fw-bold mb-1">Record Fee Payment</h4>
            <p class="text-muted mb-0">Search for a learner and record a fee payment.</p>
        </div>
        <a href="{{ route('accountant.payments.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Payments
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0 fw-semibold">
                <i class="bi bi-search text-primary me-2"></i>Find Learner
            </h5>
        </div>
        <div class="card-body">
            <label for="student-search" class="form-label fw-semibold">
                Search by admission number or learner name
            </label>

            <input
                type="text"
                id="student-search"
                class="form-control form-control-lg"
                placeholder="Enter admission number or learner name..."
                autocomplete="off"
            >

            <div id="student-results" class="list-group mt-2"></div>
            <div id="search-message" class="small text-muted mt-2"></div>
        </div>
    </div>

    <div id="payment-section" style="display:none;">

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-person-circle text-primary me-2"></i>Learner Details
                </h5>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4">
                        <small class="text-muted d-block">Learner Name</small>
                        <strong id="student-name">-</strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Admission Number</small>
                        <strong id="student-admission">-</strong>
                    </div>
                    <div class="col-md-4">
                        <small class="text-muted d-block">Grade / Stream</small>
                        <strong id="student-grade">-</strong>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-receipt text-primary me-2"></i>Fee Assignment
                </h5>
            </div>

            <div class="card-body">
                <label for="assignment-select" class="form-label fw-semibold">
                    Select Fee Assignment
                </label>

                <select id="assignment-select" class="form-select form-select-lg">
                    <option value="">Select a fee assignment</option>
                </select>

                <div id="assignment-message" class="small text-muted mt-2"></div>

                <div id="balance-panel" class="mt-4 p-3 rounded border bg-light" style="display:none;">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <small class="text-muted d-block">Fee Structure</small>
                            <strong id="structure-name">-</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Total Assigned Fees</small>
                            <strong id="total-fees">KES 0.00</strong>
                        </div>
                        <div class="col-md-4">
                            <small class="text-muted d-block">Outstanding Balance</small>
                            <strong class="text-danger fs-5" id="outstanding-balance">KES 0.00</strong>
                        </div>
                    </div>
                    <div class="mt-2">
                        <small class="text-muted" id="assignment-period"></small>
                    </div>
                </div>
            </div>
        </div>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-semibold">
                    <i class="bi bi-cash-stack text-primary me-2"></i>Payment Information
                </h5>
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('accountant.payments.store') }}" id="payment-form">
                    @csrf

                    <input type="hidden" name="student_id" id="student-id">
                    <input type="hidden" name="student_fee_assignment_id" id="assignment-id">

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="amount-paid" class="form-label fw-semibold">
                                Amount Paid (KES) <span class="text-danger">*</span>
                            </label>
                            <input
                                type="number"
                                name="amount_paid"
                                id="amount-paid"
                                class="form-control"
                                min="0.01"
                                step="0.01"
                                placeholder="Enter amount"
                                required
                            >
                            <small class="text-muted" id="amount-hint"></small>
                        </div>

                        <div class="col-md-6">
                            <label for="payment-method" class="form-label fw-semibold">
                                Payment Method <span class="text-danger">*</span>
                            </label>
                            <select name="payment_method" id="payment-method" class="form-select" required>
                                <option value="">Select payment method</option>
                                <option value="mpesa">M-Pesa</option>
                                <option value="bank">Bank</option>
                                <option value="cash">Cash</option>
                            </select>
                        </div>

                        <div class="col-md-6" id="reference-group" style="display:none;">
                            <label for="transaction-reference" class="form-label fw-semibold">
                                Transaction / Bank Reference <span class="text-danger">*</span>
                            </label>
                            <input
                                type="text"
                                name="transaction_reference"
                                id="transaction-reference"
                                class="form-control"
                                maxlength="255"
                                placeholder="Enter M-Pesa code or bank reference"
                            >
                        </div>

                        <div class="col-md-6">
                            <label for="payment-date" class="form-label fw-semibold">
                                Payment Date <span class="text-danger">*</span>
                            </label>
                            <input
                                type="date"
                                name="payment_date"
                                id="payment-date"
                                class="form-control"
                                value="{{ now()->toDateString() }}"
                                max="{{ now()->toDateString() }}"
                                required
                            >
                        </div>
                    </div>

                    <div class="alert alert-info mt-4 mb-3">
                        <i class="bi bi-info-circle me-2"></i>
                        A unique school receipt number will be generated automatically after the payment is saved.
                    </div>

                    <div class="d-flex justify-content-end gap-2 flex-wrap">
                        <button type="reset" class="btn btn-outline-secondary" id="reset-payment">
                            Clear Form
                        </button>
                        <button type="submit" class="btn btn-primary" id="submit-payment" disabled>
                            <i class="bi bi-check-circle me-1"></i> Record Payment
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    #student-results .list-group-item {
        cursor: pointer;
        border-color: #edf0f4;
        padding: 12px 15px;
    }

    #student-results .list-group-item:hover {
        background: #f1f6ff;
    }

    .card {
        border-radius: 12px;
    }

    .form-control, .form-select {
        min-height: 44px;
        border-color: #dce2ea;
    }

    .form-control:focus, .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .2rem rgba(13,110,253,.12);
    }
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('student-search');
    const results = document.getElementById('student-results');
    const searchMessage = document.getElementById('search-message');
    const paymentSection = document.getElementById('payment-section');
    const assignmentSelect = document.getElementById('assignment-select');
    const assignmentMessage = document.getElementById('assignment-message');
    const balancePanel = document.getElementById('balance-panel');
    const paymentMethod = document.getElementById('payment-method');
    const referenceGroup = document.getElementById('reference-group');
    const referenceInput = document.getElementById('transaction-reference');
    const amountInput = document.getElementById('amount-paid');
    const submitButton = document.getElementById('submit-payment');

    let searchTimer = null;
    let selectedBalance = 0;

    function money(value) {
        return 'KES ' + Number(value || 0).toLocaleString('en-KE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function clearSelectedLearner() {
        paymentSection.style.display = 'none';
        document.getElementById('student-id').value = '';
        document.getElementById('assignment-id').value = '';
        assignmentSelect.innerHTML = '<option value="">Select a fee assignment</option>';
        balancePanel.style.display = 'none';
        submitButton.disabled = true;
        selectedBalance = 0;
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimer);
        results.replaceChildren();
        clearSelectedLearner();

        const query = this.value.trim();

        if (query.length < 2) {
            searchMessage.textContent = 'Enter at least two characters to search.';
            return;
        }

        searchMessage.textContent = 'Searching learners...';

        searchTimer = setTimeout(async function () {
            try {
                const url = new URL(@json(route('accountant.payments.students.search')), window.location.origin);
                url.searchParams.set('q', query);

                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                });

                if (!response.ok) throw new Error('Unable to search learners.');

                const learners = await response.json();
                results.replaceChildren();

                if (!learners.length) {
                    searchMessage.textContent = 'No matching active learners found.';
                    return;
                }

                searchMessage.textContent = 'Select a learner from the results.';

                learners.forEach(function (learner) {
                    const item = document.createElement('button');
                    item.type = 'button';
                    item.className = 'list-group-item list-group-item-action';

                    const name = document.createElement('strong');
                    name.textContent = learner.name;

                    const details = document.createElement('small');
                    details.className = 'd-block text-muted';
                    details.textContent = learner.admission_number + ' · ' +
                        [learner.grade, learner.stream].filter(Boolean).join(' / ');

                    item.append(name, details);
                    item.addEventListener('click', function () {
                        selectLearner(learner);
                    });

                    results.appendChild(item);
                });
            } catch (error) {
                searchMessage.textContent = error.message;
            }
        }, 300);
    });

    async function selectLearner(learner) {
        results.replaceChildren();
        searchInput.value = learner.admission_number + ' - ' + learner.name;
        searchMessage.textContent = 'Learner selected.';

        document.getElementById('student-id').value = learner.id;
        document.getElementById('student-name').textContent = learner.name;
        document.getElementById('student-admission').textContent = learner.admission_number;
        document.getElementById('student-grade').textContent =
            [learner.grade, learner.stream].filter(Boolean).join(' / ') || 'Not assigned';

        paymentSection.style.display = 'block';
        assignmentMessage.textContent = 'Loading fee assignments...';
        assignmentSelect.innerHTML = '<option value="">Loading...</option>';
        balancePanel.style.display = 'none';
        submitButton.disabled = true;

        try {
            const template = @json(route('accountant.payments.students.assignments', ['student' => '__STUDENT__']));
            const response = await fetch(
                template.replace('__STUDENT__', encodeURIComponent(learner.id)),
                {
                    headers: { 'Accept': 'application/json' },
                    credentials: 'same-origin'
                }
            );

            if (!response.ok) throw new Error('Unable to load fee assignments.');

            const data = await response.json();

            assignmentSelect.innerHTML = '<option value="">Select a fee assignment</option>';

            if (!data.assignments.length) {
                assignmentMessage.textContent = 'This learner has no outstanding fee assignments.';
                return;
            }

            data.assignments.forEach(function (assignment) {
                const option = document.createElement('option');
                option.value = assignment.id;
                option.textContent = assignment.academic_year + ' · ' +
                    assignment.term + ' · ' + assignment.structure_name +
                    ' · Balance: ' + money(assignment.balance_amount);
                option.dataset.total = assignment.total_amount;
                option.dataset.balance = assignment.balance_amount;
                option.dataset.name = assignment.structure_name;
                option.dataset.year = assignment.academic_year;
                option.dataset.term = assignment.term;
                assignmentSelect.appendChild(option);
            });

            assignmentMessage.textContent = 'Choose the fee assignment for this payment.';
        } catch (error) {
            assignmentMessage.textContent = error.message;
        }
    }

    assignmentSelect.addEventListener('change', function () {
        const option = this.options[this.selectedIndex];

        if (!this.value) {
            balancePanel.style.display = 'none';
            document.getElementById('assignment-id').value = '';
            submitButton.disabled = true;
            return;
        }

        const total = Number(option.dataset.total);
        selectedBalance = Number(option.dataset.balance);

        document.getElementById('assignment-id').value = this.value;
        document.getElementById('structure-name').textContent = option.dataset.name;
        document.getElementById('total-fees').textContent = money(total);
        document.getElementById('outstanding-balance').textContent = money(selectedBalance);
        document.getElementById('assignment-period').textContent =
            option.dataset.year + ' · ' + option.dataset.term;

        document.getElementById('amount-hint').textContent =
            'Maximum amount: ' + money(selectedBalance);

        amountInput.max = selectedBalance;
        amountInput.value = '';
        balancePanel.style.display = 'block';
        submitButton.disabled = false;
    });

    paymentMethod.addEventListener('change', function () {
        const needsReference = ['mpesa', 'bank'].includes(this.value);

        referenceGroup.style.display = needsReference ? 'block' : 'none';
        referenceInput.required = needsReference;

        if (!needsReference) referenceInput.value = '';
    });

    amountInput.addEventListener('input', function () {
        const amount = Number(this.value);

        if (amount > selectedBalance) {
            this.setCustomValidity('Payment cannot exceed the outstanding balance.');
        } else {
            this.setCustomValidity('');
        }
    });

    document.getElementById('payment-form').addEventListener('submit', function (event) {
        if (!document.getElementById('student-id').value ||
            !document.getElementById('assignment-id').value) {
            event.preventDefault();
            alert('Please select a learner and a fee assignment.');
            return;
        }

        const amount = Number(amountInput.value);

        if (amount <= 0 || amount > selectedBalance) {
            event.preventDefault();
            alert('Enter a valid payment amount that does not exceed the outstanding balance.');
            amountInput.focus();
        }
    });

    document.getElementById('reset-payment').addEventListener('click', function () {
        setTimeout(function () {
            searchInput.value = '';
            results.replaceChildren();
            searchMessage.textContent = '';
            clearSelectedLearner();
            referenceGroup.style.display = 'none';
            referenceInput.required = false;
            selectedBalance = 0;
        }, 0);
    });
});
</script>
@endsection
