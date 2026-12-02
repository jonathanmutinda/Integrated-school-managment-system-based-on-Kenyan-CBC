@extends('accountant.layouts.app')

@section('title', 'Payment Plans')
@section('page-title', 'Payment Plans')

@section('content')

@php
    $money = fn ($amount) => 'KSh ' . number_format((float) $amount, 2);
@endphp

<style>
    .plans-page {
        color: #334155;
    }

    .plans-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .plans-stat-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .plans-stat-value {
        color: #172554;
        font-size: 25px;
        font-weight: 700;
        margin-top: 8px;
    }

    .plans-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
    }

    .plans-page .form-label {
        font-weight: 600;
        color: #334155;
        font-size: 13px;
    }

    .plans-page .form-control,
    .plans-page .form-select {
        min-height: 42px;
        border-color: #dbe2ea;
        border-radius: 8px;
    }

    .plans-page .form-control:focus,
    .plans-page .form-select:focus {
        border-color: #2563eb;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
    }

    .plans-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 14px;
    }

    .plans-table td {
        padding: 15px 14px;
        vertical-align: middle;
        font-size: 13px;
    }

    .plans-table tbody tr:hover {
        background: #f8fafc;
    }

    .plan-progress {
        height: 7px;
        background: #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .plan-progress-bar {
        height: 100%;
        background: #2563eb;
        border-radius: 10px;
    }

    .plan-badge {
        display: inline-block;
        padding: 5px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
    }

    .plan-active {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .plan-completed {
        background: #dcfce7;
        color: #15803d;
    }

    .plan-overdue {
        background: #fee2e2;
        color: #b91c1c;
    }

    .plan-cancelled {
        background: #f1f5f9;
        color: #475569;
    }

    .plans-page .btn-primary {
        background: #2563eb;
        border-color: #2563eb;
        border-radius: 8px;
        font-weight: 600;
    }

    .plans-page .btn-light {
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        font-weight: 600;
    }
</style>

<div class="plans-page">

    {{-- PAGE HEADER --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h4 class="fw-bold mb-1">Payment Plans</h4>

            <p class="text-muted mb-0">
                Manage instalment agreements made with parents and guardians.
            </p>
        </div>

        <div>
            <a href="{{ route('accountant.fees.plans') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Create Payment Plan
            </a>
        </div>

    </div>


    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        <div class="col-xl-3 col-md-6">
            <div class="plans-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="plans-stat-label">Total Plans</div>
                        <div class="plans-stat-value">
                            {{ number_format($stats['total']) }}
                        </div>
                    </div>

                    <div class="plans-icon bg-primary-subtle text-primary">
                        <i class="bi bi-clipboard-data"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="plans-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="plans-stat-label">Active Plans</div>
                        <div class="plans-stat-value text-primary">
                            {{ number_format($stats['active']) }}
                        </div>
                    </div>

                    <div class="plans-icon bg-primary-subtle text-primary">
                        <i class="bi bi-calendar-check"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="plans-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="plans-stat-label">Completed Plans</div>
                        <div class="plans-stat-value text-success">
                            {{ number_format($stats['completed']) }}
                        </div>
                    </div>

                    <div class="plans-icon bg-success-subtle text-success">
                        <i class="bi bi-check-circle"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="plans-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <div class="plans-stat-label">Overdue Plans</div>
                        <div class="plans-stat-value text-danger">
                            {{ number_format($stats['overdue']) }}
                        </div>
                    </div>

                    <div class="plans-icon bg-danger-subtle text-danger">
                        <i class="bi bi-exclamation-circle"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>


    {{-- SEARCH AND FILTERS --}}
    <div class="plans-card mb-4">

        <h6 class="fw-bold mb-3">
            <i class="bi bi-funnel me-2 text-primary"></i>
            Search and Filter Payment Plans
        </h6>

        <form method="GET"
              action="{{ route('accountant.fees.plans') }}">

            <div class="row g-3 align-items-end">

                <div class="col-lg-5 col-md-6">
                    <label class="form-label">Search Learner</label>

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Name or admission number"
                           value="{{ request('search') }}">
                </div>

                <div class="col-lg-3 col-md-6">
                    <label class="form-label">Grade</label>

                    <select name="grade" class="form-select">
                        <option value="">All Grades</option>

                        @foreach($grades as $grade)
                            <option value="{{ $grade }}"
                                @selected(request('grade') == $grade)>
                                {{ $grade }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-lg-2 col-md-6">
                    <label class="form-label">Status</label>

                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>
                        <option value="active"
                            @selected(request('status') === 'active')>
                            Active
                        </option>
                        <option value="completed"
                            @selected(request('status') === 'completed')>
                            Completed
                        </option>
                        <option value="overdue"
                            @selected(request('status') === 'overdue')>
                            Overdue
                        </option>
                        <option value="cancelled"
                            @selected(request('status') === 'cancelled')>
                            Cancelled
                        </option>
                    </select>
                </div>

                <div class="col-lg-2 col-md-6 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search"></i>
                        Search
                    </button>

                    <a href="{{ route('accountant.fees.plans') }}"
                       class="btn btn-light">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </div>

        </form>

    </div>


    {{-- PAYMENT PLANS TABLE --}}
    <div class="plans-card p-0">

        <div class="p-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>
                <h6 class="fw-bold mb-1">Payment Plan Records</h6>

                <small class="text-muted">
                    Showing {{ $plans->firstItem() ?? 0 }}
                    to {{ $plans->lastItem() ?? 0 }}
                    of {{ $plans->total() }} records
                </small>
            </div>

        </div>

        <div class="table-responsive">

            <table class="table plans-table mb-0">

                <thead>
                    <tr>
                        <th>Learner</th>
                        <th>Grade</th>
                        <th>Agreed Amount</th>
                        <th>Amount Paid</th>
                        <th>Remaining</th>
                        <th>Progress</th>
                        <th>Next Instalment</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($plans as $plan)

                        @php
                            $student = $plan->student;

                            $amountPaid = (float) $plan->amount_paid;
                            $remaining = (float) $plan->remaining_amount;
                            $progress = (float) $plan->progress_percentage;

                            $nextInstallment = $plan->installments
                                ->first(fn ($item) => (float) $item->amount_paid < (float) $item->amount_due);

                            $isOverdue = $plan->status === 'active'
                                && $plan->installments->contains(function ($item) {
                                    return $item->due_date->lt(today())
                                        && (float) $item->amount_paid < (float) $item->amount_due;
                                });
                        @endphp

                        <tr>

                            <td>
                                <div class="fw-bold">
                                    {{ $student?->full_name
                                        ?? trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? '')) }}
                                </div>

                                <small class="text-muted">
                                    {{ $student?->admission_number ?? 'N/A' }}
                                </small>
                            </td>

                            <td>
                                {{ $student?->grade ?? 'N/A' }}
                                @if($student?->stream)
                                    <small class="text-muted">
                                        / {{ $student->stream }}
                                    </small>
                                @endif
                            </td>

                            <td class="fw-semibold">
                                {{ $money($plan->agreed_amount) }}
                            </td>

                            <td class="text-success fw-semibold">
                                {{ $money($amountPaid) }}
                            </td>

                            <td class="text-danger fw-semibold">
                                {{ $money($remaining) }}
                            </td>

                            <td style="min-width: 120px;">
                                <div class="d-flex justify-content-between mb-1">
                                    <small class="fw-semibold">
                                        {{ $progress }}%
                                    </small>
                                </div>

                                <div class="plan-progress">
                                    <div class="plan-progress-bar"
                                         style="width: {{ min(100, max(0, $progress)) }}%">
                                    </div>
                                </div>
                            </td>

                            <td>
                                @if($nextInstallment)
                                    <div class="fw-semibold">
                                        {{ $money($nextInstallment->remaining_amount) }}
                                    </div>

                                    <small class="text-muted">
                                        {{ $nextInstallment->due_date->format('d M Y') }}
                                    </small>
                                @else
                                    <span class="text-muted">No pending instalment</span>
                                @endif
                            </td>

                            <td>
                                @if($plan->status === 'completed')
                                    <span class="plan-badge plan-completed">
                                        Completed
                                    </span>
                                @elseif($plan->status === 'cancelled')
                                    <span class="plan-badge plan-cancelled">
                                        Cancelled
                                    </span>
                                @elseif($isOverdue)
                                    <span class="plan-badge plan-overdue">
                                        Overdue
                                    </span>
                                @else
                                    <span class="plan-badge plan-active">
                                        Active
                                    </span>
                                @endif
                            </td>

                            <td>
                                <a href="{{ route('accountant.fees.plans') }}"
                                   class="btn btn-sm btn-light"
                                   title="View payment plan">
                                    <i class="bi bi-eye"></i>
                                </a>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="9" class="text-center py-5">

                                <div class="mb-3">
                                    <i class="bi bi-calendar2-x text-muted"
                                       style="font-size: 42px;"></i>
                                </div>

                                <h6 class="fw-bold">No Payment Plans Found</h6>

                                <p class="text-muted mb-0">
                                    Payment plans will appear here after
                                    agreements have been created.
                                </p>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        @if($plans->hasPages())
            <div class="p-3 border-top">
                {{ $plans->links() }}
            </div>
        @endif

    </div>

</div>

@endsection
