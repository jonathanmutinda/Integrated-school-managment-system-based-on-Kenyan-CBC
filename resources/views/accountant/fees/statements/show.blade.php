
@extends('accountant.layouts.app')

@section('title', 'Learner Fee Statement')
@section('page-title', 'Learner Fee Statement')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Fee Statement</h4>
            <p class="text-muted mb-0">
                Financial account for {{ $learner->full_name }}
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('accountant.fees.statements') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            <a href="{{ route('accountant.fees.statements.print', array_merge(
                    ['student' => $learner->id],
                    request()->only(['academic_year', 'term'])
                )) }}"
               target="_blank"
               class="btn btn-primary">
                <i class="bi bi-printer me-1"></i> Print Statement
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <h6 class="fw-bold text-uppercase text-muted mb-3">
                Learner Information
            </h6>

            <div class="row g-3">
                <div class="col-md-3">
                    <small class="text-muted">Learner Name</small>
                    <div class="fw-semibold">{{ $learner->full_name }}</div>
                </div>

                <div class="col-md-3">
                    <small class="text-muted">Admission Number</small>
                    <div class="fw-semibold">{{ $learner->admission_number }}</div>
                </div>

                <div class="col-md-2">
                    <small class="text-muted">Grade</small>
                    <div class="fw-semibold">{{ $learner->grade ?? '—' }}</div>
                </div>

                <div class="col-md-2">
                    <small class="text-muted">Stream</small>
                    <div class="fw-semibold">{{ $learner->stream ?? '—' }}</div>
                </div>

                <div class="col-md-2">
                    <small class="text-muted">Status</small>
                    <div>
                        <span class="badge bg-success">Active</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET"
                  action="{{ route('accountant.fees.statements.show', $learner->id) }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Academic Year</label>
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
                        <label class="form-label fw-semibold">Term</label>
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

                    <div class="col-md-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Apply Filter
                        </button>
                        <a href="{{ route('accountant.fees.statements.show', $learner->id) }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Total Fees Charged</small>
                    <h4 class="fw-bold mt-2 mb-0">
                        KSh {{ number_format($totalFees, 2) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Total Amount Paid</small>
                    <h4 class="fw-bold text-success mt-2 mb-0">
                        KSh {{ number_format($totalPaid, 2) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Outstanding Balance</small>
                    <h4 class="fw-bold text-danger mt-2 mb-0">
                        KSh {{ number_format($balance, 2) }}
                    </h4>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <small class="text-muted">Payment Progress</small>
                    <h4 class="fw-bold mt-2 mb-2">
                        {{ $totalFees > 0 ? number_format(($totalPaid / $totalFees) * 100, 1) : 0 }}%
                    </h4>

                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-success"
                             style="width: {{ $totalFees > 0 ? min(100, ($totalPaid / $totalFees) * 100) : 0 }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Assigned Fee Structures</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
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
                                    <span class="badge
                                        {{ $assignment->status === 'paid'
                                            ? 'bg-success'
                                            : ($assignment->status === 'partial'
                                                ? 'bg-warning text-dark'
                                                : 'bg-danger') }}">
                                        {{ ucfirst($assignment->status) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No fee assignments found for this learner.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Fee Breakdown</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Fee Description</th>
                            <th>Fee Structure</th>
                            <th>Year</th>
                            <th>Term</th>
                            <th class="text-end">Amount</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($feeBreakdown as $item)
                            <tr>
                                <td>{{ $item['name'] }}</td>
                                <td>{{ $item['structure'] }}</td>
                                <td>{{ $item['academic_year'] }}</td>
                                <td>{{ $item['term'] }}</td>
                                <td class="text-end">
                                    KSh {{ number_format($item['amount'], 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No fee item details are available.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Payment History</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Payment Date</th>
                            <th>Receipt Number</th>
                            <th>Payment Method</th>
                            <th>Transaction Reference</th>
                            <th class="text-end">Amount Paid</th>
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

                                <td class="text-end fw-semibold text-success">
                                    KSh {{ number_format((float) $payment->amount_paid, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-4">
                                    No payments recorded for this learner.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                    @if($payments->count())
                        <tfoot>
                            <tr>
                                <th colspan="4" class="text-end">Total Paid</th>
                                <th class="text-end text-success">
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
