
@php
    $currentPayment = $feePayment ?? null;
@endphp

<div class="row g-3">
    <div class="col-md-6">
        <label for="student_id" class="form-label">Student <span class="text-danger">*</span></label>
        <select name="student_id" id="student_id" class="form-select" required>
            <option value="">Select student</option>
            @foreach($students as $student)
                <option value="{{ $student->id }}"
                    @selected(old('student_id', $currentPayment?->student_id) == $student->id)>
                    {{ $student->admission_number }} — {{ $student->full_name }}
                </option>
            @endforeach
        </select>
        @error('student_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="school_class_id" class="form-label">Class <span class="text-danger">*</span></label>
        <select name="school_class_id" id="school_class_id" class="form-select" required>
            <option value="">Select class</option>
            @foreach($classes as $class)
                <option value="{{ $class->id }}"
                    @selected(old('school_class_id', $currentPayment?->school_class_id) == $class->id)>
                    Grade {{ $class->grade }} {{ $class->stream }}
                    — {{ $class->academic_year }}
                </option>
            @endforeach
        </select>
        @error('school_class_id') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="fee_type" class="form-label">Fee Type <span class="text-danger">*</span></label>
        <select name="fee_type" id="fee_type" class="form-select" required>
            <option value="">Select fee type</option>
            @foreach(['Tuition', 'Activity', 'Transport', 'Boarding'] as $type)
                <option value="{{ $type }}"
                    @selected(old('fee_type', $currentPayment?->fee_type) === $type)>
                    {{ $type }}
                </option>
            @endforeach
        </select>
        @error('fee_type') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="payment_date" class="form-label">Payment Date <span class="text-danger">*</span></label>
        <input type="date" name="payment_date" id="payment_date" class="form-control"
               value="{{ old('payment_date', $currentPayment?->payment_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}"
               required>
        @error('payment_date') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="amount_due" class="form-label">Amount Due (KES) <span class="text-danger">*</span></label>
        <input type="number" min="0" step="0.01" name="amount_due" id="amount_due"
               class="form-control" placeholder="e.g. 25000.00"
               value="{{ old('amount_due', $currentPayment?->amount_due) }}" required>
        @error('amount_due') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="amount_paid" class="form-label">Amount Paid (KES) <span class="text-danger">*</span></label>
        <input type="number" min="0" step="0.01" name="amount_paid" id="amount_paid"
               class="form-control" placeholder="e.g. 10000.00"
               value="{{ old('amount_paid', $currentPayment?->amount_paid ?? 0) }}" required>
        @error('amount_paid') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="payment_method" class="form-label">Payment Method <span class="text-danger">*</span></label>
        <select name="payment_method" id="payment_method" class="form-select" required>
            <option value="">Select payment method</option>
            @foreach(['M-Pesa', 'Bank Transfer', 'Cash'] as $method)
                <option value="{{ $method }}"
                    @selected(old('payment_method', $currentPayment?->payment_method) === $method)>
                    {{ $method }}
                </option>
            @endforeach
        </select>
        @error('payment_method') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="transaction_reference" class="form-label">Transaction Reference</label>
        <input type="text" name="transaction_reference" id="transaction_reference"
               class="form-control" placeholder="Enter reference code (optional)"
               value="{{ old('transaction_reference', $currentPayment?->transaction_reference) }}">
        @error('transaction_reference') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-6">
        <label for="receipt_number" class="form-label">Receipt Number (Optional)</label>
        <input type="text" name="receipt_number" id="receipt_number"
               class="form-control" placeholder="Enter receipt number"
               value="{{ old('receipt_number', $currentPayment?->receipt_number) }}">
        @error('receipt_number') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
    </div>
</div>
