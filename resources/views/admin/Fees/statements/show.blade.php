
@extends('layouts.adminlte')

@section('title', 'Learner Fee Statement')

@section('content')

<style>
    .admin-fee-statement {
        color: #334155;
        padding-bottom: 25px;
    }

    .admin-fee-statement .page-heading {
        margin-bottom: 24px;
    }

    .admin-fee-statement .page-heading h3 {
        color: #1e293b;
        font-size: 23px;
        font-weight: 700;
        margin-bottom: 6px;
    }

    .admin-fee-statement .page-heading p {
        color: #64748b;
        font-size: 14px;
        margin: 0;
    }

    .admin-fee-statement .statement-card,
    .admin-fee-statement .summary-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        margin-bottom: 22px;
        overflow: hidden;
    }

    .admin-fee-statement .card-heading {
        padding: 17px 22px;
        border-bottom: 1px solid #e2e8f0;
        background: #fff;
    }

    .admin-fee-statement .card-heading h5 {
        color: #1e293b;
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .admin-fee-statement .card-body {
        padding: 22px;
    }

    .admin-fee-statement .section-label {
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .7px;
        text-transform: uppercase;
        margin-bottom: 18px;
    }

    .admin-fee-statement .info-label {
        display: block;
        color: #64748b;
        font-size: 12px;
        margin-bottom: 5px;
    }

    .admin-fee-statement .info-value {
        color: #1e293b;
        font-size: 14px;
        font-weight: 700;
        overflow-wrap: anywhere;
    }

    .admin-fee-statement .form-label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .admin-fee-statement .form-control,
    .admin-fee-statement .form-select {
        min-height: 43px;
        width: 100%;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        padding: 9px 12px;
        color: #334155;
        background: #fff;
        font-size: 14px;
        box-shadow: none;
    }

    .admin-fee-statement .form-control:focus,
    .admin-fee-statement .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
        outline: none;
    }

    .admin-fee-statement .btn-admin {
        min-height: 41px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 15px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        white-space: nowrap;
    }

    .admin-fee-statement .btn-primary-admin {
        background: #2563eb;
        color: #fff;
    }

    .admin-fee-statement .btn-primary-admin:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .admin-fee-statement .btn-outline-admin {
        background: #fff;
        border-color: #cbd5e1;
        color: #475569;
    }

    .admin-fee-statement .btn-outline-admin:hover {
        background: #f8fafc;
        color: #1e293b;
    }

    .admin-fee-statement .summary-card {
        height: 100%;
        margin-bottom: 0;
    }

    .admin-fee-statement .summary-card .card-body {
        padding: 21px;
    }

    .admin-fee-statement .summary-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 600;
    }

    .admin-fee-statement .summary-value {
        color: #1e293b;
        font-size: 21px;
        font-weight: 800;
        margin-top: 9px;
        overflow-wrap: anywhere;
    }

    .admin-fee-statement .summary-value.paid {
        color: #15803d;
    }

    .admin-fee-statement .summary-value.balance {
        color: #dc2626;
    }

    .admin-fee-statement .progress {
        height: 8px;
        margin-top: 10px;
        background: #e2e8f0;
        border-radius: 20px;
        overflow: hidden;
    }

    .admin-fee-statement .progress-bar {
        height: 100%;
        background: #16a34a;
        border-radius: 20px;
    }

    .admin-fee-statement .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .admin-fee-statement table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .admin-fee-statement thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .35px;
        text-transform: uppercase;
        padding: 14px 15px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .admin-fee-statement tbody td,
    .admin-fee-statement tfoot th {
        color: #475569;
        font-size: 13px;
        padding: 14px 15px;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    .admin-fee-statement tbody tr:hover {
        background: #f8fafc;
    }

    .admin-fee-statement .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-fee-statement .status-paid {
        color: #15803d;
        background: #dcfce7;
    }

    .admin-fee-statement .status-partial {
        color: #92400e;
        background: #fef3c7;
    }

    .admin-fee-statement .status-unpaid {
        color: #b91c1c;
        background: #fee2e2;
    }

    .admin-fee-statement .status-active {
        color: #15803d;
        background: #dcfce7;
    }

    .admin-fee-statement .empty-cell {
        text-align: center;
        color: #64748b;
        padding: 30px 15px;
    }

    .admin-fee-statement .amount-paid {
        color: #15803d;
        font-weight: 700;
    }

    .admin-fee-statement .text-right {
        text-align: right;
    }

    @media (max-width: 768px) {
        .admin-fee-statement .card-body {
            padding: 16px;
        }

        .admin-fee-statement .page-heading h3 {
            font-size: 20px;
        }

        .admin-fee-statement .page-actions {
            width: 100%;
        }

        .admin-fee-statement .page-actions .btn-admin {
            flex: 1;
        }

        .admin-fee-statement .summary-value {
            font-size: 19px;
        }
    }
</style>

<div class="admin-fee-statement">

    {{-- Page heading --}}
    <div class="page-heading d-flex justify-content-between align-items-center flex-wrap gap-3">

        <div>
            <h3>Fee Statement</h3>
            <p>Financial account for {{ $learner->full_name }}</p>
        </div>

        <div class="page-actions d-flex gap-2 flex-wrap">

            <a href="{{ route('admin.fees.statements') }}"
               class="btn-admin btn-outline-admin">
                <i class="bi bi-arrow-left"></i>
                Back
            </a>

            <a href="{{ route('admin.fees.statements.print', array_merge(
                    ['student' => $learner->id],
                    request()->only(['academic_year', 'term'])
                )) }}"
               target="_blank"
               class="btn-admin btn-primary-admin">
                <i class="bi bi-printer"></i>
                Print Statement
            </a>

        </div>
    </div>

    {{-- Learner information --}}
    <div class="statement-card">

        <div class="card-body">

            <div class="section-label">Learner Information</div>

            <div class="row g-4">

                <div class="col-md-3">
                    <span class="info-label">Learner Name</span>
                    <div class="info-value">{{ $learner->full_name }}</div>
                </div>

                <div class="col-md-3">
                    <span class="info-label">Admission Number</span>
                    <div class="info-value">{{ $learner->admission_number }}</div>
                </div>

                <div class="col-md-2">
                    <span class="info-label">Grade</span>
                    <div class="info-value">{{ $learner->grade ?? '—' }}</div>
                </div>

                <div class="col-md-2">
                    <span class="info-label">Stream</span>
                    <div class="info-value">{{ $learner->stream ?? '—' }}</div>
                </div>

                <div class="col-md-2">
                    <span class="info-label">Status</span>
                    <span class="status-badge status-active">Active</span>
                </div>

            </div>

        </div>

    </div>

    {{-- Academic filters --}}
    <div class="statement-card">

        <div class="card-body">

            <form method="GET"
                  action="{{ route('admin.fees.statements.show', $learner->id) }}">

                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label">Academic Year</label>

                        <select name="academic_year" class="form-select">
                            <option value="">All Academic Years</option>

                            @foreach($academicYears as $year)
                                <option value="{{ $year }}"
                                    @selected(request('academic_year') == $year)>
                                    {{ $year }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Term</label>

                        <select name="term" class="form-select">
                            <option value="">All Terms</option>

                            @foreach($terms as $term)
                                <option value="{{ $term }}"
                                    @selected(request('term') == $term)>
                                    {{ $term }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-4 d-flex gap-2 flex-wrap">

                        <button type="submit"
                                class="btn-admin btn-primary-admin">
                            <i class="bi bi-funnel"></i>
                            Apply Filter
                        </button>

                        <a href="{{ route('admin.fees.statements.show', $learner->id) }}"
                           class="btn-admin btn-outline-admin">
                            Reset
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Financial summary --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="card-body">
                    <div class="summary-label">Total Fees Charged</div>
                    <div class="summary-value">
                        KSh {{ number_format($totalFees, 2) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="card-body">
                    <div class="summary-label">Total Amount Paid</div>
                    <div class="summary-value paid">
                        KSh {{ number_format($totalPaid, 2) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="card-body">
                    <div class="summary-label">Outstanding Balance</div>
                    <div class="summary-value balance">
                        KSh {{ number_format($balance, 2) }}
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="summary-card">
                <div class="card-body">

                    <div class="summary-label">Payment Progress</div>

                    <div class="summary-value">
                        {{ $totalFees > 0 ? number_format(($totalPaid / $totalFees) * 100, 1) : 0 }}%
                    </div>

                    <div class="progress">
                        <div class="progress-bar"
                             style="width: {{ $totalFees > 0 ? min(100, ($totalPaid / $totalFees) * 100) : 0 }}%">
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- Assigned fee structures --}}
    <div class="statement-card">

        <div class="card-heading">
            <h5>Assigned Fee Structures</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>Fee Structure</th>
                            <th>Academic Year</th>
                            <th>Term</th>
                            <th>Total Fees</th>
                            <th>Assignment Status</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($assignments as $assignment)

                            <tr>

                                <td>
                                    {{ $assignment->feeStructure?->name ?? 'Fee Structure' }}
                                </td>

                                <td>{{ $assignment->academic_year }}</td>

                                <td>{{ $assignment->term }}</td>

                                <td>
                                    KSh {{ number_format((float) $assignment->total_amount, 2) }}
                                </td>

                                <td>
                                    @php
                                        $statusClass = match ($assignment->status) {
                                            'paid' => 'status-paid',
                                            'partial' => 'status-partial',
                                            default => 'status-unpaid',
                                        };
                                    @endphp

                                    <span class="status-badge {{ $statusClass }}">
                                        {{ ucfirst($assignment->status) }}
                                    </span>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-cell">
                                    No fee assignments found for this learner.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- Fee breakdown --}}
    <div class="statement-card">

        <div class="card-heading">
            <h5>Fee Breakdown</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>Fee Description</th>
                            <th>Fee Structure</th>
                            <th>Year</th>
                            <th>Term</th>
                            <th class="text-right">Amount</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($feeBreakdown as $item)

                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['structure'] }}</td>
                                <td>{{ $item['academic_year'] }}</td>
                                <td>{{ $item['term'] }}</td>

                                <td class="text-right">
                                    KSh {{ number_format($item['amount'], 2) }}
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-cell">
                                    No fee item details are available.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- Payment history --}}
    <div class="statement-card">

        <div class="card-heading">
            <h5>Payment History</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table>

                    <thead>
                        <tr>
                            <th>Payment Date</th>
                            <th>Receipt Number</th>
                            <th>Payment Method</th>
                            <th>Transaction Reference</th>
                            <th class="text-right">Amount Paid</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($payments as $payment)

                            <tr>

                                <td>
                                    {{ $payment->payment_date
                                        ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y')
                                        : '—' }}
                                </td>

                                <td>{{ $payment->receipt_number ?? '—' }}</td>

                                <td>{{ $payment->payment_method ?? '—' }}</td>

                                <td>{{ $payment->transaction_reference ?? '—' }}</td>

                                <td class="text-right amount-paid">
                                    KSh {{ number_format((float) $payment->amount_paid, 2) }}
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="5" class="empty-cell">
                                    No payments recorded for this learner.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                    @if($payments->count())
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-right">Total Paid</th>
                                <th class="text-right amount-paid">
                                    KSh {{ number_format($totalPaid, 2) }}
                                </th>
                            </tr>
                        </tfoot>
                    @endif

                </table>

            </div>

        </div>

    </div>

</div>

@endsection
