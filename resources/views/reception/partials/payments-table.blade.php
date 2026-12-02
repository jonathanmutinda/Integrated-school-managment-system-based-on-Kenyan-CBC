
@php
    $isAdmin = request()->routeIs('admin.fee-payments.*');

    $receiptRoute = $isAdmin
        ? 'admin.fee-payments.receipt'
        : 'reception.fees.receipt';

    $printRoute = $isAdmin
        ? null
        : 'reception.fees.receipt.print';
@endphp

<div class="table-responsive">
    <table class="table table-hover align-middle mb-0 payments-history-table">
        <thead>
            <tr>
                <th>Receipt Number</th>
                <th>Student</th>
                <th>Admission No.</th>
                <th>Class / Grade</th>
                <th>Payment Method</th>
                <th>Amount</th>
                <th>Payment Date</th>
                <th>Recorded By</th>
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
                            {{ $payment->receipt_number }}
                        </span>
                    </td>

                    <td>
                        <div class="fw-semibold">
                            {{ $student?->full_name ?? 'Unknown Student' }}
                        </div>
                    </td>

                    <td>{{ $student?->admission_number ?? '—' }}</td>

                    <td>{{ $className !== '' ? $className : '—' }}</td>

                    <td>{{ $method }}</td>

                    <td class="fw-semibold">
                        KSh {{ number_format((float) $payment->amount_paid, 2) }}
                    </td>

                    <td>
                        {{ $payment->payment_date?->format('d M Y') ?? '—' }}
                    </td>

                    <td>
                        <div class="fw-semibold">
                            {{ $payment->recordedBy?->name ?? 'Not available' }}
                        </div>
                    </td>

                    <td>
                        <span class="badge rounded-pill bg-success-subtle text-success-emphasis">
                            Recorded
                        </span>
                    </td>

                    <td class="text-end">
                        <div class="d-flex justify-content-end gap-1">
                            <a href="{{ route($receiptRoute, $payment->id) }}"
                               class="btn btn-sm btn-light"
                               title="View receipt">
                                <i class="bi bi-eye"></i>
                            </a>

                            @if (!$isAdmin)
                                <a href="{{ route($printRoute, $payment->id) }}"
                                   class="btn btn-sm btn-light"
                                   title="Print receipt"
                                   target="_blank">
                                    <i class="bi bi-printer"></i>
                                </a>
                            @endif
                        </div>
                    </td>
                </tr>

            @empty
                <tr>
                    <td colspan="10" class="text-center py-4">
                        No payments recorded yet.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
