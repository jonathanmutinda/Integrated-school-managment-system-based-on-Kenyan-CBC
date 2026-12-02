
@extends('accountant.layouts.app')

@section('title', 'All Payments')
@section('page-title', 'All Payments')

@section('content')

<div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
    <div>
        <h4 class="mb-1">All Payments</h4>
        <p class="text-secondary mb-0">
            Review all student fee payments and issued receipts.
        </p>
    </div>

   
</div>
<form method="GET"
      action="{{ route('accountant.payments.index') }}"
      class="mb-3">

    <div class="row g-2 align-items-center">
        <div class="col-md-6 col-lg-5">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-search"></i>
                </span>

                <input type="text"
                       name="search"
                       class="form-control"
                       placeholder="Search receipt, student, admission number..."
                       value="{{ $search ?? '' }}">
            </div>
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                Search
            </button>
        </div>

        <div class="col-auto">
            <a href="{{ route('accountant.payments.index') }}"
               class="btn btn-light border">
                Reset
            </a>
        </div>
    </div>
</form>

<div class="card border-0 shadow-sm overflow-hidden">

    <div class="card-header bg-white py-3">
        <h5 class="mb-0">Payment Records</h5>
        <small class="text-secondary">
            {{ $payments->total() }} payment records found
        </small>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">

            <thead class="table-light">
                <tr>
                    <th>Receipt Number</th>
                    <th>Student</th>
                    <th>Admission No.</th>
                    <th>Class / Grade</th>
                    <th>Payment Method</th>
                    <th>Amount</th>
                    <th>Payment Date</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($payments as $payment)

                    @php
                        $student = $payment->student;

                        $className = $payment->schoolClass
                            ? trim(
                                ($payment->schoolClass->grade ?? '') . ' ' .
                                ($payment->schoolClass->stream ?? '')
                            )
                            : trim(
                                ($student->grade ?? '') . ' ' .
                                ($student->stream ?? '')
                            );

                        $method = match (strtolower($payment->payment_method ?? '')) {
                            'mpesa' => 'M-Pesa',
                            'bank' => 'Bank Transfer',
                            'cash' => 'Cash',
                            'cheque' => 'Cheque',
                            default => ucfirst($payment->payment_method ?? 'Other'),
                        };
                    @endphp

                    <tr>
                        <td>
                            <span class="font-monospace small">
                                {{ $payment->receipt_number ?? '—' }}
                            </span>
                        </td>

                        <td>
                            <span class="fw-semibold">
                                {{ $student?->full_name ?? 'Unknown Student' }}
                            </span>
                        </td>

                        <td>
                            {{ $student?->admission_number ?? '—' }}
                        </td>

                        <td>
                            {{ $className !== '' ? $className : '—' }}
                        </td>

                        <td>{{ $method }}</td>

                        <td class="fw-semibold">
                            KSh {{ number_format((float) $payment->amount_paid, 2) }}
                        </td>

                        <td>
                            {{ $payment->payment_date?->format('d M Y') ?? '—' }}
                        </td>

                        <td>
                            <span class="badge rounded-pill bg-success-subtle text-success-emphasis">
                                Recorded
                            </span>
                        </td>

                        <td class="text-end">
                            <div class="d-flex justify-content-end gap-1">

                                <a href="{{ route('accountant.payments.receipt', $payment->id) }}"
                                   class="btn btn-sm btn-light"
                                   title="View receipt">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('accountant.payments.receipt.print', $payment->id) }}"
                                   class="btn btn-sm btn-light"
                                   title="Print receipt"
                                   target="_blank">
                                    <i class="bi bi-printer"></i>
                                </a>

                            </div>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="9" class="text-center text-secondary py-5">
                            <i class="bi bi-receipt fs-2 d-block mb-2"></i>
                            No payment records found.
                        </td>
                    </tr>

                @endforelse
            </tbody>

        </table>
    </div>

    <div class="card-footer bg-white">
       {{ $payments->onEachSide(1)->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection
