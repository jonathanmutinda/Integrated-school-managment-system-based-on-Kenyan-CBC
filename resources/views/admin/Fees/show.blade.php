
@extends('layouts.adminlte')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <small class="text-uppercase text-muted fw-semibold">School Administration</small>
            <h1 class="h3 mb-1">Payment Details</h1>
            <p class="text-muted mb-0">Record #{{ $feePayment->id }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.fee-payments.index') }}"
               class="btn btn-outline-secondary">Back</a>
            <a href="{{ route('admin.fee-payments.edit', $feePayment) }}"
               class="btn btn-primary">Edit Payment</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h2 class="h5 mb-0">Payment Information</h2>
        </div>
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-muted">Admission Number</small>
                    <div class="fw-semibold">{{ $feePayment->student->admission_number }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Student Name</small>
                    <div class="fw-semibold">{{ $feePayment->student->full_name }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Class</small>
                    <div class="fw-semibold">
                        Grade {{ $feePayment->schoolClass->grade }}
                        {{ $feePayment->schoolClass->stream }}
                        ({{ $feePayment->schoolClass->academic_year }})
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Fee Type</small>
                    <div class="fw-semibold">{{ $feePayment->fee_type }}</div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">Amount Due</small>
                    <div class="fw-semibold">
                        KES {{ number_format((float) $feePayment->amount_due, 2) }}
                    </div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">Amount Paid</small>
                    <div class="fw-semibold text-success">
                        KES {{ number_format((float) $feePayment->amount_paid, 2) }}
                    </div>
                </div>
                <div class="col-md-4">
                    <small class="text-muted">Outstanding Balance</small>
                    <div class="fw-semibold {{ $feePayment->balance > 0 ? 'text-danger' : 'text-success' }}">
                        KES {{ number_format($feePayment->balance, 2) }}
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Payment Date</small>
                    <div class="fw-semibold">{{ $feePayment->payment_date->format('d M Y') }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Payment Method</small>
                    <div class="fw-semibold">{{ $feePayment->payment_method }}</div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Transaction Reference</small>
                    <div class="fw-semibold">
                        {{ $feePayment->transaction_reference ?: '—' }}
                    </div>
                </div>
                <div class="col-md-6">
                    <small class="text-muted">Receipt Number</small>
                    <div class="fw-semibold">{{ $feePayment->receipt_number ?: '—' }}</div>
                </div>
            </div>

            <div class="alert alert-info mt-4 mb-0">
                This is a prototype record. No real payment or transaction has been processed.
            </div>
        </div>
    </div>
</div>
@endsection
