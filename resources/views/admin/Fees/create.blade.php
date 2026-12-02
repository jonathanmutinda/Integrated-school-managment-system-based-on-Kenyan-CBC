
@extends('layouts.adminlte')

@section('title', 'Record Fee Payment')

@section('content')

<style>
    .payment-page {
        color: #334155;
        padding-bottom: 25px;
    }

    .payment-page .page-heading {
        margin-bottom: 22px;
    }

    .payment-page .page-heading h3 {
        color: #1e293b;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .payment-page .page-heading p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .payment-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .045);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .payment-card-header {
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
        padding: 17px 20px;
    }

    .payment-card-header h5 {
        color: #1e293b;
        font-size: 15px;
        font-weight: 700;
        margin: 0;
    }

    .payment-card-header p {
        color: #64748b;
        font-size: 12px;
        margin: 5px 0 0;
    }

    .payment-card-body {
        padding: 20px;
    }

    .payment-page label {
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .payment-page .form-control,
    .payment-page .form-select {
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        color: #334155;
        font-size: 14px;
        min-height: 42px;
        box-shadow: none;
    }

    .payment-page .form-control:focus,
    .payment-page .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .student-detail {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 12px;
        min-height: 70px;
    }

    .student-detail small {
        color: #64748b;
        display: block;
        font-size: 11px;
        margin-bottom: 5px;
    }

/* =========================================
   ADMIN PAYMENT PAGE - VISIBILITY FIXES
   ========================================= */

/* Make muted/helper text readable */
.payment-page .text-muted,
.payment-page .payment-card-header p,
.payment-page .summary-row span {
    color: #64748b !important;
    opacity: 1 !important;
}

/* Selected allocation total */
.payment-page #fee-allocation-total {
    color: #2563eb !important;
    font-size: 15px !important;
    font-weight: 700 !important;
}

.payment-page .text-end .text-muted {
    color: #475569 !important;
    font-weight: 600;
}

/* Outstanding fee items explanatory text */
.payment-page .payment-card-body .text-muted {
    color: #64748b !important;
}

/* Payment summary explanatory text */
.payment-page .text-center.text-muted {
    color: #64748b !important;
    opacity: 1 !important;
    font-size: 12px !important;
    line-height: 1.6;
}

/* =========================================
   STUDENT, ACADEMIC YEAR AND TERM DROPDOWNS
   ========================================= */

.payment-page select,
.payment-page .form-select {
    background-color: #ffffff !important;
    color: #334155 !important;
    border: 1px solid #cbd5e1 !important;
}

.payment-page select option {
    background-color: #ffffff !important;
    color: #334155 !important;
    padding: 9px 12px;
}

.payment-page select option:checked {
    background-color: #dbeafe !important;
    color: #1e40af !important;
}

.payment-page select:disabled {
    background-color: #f1f5f9 !important;
    color: #64748b !important;
    opacity: 1 !important;
}

/* =========================================
   OUTSTANDING FEE ITEMS AND BREAKDOWN TABLES
   ========================================= */

.payment-page .payment-table,
.payment-page #fee-selection-container table,
.payment-page #fee-breakdown-section table {
    width: 100%;
    background: #ffffff !important;
    border-collapse: collapse;
}

.payment-page .payment-table thead th,
.payment-page #fee-selection-container table thead th,
.payment-page #fee-breakdown-section table thead th {
    background: #f1f5f9 !important;
    color: #334155 !important;
    border-bottom: 1px solid #cbd5e1 !important;
    font-weight: 700 !important;
}

.payment-page .payment-table tbody tr,
.payment-page #fee-selection-container table tbody tr,
.payment-page #fee-breakdown-section table tbody tr {
    background: #ffffff !important;
}

.payment-page .payment-table tbody td,
.payment-page #fee-selection-container table tbody td,
.payment-page #fee-breakdown-section table tbody td {
    background: #ffffff !important;
    color: #334155 !important;
    border-bottom: 1px solid #e2e8f0 !important;
}

/* Keep alternate rows light */
.payment-page .payment-table tbody tr:nth-child(even),
.payment-page #fee-selection-container table tbody tr:nth-child(even) {
    background: #f8fafc !important;
}

.payment-page .payment-table tbody tr:nth-child(even) td,
.payment-page #fee-selection-container table tbody tr:nth-child(even) td {
    background: #f8fafc !important;
}

/* Fee amounts */
.payment-page .payment-table .amount,
.payment-page #fee-selection-container table td {
    font-weight: 500;
}

/* Checkbox visibility */
.payment-page input[type="checkbox"] {
    accent-color: #2563eb;
}

/* =========================================
   LOADING AND EMPTY MESSAGES
   ========================================= */

.payment-page .empty-state,
.payment-page .loading-message {
    background: #ffffff !important;
    color: #64748b !important;
}

.payment-page .empty-state i {
    color: #94a3b8 !important;
}

/* Keep fee item area white */
.payment-page #fee-selection-container,
.payment-page #fee-breakdown-section {
    background: #ffffff !important;
    color: #334155 !important;
}

/* Mobile table readability */
@media (max-width: 767px) {
    .payment-page .table-responsive {
        background: #ffffff !important;
    }

    .payment-page .payment-table th,
    .payment-page .payment-table td {
        color: #334155 !important;
        white-space: nowrap;
    }
}
/* Outstanding fee item checkboxes */
.payment-page #fee-selection-container input.fee-item-checkbox,
.payment-page #fee-selection-container input[type="checkbox"] {
    appearance: auto !important;
    -webkit-appearance: checkbox !important;
    background-color: #ffffff !important;
    accent-color: #2563eb !important;
    width: 17px;
    height: 17px;
    cursor: pointer;
    opacity: 1 !important;
}

/* Outstanding fee allocation amount inputs */
.payment-page #fee-selection-container input.fee-allocation-input,
.payment-page #fee-selection-container input.allocation-input {
    background-color: #ffffff !important;
    color: #334155 !important;
    -webkit-text-fill-color: #334155 !important;
    border: 1px solid #cbd5e1 !important;
    border-radius: 7px !important;
    box-shadow: none !important;
    opacity: 1 !important;
}

/* Placeholder text */
.payment-page #fee-selection-container input.fee-allocation-input::placeholder {
    color: #94a3b8 !important;
    -webkit-text-fill-color: #94a3b8 !important;
    opacity: 1 !important;
}

/* Disabled allocation input */
.payment-page #fee-selection-container input.fee-allocation-input:disabled {
    background-color: #f1f5f9 !important;
    color: #64748b !important;
    -webkit-text-fill-color: #64748b !important;
    cursor: not-allowed;
    opacity: 1 !important;
}

/* Enabled allocation input */
.payment-page #fee-selection-container input.fee-allocation-input:enabled {
    background-color: #ffffff !important;
    color: #334155 !important;
    -webkit-text-fill-color: #334155 !important;
}

/* Focused allocation input */
.payment-page #fee-selection-container input.fee-allocation-input:focus {
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, .12) !important;
    outline: none !important;
}
    .student-detail strong {
        color: #1e293b;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .academic-period {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        color: #1e40af;
        padding: 12px 14px;
        margin-top: 16px;
        font-size: 13px;
    }

    .academic-period strong {
        font-weight: 700;
    }

    .period-badge {
        display: inline-block;
        background: #dbeafe;
        color: #1d4ed8;
        border-radius: 20px;
        padding: 5px 10px;
        font-size: 11px;
        font-weight: 700;
        margin-left: 5px;
    }

    .payment-table {
        width: 100%;
        border-collapse: collapse;
    }

    .payment-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        padding: 12px 10px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .payment-table td {
        color: #334155;
        font-size: 13px;
        padding: 12px 10px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .payment-table tbody tr:last-child td {
        border-bottom: none;
    }

    .payment-table .amount {
        font-weight: 700;
        white-space: nowrap;
    }

    .fee-checkbox {
        width: 17px;
        height: 17px;
        cursor: pointer;
    }

    .allocation-input {
        max-width: 125px;
        min-height: 35px !important;
        padding: 5px 8px;
    }

    .empty-state {
        color: #64748b;
        padding: 28px 15px;
        text-align: center;
        font-size: 13px;
    }

    .empty-state i {
        display: block;
        color: #94a3b8;
        font-size: 26px;
        margin-bottom: 8px;
    }

    .summary-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 16px;
    }

    .summary-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 9px 0;
        border-bottom: 1px solid #e2e8f0;
        font-size: 13px;
    }

    .summary-row:last-child {
        border-bottom: none;
    }

    .summary-row span {
        color: #64748b;
    }

    .summary-row strong {
        color: #1e293b;
        font-weight: 700;
    }

    .summary-total {
        color: #1d4ed8 !important;
        font-size: 20px;
    }

    .payment-page .btn {
        border-radius: 7px;
        font-size: 13px;
        font-weight: 700;
        padding: 10px 17px;
    }

    .payment-page .btn-primary {
        background: #2563eb;
        border-color: #2563eb;
    }

    .payment-page .btn-primary:hover {
        background: #1d4ed8;
        border-color: #1d4ed8;
    }

    .payment-page .btn-light {
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #334155;
    }

    .loading-message {
        color: #2563eb;
        font-size: 13px;
        padding: 15px;
        text-align: center;
    }

    .error-message {
        background: #fef2f2;
        border: 1px solid #fecaca;
        border-radius: 7px;
        color: #b91c1c;
        font-size: 13px;
        padding: 11px 13px;
        margin-top: 12px;
    }

    .success-message {
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 7px;
        color: #166534;
        font-size: 13px;
        padding: 11px 13px;
        margin-bottom: 16px;
    }

    .warning-message {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 7px;
        color: #92400e;
        font-size: 13px;
        padding: 12px;
        margin-top: 12px;
    }

    @media (max-width: 767px) {
        .payment-card-body {
            padding: 15px;
        }

        .payment-table th,
        .payment-table td {
            padding: 9px 7px;
            font-size: 12px;
        }

        .allocation-input {
            max-width: 95px;
        }
    }
</style>

<div class="payment-page">

    <div class="page-heading">
        <h3>Record Fee Payment</h3>
        <p>Record a learner's payment and allocate it to outstanding fee items.</p>
    </div>

    @if(session('success'))
        <div class="success-message">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.fee-payments.store') }}" id="payment-form">
        @csrf

        <div class="row">

            {{-- LEFT COLUMN --}}
            <div class="col-lg-8">

                {{-- STUDENT INFORMATION --}}
                <div class="payment-card">

                    <div class="payment-card-header">
                        <h5>1. Student Information</h5>
                        <p>Select the learner whose payment you want to record.</p>
                    </div>

                    <div class="payment-card-body">

                        <div class="mb-3">
                            <label for="student_id">Select Student <span class="text-danger">*</span></label>

                            <select name="student_id"
                                    id="student_id"
                                    class="form-select"
                                    required>

                                <option value="">Choose a student...</option>

                                @foreach($students as $student)
                                    <option value="{{ $student['id'] }}"
                                        {{ old('student_id') == $student['id'] ? 'selected' : '' }}>
                                        {{ $student['label'] }}
                                    </option>
                                @endforeach

                            </select>

                            @error('student_id')
                                <small class="text-danger">{{ $message }}</small>
                            @enderror
                        </div>

                        <div class="row g-3">

                            <div class="col-md-6">
                                <div class="student-detail">
                                    <small>Student Name</small>
                                    <strong id="student-name">Not selected</strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-detail">
                                    <small>Admission Number</small>
                                    <strong id="student-admission">—</strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-detail">
                                    <small>Grade</small>
                                    <strong id="student-grade">—</strong>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="student-detail">
                                    <small>Stream</small>
                                    <strong id="student-stream">—</strong>
                                </div>
                            </div>

                        </div>

                       <div class="academic-period" id="student-academic-period">
    <div class="row g-3">
        <div class="col-md-6">
            <label for="academic-year-select">Academic Year</label>
            <select id="academic-year-select" class="form-select">
                <option value="">Select academic year</option>
            </select>
        </div>

        <div class="col-md-6">
            <label for="term-select">Term</label>
            <select id="term-select" class="form-select" disabled>
                <option value="">Select term</option>
            </select>
        </div>
    </div>
</div>

                    </div>
                </div>

                {{-- FEE ITEMS --}}
                <div class="payment-card">

                    <div class="payment-card-header">
                        <h5>2. Select Fee Items</h5>
                        <p>Select the outstanding fee items to which this payment will be allocated.</p>
                    </div>

                    <div class="payment-card-body">

                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
                            <div>
                                <strong class="text-dark" style="font-size:14px;">
                                    Outstanding Fee Items
                                </strong>
                                <div class="text-muted" style="font-size:12px;">
                                    Only outstanding balances can receive allocations.
                                </div>
                            </div>

                            <span class="period-badge" id="current-term-badge">
                                No student selected
                            </span>
                        </div>

                        <div id="fee-items-error"></div>

                        <div id="fee-selection-container">

                            <div class="empty-state" id="fee-empty-state">
                                <i class="bi bi-person-lines-fill"></i>
                                Select a student to load their fee items.
                            </div>

                        </div>

                        <div id="fee-breakdown-section" class="mt-4" style="display:none;">

                            <h6 class="fw-bold text-dark mb-3" style="font-size:14px;">
                                Fee Balance Breakdown
                            </h6>

                            <div class="table-responsive">
                                <table class="payment-table">
                                    <thead>
                                        <tr>
                                            <th>Fee Item</th>
                                            <th>Academic Year</th>
                                            <th>Term</th>
                                            <th>Total</th>
                                            <th>Paid</th>
                                            <th>Balance</th>
                                        </tr>
                                    </thead>

                                    <tbody id="fee-breakdown-container"></tbody>
                                </table>
                            </div>

                        </div>

                        <div class="text-end mt-3">
                            <span class="text-muted" style="font-size:13px;">Selected allocation total:</span>
                            <strong class="text-primary ms-2" id="fee-allocation-total">KES 0.00</strong>
                        </div>

                    </div>
                </div>

                {{-- TRANSACTION DETAILS --}}
                <div class="payment-card">

                    <div class="payment-card-header">
                        <h5>3. Transaction Details</h5>
                        <p>Enter the payment method and transaction information.</p>
                    </div>

                    <div class="payment-card-body">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label for="method">Payment Method <span class="text-danger">*</span></label>

                                <select name="payment_method"
                                        id="method"
                                        class="form-select"
                                        required>

                                    <option value="">Select payment method</option>

                                    @foreach($methods as $method)
                                        <option value="{{ $method }}"
                                            {{ old('payment_method') == $method ? 'selected' : '' }}>
                                            {{ strtoupper($method) }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('payment_method')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="reference">Transaction Reference</label>

                                <input type="text"
                                       name="transaction_reference"
                                       id="reference"
                                       class="form-control"
                                       value="{{ old('transaction_reference') }}"
                                       placeholder="e.g. M-Pesa code or bank reference">

                                @error('transaction_reference')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="paid_at">Payment Date <span class="text-danger">*</span></label>

                                <input type="date"
                                       name="payment_date"
                                       id="paid_at"
                                       class="form-control"
                                       value="{{ old('payment_date', date('Y-m-d')) }}"
                                       max="{{ date('Y-m-d') }}"
                                       required>

                                @error('payment_date')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="notes">Notes</label>

                                <input type="text"
                                       name="notes"
                                       id="notes"
                                       class="form-control"
                                       value="{{ old('notes') }}"
                                       maxlength="500"
                                       placeholder="Optional payment notes">

                                @error('notes')
                                    <small class="text-danger">{{ $message }}</small>
                                @enderror
                            </div>

                        </div>

                        <div class="warning-message">
                            <i class="bi bi-info-circle me-1"></i>
                            Make sure the transaction reference and payment date are correct before submitting.
                        </div>

                    </div>
                </div>

            </div>

            {{-- RIGHT COLUMN --}}
            <div class="col-lg-4">

                <div class="payment-card">

                    <div class="payment-card-header">
                        <h5>4. Payment Summary</h5>
                        <p>Review the payment allocation before saving.</p>
                    </div>

                    <div class="payment-card-body">

                        <div class="summary-box">

                            <div class="summary-row">
                                <span>Selected Fee Items</span>
                                <strong id="selected-count">0</strong>
                            </div>

                            <div class="summary-row">
                                <span>Total Payment</span>
                                <strong class="summary-total" id="payment-total">KES 0.00</strong>
                            </div>

                            <div class="summary-row">
                                <span>Remaining Selected Balance</span>
                                <strong id="remaining-balance">KES 0.00</strong>
                            </div>

                        </div>

                        <div class="mt-4">
                            <button type="submit"
                                    class="btn btn-primary w-100"
                                    id="submit-payment"
                                    disabled>
                                <i class="bi bi-check-circle me-1"></i>
                                Record Payment
                            </button>

                            <a href="{{ route('admin.dashboard') }}"
                               class="btn btn-light w-100 mt-2 text-center">
                                Cancel
                            </a>
                        </div>

                        <div class="text-muted text-center mt-3" style="font-size:11px;">
                            The payment will be saved against the selected learner and fee items.
                        </div>

                    </div>
                </div>

            </div>

        </div>
    </form>
</div>

@endsection



@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    // --------------------------------------------------
    // ELEMENTS
    // --------------------------------------------------

    const studentSelect = document.getElementById('student_id');

    const studentName = document.getElementById('student-name');
    const studentAdmission = document.getElementById('student-admission');
    const studentGrade = document.getElementById('student-grade');
    const studentStream = document.getElementById('student-stream');

    const academicYearSelect = document.getElementById('academic-year-select');
    const termSelect = document.getElementById('term-select');

    const termBadge = document.getElementById('current-term-badge');

    const selectionContainer = document.getElementById('fee-selection-container');
    const breakdownContainer = document.getElementById('fee-breakdown-container');
    const breakdownSection = document.getElementById('fee-breakdown-section');

    const feeItemsError = document.getElementById('fee-items-error');

    const allocationTotal = document.getElementById('fee-allocation-total');
    const selectedCount = document.getElementById('selected-count');
    const paymentTotal = document.getElementById('payment-total');
    const remainingBalance = document.getElementById('remaining-balance');

    const submitButton = document.getElementById('submit-payment');
    const paymentForm = document.getElementById('payment-form');

    const assignmentsUrl = @json(
    route('admin.fee-payments.student-assignments', ['student' => '__STUDENT__'])
    );

    let availableItems = [];
    let feeBreakdownItems = [];
    let studentFeePeriods = [];

    let currentStudentId = null;
    let loadingRequest = 0;

    let selectedAcademicYear = '';
    let selectedTerm = '';

    // --------------------------------------------------
    // HELPERS
    // --------------------------------------------------

    function money(amount) {
        return 'KES ' + Number(amount || 0).toLocaleString('en-KE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (character) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[character];
        });
    }

    function showError(message) {
        feeItemsError.innerHTML = `
            <div class="error-message">
                ${escapeHtml(message)}
            </div>
        `;
    }

    function clearError() {
        feeItemsError.innerHTML = '';
    }

    function showLoading(message) {
        selectionContainer.innerHTML = `
            <div class="loading-message">
                <span class="spinner-border spinner-border-sm me-2"></span>
                ${escapeHtml(message)}
            </div>
        `;
    }

    // --------------------------------------------------
    // RESET FORM
    // --------------------------------------------------

    function resetStudentInformation() {

        studentName.textContent = 'Not selected';
        studentAdmission.textContent = '—';
        studentGrade.textContent = '—';
        studentStream.textContent = '—';

        academicYearSelect.innerHTML =
            '<option value="">Select academic year</option>';

        academicYearSelect.disabled = true;

        termSelect.innerHTML =
            '<option value="">Select term</option>';

        termSelect.disabled = true;

        termBadge.textContent = 'No student selected';

        selectionContainer.innerHTML = `
            <div class="empty-state">
                <i class="bi bi-person-lines-fill"></i>
                Select a student to load their fee items.
            </div>
        `;

        breakdownContainer.innerHTML = '';
        breakdownSection.style.display = 'none';

        clearError();

        availableItems = [];
        feeBreakdownItems = [];
        studentFeePeriods = [];

        selectedAcademicYear = '';
        selectedTerm = '';

        updateAllocationTotal();
    }

    // --------------------------------------------------
    // FETCH STUDENT INFORMATION AND PERIODS
    // --------------------------------------------------

    async function loadStudentAssignments(studentId) {

        const requestNumber = ++loadingRequest;

        currentStudentId = String(studentId);

        resetStudentInformation();

        showLoading('Loading student information...');

        try {

            const url = assignmentsUrl.replace(
                '__STUDENT__',
                encodeURIComponent(studentId)
            );

            const response = await fetch(url, {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (requestNumber !== loadingRequest) {
                return;
            }

            if (!response.ok) {
                throw new Error(
                    data.error || 'Unable to load student information.'
                );
            }

            if (!data.student) {
                throw new Error('Student information was not returned.');
            }

            studentName.textContent = data.student.name || '—';
            studentAdmission.textContent =
                data.student.admission_number || '—';

            studentGrade.textContent = data.student.grade || '—';
            studentStream.textContent = data.student.stream || '—';

            // Store periods for the academic-year dropdown.
            studentFeePeriods = Array.isArray(data.periods)
                ? data.periods
                : [];

            if (studentFeePeriods.length === 0) {

                academicYearSelect.innerHTML =
                    '<option value="">No academic years available</option>';

                academicYearSelect.disabled = true;

                termBadge.textContent = 'No fee periods available';

                selectionContainer.innerHTML = `
                    <div class="empty-state">
                        <i class="bi bi-exclamation-circle"></i>
                        No fee assignments were found for this student.
                    </div>
                `;

                showError(
                    'This student has no fee assignments linked to a fee structure.'
                );

                return;
            }

            academicYearSelect.innerHTML =
                '<option value="">Select academic year</option>';

            studentFeePeriods.forEach(function (period) {

                const year = String(period.academic_year || '');

                if (!year) {
                    return;
                }

                const option = document.createElement('option');

                option.value = year;
                option.textContent = year;

                academicYearSelect.appendChild(option);
            });

            academicYearSelect.disabled = false;

            termBadge.textContent = 'Select academic year and term';

            selectionContainer.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-calendar3"></i>
                    Select an academic year and term to load outstanding fee items.
                </div>
            `;

            // Automatically select the latest available year.
            const latestPeriod = studentFeePeriods[0];

            if (latestPeriod && latestPeriod.academic_year) {

                academicYearSelect.value = String(
                    latestPeriod.academic_year
                );

                populateTerms(
                    studentFeePeriods,
                    academicYearSelect.value
                );
            }

        } catch (error) {

            if (requestNumber !== loadingRequest) {
                return;
            }

            console.error('Student fee loading error:', error);

            showError(
                error.message ||
                'An error occurred while loading student information.'
            );

            selectionContainer.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-exclamation-circle"></i>
                    Unable to load student information.
                </div>
            `;

            updateAllocationTotal();
        }
    }

    // --------------------------------------------------
    // POPULATE TERMS
    // --------------------------------------------------

    function populateTerms(periods, academicYear) {

        selectedAcademicYear = String(academicYear || '');
        selectedTerm = '';

        termSelect.innerHTML =
            '<option value="">Select term</option>';

        termSelect.disabled = true;

        breakdownContainer.innerHTML = '';
        breakdownSection.style.display = 'none';

        feeBreakdownItems = [];
        availableItems = [];

        updateAllocationTotal();

        const selectedPeriod = periods.find(function (period) {
            return String(period.academic_year) === selectedAcademicYear;
        });

        if (!selectedPeriod || !Array.isArray(selectedPeriod.terms)) {

            termBadge.textContent = 'No terms available';
            return;
        }

        selectedPeriod.terms.forEach(function (term) {

            const option = document.createElement('option');

            option.value = String(term);
            option.textContent = String(term);

            termSelect.appendChild(option);
        });

        termSelect.disabled = selectedPeriod.terms.length === 0;

        termBadge.textContent = selectedAcademicYear + ' / Select term';

        selectionContainer.innerHTML = `
            <div class="empty-state">
                <i class="bi bi-calendar-check"></i>
                Select a term to view outstanding fee items.
            </div>
        `;
    }

    // --------------------------------------------------
    // LOAD SELECTED PERIOD
    // --------------------------------------------------

    async function loadSelectedPeriod() {

        const studentId = currentStudentId;
        const academicYear = selectedAcademicYear;
        const term = selectedTerm;

        if (!studentId || !academicYear || !term) {
            return;
        }

        const requestNumber = ++loadingRequest;

        availableItems = [];
        feeBreakdownItems = [];

        updateAllocationTotal();

        breakdownContainer.innerHTML = '';
        breakdownSection.style.display = 'none';

        clearError();

        termBadge.textContent = academicYear + ' / ' + term;

        showLoading('Loading outstanding fee items...');

        try {

            const url = new URL(
                assignmentsUrl.replace(
                    '__STUDENT__',
                    encodeURIComponent(studentId)
                ),
                window.location.origin
            );

            url.searchParams.set('academic_year', academicYear);
            url.searchParams.set('term', term);

            const response = await fetch(url.toString(), {
                method: 'GET',
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            const data = await response.json();

            if (requestNumber !== loadingRequest) {
                return;
            }

            if (!response.ok) {
                throw new Error(
                    data.error || 'Unable to load fee items.'
                );
            }

            const items = Array.isArray(data.items)
                ? data.items
                : [];

            renderFeeBreakdown(items);
            renderFeeItems(items);

            if (items.length === 0) {
                showError(
                    'There are no outstanding fee items for ' +
                    academicYear + ' - ' + term + '.'
                );
            }

        } catch (error) {

            if (requestNumber !== loadingRequest) {
                return;
            }

            console.error('Fee item loading error:', error);

            selectionContainer.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-exclamation-circle"></i>
                    Unable to load fee items.
                </div>
            `;

            showError(
                error.message ||
                'An error occurred while loading fee items.'
            );

            updateAllocationTotal();
        }
    }

    // --------------------------------------------------
    // FEE BALANCE BREAKDOWN
    // --------------------------------------------------

    function renderFeeBreakdown(items) {

        feeBreakdownItems = Array.isArray(items) ? items : [];

        breakdownContainer.innerHTML = '';

        if (feeBreakdownItems.length === 0) {
            breakdownSection.style.display = 'none';
            return;
        }

        breakdownSection.style.display = 'block';

        feeBreakdownItems.forEach(function (item) {

            const row = document.createElement('tr');

            row.dataset.itemId = Number(item.id);

            row.innerHTML = `
                <td>
                    ${escapeHtml(item.item_name || 'Fee item')}
                </td>

                <td>
                    ${escapeHtml(item.academic_year || '—')}
                </td>

                <td>
                    ${escapeHtml(item.term || '—')}
                </td>

                <td class="amount">
                    ${money(item.total_amount)}
                </td>

                <td class="projected-paid">
                    ${money(item.paid_amount)}
                </td>

                <td class="amount text-danger projected-balance">
                    ${money(item.balance_amount)}
                </td>
            `;

            breakdownContainer.appendChild(row);
        });

        updateFeeBreakdownProjection();
    }

    // --------------------------------------------------
    // UPDATE PROJECTED FEE BALANCE BREAKDOWN
    // --------------------------------------------------

    function updateFeeBreakdownProjection() {

        feeBreakdownItems.forEach(function (item) {

            const row = breakdownContainer.querySelector(
                'tr[data-item-id="' + Number(item.id) + '"]'
            );

            if (!row) {
                return;
            }

            const allocationInput = selectionContainer.querySelector(
                '.fee-allocation-input[data-id="' + Number(item.id) + '"]'
            );

            let allocation = 0;

            if (allocationInput && !allocationInput.disabled) {
                allocation = Number(allocationInput.value || 0);
            }

            const originalPaid = Number(item.paid_amount || 0);
            const originalBalance = Number(item.balance_amount || 0);

            const projectedPaid = originalPaid + allocation;

            const projectedBalance = Math.max(
                0,
                originalBalance - allocation
            );

            row.querySelector('.projected-paid').textContent =
                money(projectedPaid);

            row.querySelector('.projected-balance').textContent =
                money(projectedBalance);
        });
    }

    // --------------------------------------------------
    // RENDER OUTSTANDING FEE ITEMS
    // --------------------------------------------------

    function renderFeeItems(items) {

        availableItems = (items || []).filter(function (item) {
            return Number(item.id) > 0 &&
                Number(item.balance_amount) > 0;
        });

        if (availableItems.length === 0) {

            selectionContainer.innerHTML = `
                <div class="empty-state">
                    <i class="bi bi-check-circle"></i>
                    This term has no outstanding fee items.
                </div>
            `;

            updateAllocationTotal();
            return;
        }

        let html = `
            <div class="table-responsive">
                <table class="payment-table">
                    <thead>
                        <tr>
                            <th>Select</th>
                            <th>Fee Item</th>
                            <th>Balance</th>
                            <th>Allocate Amount</th>
                        </tr>
                    </thead>
                    <tbody>
        `;

        availableItems.forEach(function (item) {

            const id = Number(item.id);
            const balance = Number(item.balance_amount);

            html += `
                <tr>
                    <td>
                        <input type="checkbox"
                               class="fee-checkbox fee-item-checkbox"
                               data-id="${id}"
                               aria-label="Select ${escapeHtml(item.item_name)}">
                    </td>

                    <td>
                        <strong>${escapeHtml(item.item_name || 'Fee item')}</strong>

                        <div class="text-muted" style="font-size:11px;">
                            ${escapeHtml(item.academic_year || '')}
                            ${escapeHtml(item.term || '')}
                        </div>
                    </td>

                    <td class="amount">
                        ${money(balance)}
                    </td>

                    <td>
                        <input type="number"
                               class="form-control allocation-input fee-allocation-input"
                               name="allocations[${id}]"
                               data-id="${id}"
                               data-balance="${balance}"
                               min="0.01"
                               max="${balance}"
                               step="0.01"
                               placeholder="0.00"
                               disabled>
                    </td>
                </tr>
            `;
        });

        html += `
                    </tbody>
                </table>
            </div>
        `;

        selectionContainer.innerHTML = html;

        // Checkbox events.
        selectionContainer.querySelectorAll('.fee-item-checkbox')
            .forEach(function (checkbox) {

                checkbox.addEventListener('change', function () {

                    const id = this.dataset.id;

                    const amountInput = selectionContainer.querySelector(
                        '.fee-allocation-input[data-id="' + id + '"]'
                    );

                    if (!amountInput) {
                        return;
                    }

                    amountInput.disabled = !this.checked;

                    if (this.checked) {
                        amountInput.value = amountInput.dataset.balance;
                    } else {
                        amountInput.value = '';
                    }

                    updateAllocationTotal();
                });
            });

        // Amount input events.
        selectionContainer.querySelectorAll('.fee-allocation-input')
            .forEach(function (input) {

                input.addEventListener('input', function () {

                    const balance = Number(this.dataset.balance);
                    let amount = Number(this.value);

                    if (amount > balance) {
                        this.value = balance;
                    }

                    if (amount < 0) {
                        this.value = 0;
                    }

                    updateAllocationTotal();
                });
            });

        updateAllocationTotal();
    }

    // --------------------------------------------------
    // LIVE PAYMENT CALCULATIONS
    // --------------------------------------------------

    function updateAllocationTotal() {

        let total = 0;
        let remaining = 0;
        let count = 0;
        let valid = true;

        const inputs = selectionContainer.querySelectorAll(
            '.fee-allocation-input'
        );

        inputs.forEach(function (input) {

            if (input.disabled) {
                return;
            }

            const amount = Number(input.value || 0);
            const balance = Number(input.dataset.balance || 0);

            if (amount > 0) {
                total += amount;
                count++;

                remaining += Math.max(balance - amount, 0);
            }

            if (amount <= 0 || amount > balance) {
                valid = false;
            }
        });

        selectedCount.textContent = count;

        paymentTotal.textContent = money(total);
        allocationTotal.textContent = money(total);
        remainingBalance.textContent = money(remaining);

        // Update the breakdown whenever allocations change.
        updateFeeBreakdownProjection();

        submitButton.disabled =
            count === 0 ||
            total <= 0 ||
            !valid ||
            !studentSelect.value ||
            !selectedAcademicYear ||
            !selectedTerm;
    }

    // --------------------------------------------------
    // STUDENT SELECTION
    // --------------------------------------------------

    studentSelect.addEventListener('change', function () {

        const studentId = this.value;

        loadingRequest++;

        currentStudentId = null;

        resetStudentInformation();

        if (!studentId) {
            return;
        }

        loadStudentAssignments(studentId);
    });

    // --------------------------------------------------
    // ACADEMIC YEAR SELECTION
    // --------------------------------------------------

    academicYearSelect.addEventListener('change', function () {

        const academicYear = this.value;

        if (!currentStudentId || !academicYear) {
            return;
        }

        // Use the periods stored from the student's response.
        populateTerms(studentFeePeriods, academicYear);
    });

    // --------------------------------------------------
    // TERM SELECTION
    // --------------------------------------------------

    termSelect.addEventListener('change', function () {

        selectedTerm = this.value;

        if (!selectedTerm) {

            selectionContainer.innerHTML = `
                <div class="empty-state">
                    Select a term to view outstanding fee items.
                </div>
            `;

            availableItems = [];
            feeBreakdownItems = [];

            breakdownContainer.innerHTML = '';
            breakdownSection.style.display = 'none';

            updateAllocationTotal();

            return;
        }

        loadSelectedPeriod();
    });

    // --------------------------------------------------
    // FORM SUBMISSION VALIDATION
    // --------------------------------------------------

    paymentForm.addEventListener('submit', function (event) {

        const selectedInputs = selectionContainer.querySelectorAll(
            '.fee-allocation-input:not(:disabled)'
        );

        let hasValidAllocation = false;

        selectedInputs.forEach(function (input) {

            const amount = Number(input.value || 0);
            const balance = Number(input.dataset.balance || 0);

            if (amount > 0 && amount <= balance) {
                hasValidAllocation = true;
            }
        });

        if (!studentSelect.value) {
            event.preventDefault();
            alert('Please select a student first.');
            return;
        }

        if (!selectedAcademicYear || !selectedTerm) {
            event.preventDefault();
            alert('Please select an academic year and term.');
            return;
        }

        if (!hasValidAllocation) {
            event.preventDefault();
            alert('Please select at least one fee item and enter a valid allocation amount.');
            return;
        }

        submitButton.disabled = true;

        submitButton.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Recording Payment...
        `;
    });

// Restore button when returning to the payment form
window.addEventListener('pageshow', function () {
    submitButton.disabled = false;
    submitButton.innerHTML = 'Record Payment';
});
    // --------------------------------------------------
    // INITIAL LOAD
    // --------------------------------------------------

    if (studentSelect.value) {
        loadStudentAssignments(studentSelect.value);
    }

});
</script>
@endpush



