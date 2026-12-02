@extends($dashboardLayout)

@section('title', 'Daily Payment Report')
@section('page-title', 'Daily Payment Report')

@push('styles')
<style>
    .daily-report-page {
        color: #334155;
    }

    .daily-report-page .report-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .daily-report-page .summary-card {
        padding: 20px;
        height: 100%;
    }
    
    /* Light scrollbar for daily payment report */
.daily-report-page .table-responsive {
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f8fafc;
}

.daily-report-page .table-responsive::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.daily-report-page .table-responsive::-webkit-scrollbar-track {
    background: #f8fafc !important;
    border-radius: 10px;
}

.daily-report-page .table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 10px;
    border: 2px solid #f8fafc;
}

.daily-report-page .table-responsive::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}
    .daily-report-page .summary-label {
        color: #64748b;
        font-size: 13px;
        margin-bottom: 8px;
    }

    .daily-report-page .summary-value {
        color: #172554;
        font-size: 25px;
        font-weight: 700;
        margin: 0;
    }

    .daily-report-page .summary-icon {
        width: 42px;
        height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #eff6ff;
        color: #2563eb;
        font-size: 19px;
    }

    .daily-report-page .report-heading {
        color: #1e293b;
        font-weight: 700;
        font-size: 16px;
    }

    .daily-report-page .form-control,
    .daily-report-page .form-select {
        min-height: 40px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        background-color: #fff;
        color: #334155;
    }

    .daily-report-page .form-control:focus,
    .daily-report-page .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .daily-report-page .table {
        margin-bottom: 0;
        vertical-align: middle;
    }

    .daily-report-page .table thead th {
        background: #f8fafc !important;
        color: #475569 !important;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .3px;
        padding: 13px 12px;
        white-space: nowrap;
        border-bottom: 1px solid #e2e8f0;
    }

    .daily-report-page .table tbody td {
        background: #fff !important;
        color: #334155 !important;
        font-size: 13px;
        padding: 13px 12px;
        border-bottom: 1px solid #edf1f5;
    }

    .daily-report-page .table tbody tr:hover td {
        background: #f8fafc !important;
    }

    .daily-report-page .receipt-number {
        color: #2563eb;
        font-weight: 700;
    }

    .daily-report-page .student-name {
        color: #1e293b;
        font-weight: 600;
    }

    .daily-report-page .method-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #eff6ff;
        color: #1d4ed8;
        font-size: 11px;
        font-weight: 600;
    }

    .daily-report-page .status-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 20px;
        background: #ecfdf5;
        color: #047857;
        font-size: 11px;
        font-weight: 600;
    }

    .daily-report-page .btn-report {
        min-height: 39px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        padding: 8px 14px;
    }

    .daily-report-page .empty-state {
        padding: 45px 15px;
        text-align: center;
        color: #64748b;
    }

    .daily-report-page .empty-state i {
        font-size: 32px;
        color: #94a3b8;
        margin-bottom: 12px;
    }

    @media print {
        body {
            background: #fff !important;
        }

        .daily-report-page .no-print,
        .main-sidebar,
        .main-header,
        .app-sidebar,
        .app-header,
        .pagination {
            display: none !important;
        }

        .daily-report-page .report-card {
            border: none;
            box-shadow: none;
        }

        .daily-report-page .table thead th,
        .daily-report-page .table tbody td {
            color: #000 !important;
            background: #fff !important;
            border: 1px solid #ddd !important;
        }

        .daily-report-page {
            padding: 0 !important;
        }
    }
</style>
@endpush

@section('content')

<div class="daily-report-page">

    {{-- Report heading and date filter --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="mb-1 fw-bold">Daily Payment Report</h4>
            <p class="text-muted mb-0" style="font-size: 13px;">
                View all fee payments received on a selected date.
            </p>
        </div>

        <div class="no-print">
            <button type="button"
                    onclick="window.print()"
                    class="btn btn-outline-secondary btn-report">
                <i class="fas fa-print me-1"></i> Print Report
            </button>
        </div>
    </div>

    {{-- Date filter --}}
    <div class="report-card p-3 mb-4 no-print">
        <form method="GET" action="{{ route($dailyReportRoute ?? 'accountant.payments.daily-report') }}">
            <div class="row align-items-end g-3">

                <div class="col-md-4">
                    <label for="report_date" class="form-label fw-semibold">
                        Select Payment Date
                    </label>

                    <input type="date"
                           name="date"
                           id="report_date"
                           class="form-control"
                           value="{{ $selectedDate ?? request('date', now()->toDateString()) }}"
                           required>
                </div>

                <div class="col-md-auto">
                    <button type="submit" class="btn btn-primary btn-report">
                        <i class="fas fa-filter me-1"></i> Generate Report
                    </button>
                </div>

                <div class="col-md-auto">
                    <a href="{{ route($dailyReportRoute ?? 'accountant.payments.daily-report') }}"
                       class="btn btn-outline-secondary btn-report">
                        <i class="fas fa-calendar-day me-1"></i> Today
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Selected date --}}
    <div class="mb-3">
        <span class="text-muted" style="font-size: 13px;">
            Report for:
        </span>
        <strong>
            {{ \Carbon\Carbon::parse($selectedDate ?? now()->toDateString())->format('d M Y') }}
        </strong>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="report-card summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Total Receipts</div>
                        <p class="summary-value">
                            {{ number_format($receiptCount ?? 0) }}
                        </p>
                    </div>
                    <div class="summary-icon">
                        <i class="fas fa-receipt"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="report-card summary-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="summary-label">Total Amount Collected</div>
                        <p class="summary-value">
                            KES {{ number_format($totalCollected ?? 0, 2) }}
                        </p>
                    </div>
                    <div class="summary-icon">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Payments table --}}
    <div class="report-card">

        <div class="p-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="report-heading mb-0">Payment Receipts</h5>

            <span class="text-muted" style="font-size: 12px;">
                {{ number_format($receiptCount ?? 0) }} receipt(s)
            </span>
        </div>

        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Receipt No.</th>
                        <th>Student</th>
                        <th>Admission No.</th>
                        <th>Class / Grade</th>
                        <th>Payment Method</th>
                        <th class="text-end">Amount</th>
                        <th>Payment Date</th>
                        <th>Status</th>
                        <th class="text-center no-print">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($payments as $payment)

                        @php
                            $student = $payment->student;

                            $studentName = $student
                                ? trim(collect([
                                    $student->first_name,
                                    $student->middle_name,
                                    $student->last_name
                                ])->filter()->implode(' '))
                                : 'Unknown Student';

                            $className = $payment->schoolClass
                                ? $payment->schoolClass->name
                                : ($student
                                    ? trim(($student->grade ?? '') . ' ' . ($student->stream ?? ''))
                                    : '—');

                            $methodLabels = [
                                'mpesa' => 'M-Pesa',
                                'bank' => 'Bank Transfer',
                                'cash' => 'Cash',
                                'cheque' => 'Cheque',
                            ];

                            $method = strtolower($payment->payment_method ?? '');
                        @endphp

                        <tr>
                            <td>
                                <span class="receipt-number">
                                    {{ $payment->receipt_number ?? '—' }}
                                </span>
                            </td>

                            <td>
                                <span class="student-name">
                                    {{ $studentName }}
                                </span>
                            </td>

                            <td>
                                {{ $student->admission_number ?? '—' }}
                            </td>

                            <td>
                                {{ $className ?: '—' }}
                            </td>

                            <td>
                                <span class="method-badge">
                                    {{ $methodLabels[$method] ?? ucfirst($method ?: 'Unknown') }}
                                </span>
                            </td>

                            <td class="text-end fw-semibold">
                                KES {{ number_format((float) $payment->amount_paid, 2) }}
                            </td>

                            <td>
                                {{ $payment->payment_date
                                    ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y')
                                    : '—' }}
                            </td>

                            <td>
                                <span class="status-badge">Recorded</span>
                            </td>

                            <td class="text-center no-print">
                                <div class="d-flex justify-content-center gap-2">

                                    <a href="{{ route($receiptRoute ?? 'accountant.payments.receipt', $payment->id) }}"
                                       class="btn btn-sm btn-outline-primary"
                                       title="View Receipt">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    <a href="{{ route($printReceiptRoute ?? 'accountant.payments.receipt.print', $payment->id) }}"
                                       target="_blank"
                                       class="btn btn-sm btn-outline-secondary"
                                       title="Print Receipt">
                                        <i class="fas fa-print"></i>
                                    </a>

                                </div>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="9">
                                <div class="empty-state">
                                    <i class="fas fa-receipt d-block"></i>
                                    <h6 class="fw-semibold text-dark">No Payments Found</h6>
                                    <p class="mb-0">
                                        No payment receipts were recorded for
                                        {{ \Carbon\Carbon::parse($selectedDate ?? now()->toDateString())->format('d M Y') }}.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

        @if(method_exists($payments, 'links'))
            <div class="p-3">
                {{ $payments->onEachSide(1)->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

</div>

@endsection
