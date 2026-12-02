@extends('layouts.adminlte')

@section('title', 'Fee Payments')

@section('content')
<div class="container-fluid py-3 fee-payments-page">

    {{-- Page heading --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <small class="text-uppercase text-muted fw-semibold">
                SCHOOL FINANCE
            </small>
            <h3 class="fw-bold mb-1">Fee Payments</h3>
            <p class="text-muted mb-0">
                Monitor student fee accounts, payments and outstanding balances.
            </p>
        </div>

        <a href="{{ route('admin.fee-payments.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Add Payment
        </a>
    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted fw-semibold mb-2">Total Amount Due</p>
                            <h4 class="fw-bold mb-0">
                                KES {{ number_format($totalDue, 2) }}
                            </h4>
                        </div>
                        <div class="rounded-3 bg-primary-subtle text-primary p-3">
                            <i class="bi bi-wallet2 fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted fw-semibold mb-2">Total Paid</p>
                            <h4 class="fw-bold text-success mb-0">
                                KES {{ number_format($totalPaid, 2) }}
                            </h4>
                        </div>
                        <div class="rounded-3 bg-success-subtle text-success p-3">
                            <i class="bi bi-cash-stack fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <p class="text-muted fw-semibold mb-2">Outstanding Balance</p>
                            <h4 class="fw-bold text-danger mb-0">
                                KES {{ number_format($totalBalance, 2) }}
                            </h4>
                        </div>
                        <div class="rounded-3 bg-danger-subtle text-danger p-3">
                            <i class="bi bi-exclamation-circle fs-4"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- Search and filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.fee-payments.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-lg-5">
                        <label class="form-label fw-semibold">Search Learner</label>
                        <input type="search"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Admission number or learner name">
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">Fee Type</label>
                        <select name="fee_type" class="form-select">
                            <option value="">All Fee Types</option>
                            @foreach(['Tuition', 'Activity', 'Transport', 'Boarding'] as $type)
                                <option value="{{ $type }}"
                                    @selected(request('fee_type') == $type)>
                                    {{ $type }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i>
                            Search
                        </button>

                        <a href="{{ route('admin.fee-payments.index') }}"
                           class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Payments table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="fw-bold mb-1">Payment Records</h5>
                <small class="text-muted">
                    Student fee payment accounts
                </small>
            </div>

            <span class="badge bg-primary-subtle text-primary">
                {{ $payments->total() }} Records
            </span>
        </div>

        <div class="card-body p-0">

            @if($payments->count())

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-3">Admission No.</th>
                                <th>Learner Name</th>
                                <th>Class</th>
                                <th>Fee Type</th>
                                <th>Amount Due</th>
                                <th>Paid</th>
                                <th>Balance</th>
                                <th class="text-end pe-3">Actions</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($payments as $payment)
                                <tr>
                                    <td class="ps-3 fw-semibold">
                                        {{ $payment->student->admission_number ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $payment->student->full_name ?? 'Unknown Learner' }}
                                    </td>

                                    <td>
                                        @if($payment->schoolClass)
                                            {{ $payment->schoolClass->grade }}
                                            {{ $payment->schoolClass->stream }}
                                        @else
                                            —
                                        @endif
                                    </td>

                                    <td>
                                        <span class="badge bg-light text-dark border">
                                            {{ $payment->fee_type }}
                                        </span>
                                    </td>

                                    <td>
                                        KES {{ number_format((float) $payment->amount_due, 2) }}
                                    </td>

                                    <td class="text-success fw-semibold">
                                        KES {{ number_format((float) $payment->amount_paid, 2) }}
                                    </td>

                                    <td class="fw-semibold {{ $payment->balance > 0 ? 'text-danger' : 'text-success' }}">
                                        KES {{ number_format($payment->balance, 2) }}
                                    </td>

                                    <td class="text-end pe-3">
                                        <div class="d-flex justify-content-end gap-2">

                                            <a href="{{ route('admin.fee-payments.show', $payment) }}"
                                               class="btn btn-sm btn-outline-primary"
                                               title="View">
                                                <i class="bi bi-eye"></i>
                                            </a>

                                            <a href="{{ route('admin.fee-payments.edit', $payment) }}"
                                               class="btn btn-sm btn-outline-secondary"
                                               title="Edit">
                                                <i class="bi bi-pencil"></i>
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('admin.fee-payments.destroy', $payment) }}"
                                                  onsubmit="return confirm('Are you sure you want to delete this payment record?')">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="btn btn-sm btn-outline-danger"
                                                        title="Delete">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>

                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>

                    </table>
                </div>

            @else

                <div class="text-center py-5">
                    <i class="bi bi-receipt text-muted" style="font-size: 42px;"></i>

                    <h5 class="fw-bold mt-3">No Payment Records Found</h5>

                    <p class="text-muted mb-3">
                        There are no payment records matching your search.
                    </p>

                    <a href="{{ route('admin.fee-payments.create') }}"
                       class="btn btn-primary">
                        <i class="bi bi-plus-lg me-1"></i>
                        Record Payment
                    </a>
                </div>

            @endif

        </div>

        @if($payments->hasPages())
            <div class="card-footer bg-white py-3">
                {{ $payments->links('pagination::bootstrap-5') }}
            </div>
        @endif

    </div>

</div>
@endsection
