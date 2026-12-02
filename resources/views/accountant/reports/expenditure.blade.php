@extends('accountant.layouts.app')

@section('title', 'Expenditure Reports')
@section('page-title', 'Expenditure Reports')

@section('content')

<style>
    .expenditure-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .expenditure-heading {
        font-weight: 700;
        color: #1f2937;
        margin-bottom: 5px;
    }

    .expenditure-muted {
        color: #64748b;
        font-size: 13px;
    }

    .expenditure-stat {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .expenditure-stat .label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .expenditure-stat .amount {
        color: #b42318;
        font-size: 25px;
        font-weight: 800;
        margin-top: 8px;
    }

    .expenditure-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        padding: 13px;
    }

    .expenditure-table td {
        padding: 13px;
        vertical-align: middle;
    }

    .expenditure-total td {
        background: #f8fafc;
        font-weight: 800;
    }

    .empty-row {
        text-align: center;
        color: #64748b;
        padding: 30px !important;
    }

    @media print {
        .no-print {
            display: none !important;
        }

        .expenditure-card,
        .expenditure-stat {
            box-shadow: none !important;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="expenditure-heading mb-1">Expenditure Reports</h4>
        <div class="expenditure-muted">
            School expenditure by account and reporting period
        </div>
    </div>

    <button type="button"
            onclick="window.print()"
            class="btn btn-primary no-print">
        <i class="bi bi-printer me-1"></i> Print Report
    </button>
</div>

<div class="expenditure-card no-print">
    <form method="GET"
          action="{{ route('accountant.reports.expenditure') }}">

        <div class="row align-items-end g-3">

            <div class="col-md-4">
                <label class="form-label fw-semibold">Date From</label>
                <input type="date"
                       name="date_from"
                       class="form-control"
                       value="{{ $dateFrom }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">Date To</label>
                <input type="date"
                       name="date_to"
                       class="form-control"
                       value="{{ $dateTo }}">
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i> Apply Filter
                </button>

                <a href="{{ route('accountant.reports.expenditure') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </div>
    </form>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="expenditure-stat">
            <div class="label">Total Expenditure</div>
            <div class="amount">
                KES {{ number_format($totalExpenditure, 2) }}
            </div>
            <div class="expenditure-muted mt-2">
                Posted expenditure for the selected period
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="expenditure-stat">
            <div class="label">Expense Accounts</div>
            <div class="amount text-dark">
                {{ $expenseAccountCount }}
            </div>
            <div class="expenditure-muted mt-2">
                Active expense accounts configured
            </div>
        </div>
    </div>

</div>

<div class="expenditure-card">

    <div class="mb-3">
        <h5 class="expenditure-heading">Expenditure Breakdown</h5>

        <div class="expenditure-muted">
            Reporting period:
            {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}
            to
            {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover expenditure-table mb-0">

            <thead>
                <tr>
                    <th style="width: 20%">Account Code</th>
                    <th>Expense Account</th>
                    <th class="text-end">Amount (KES)</th>
                </tr>
            </thead>

            <tbody>

                @if($hasExpenseActivity)

                    @foreach($expenses as $account)

                        @if(abs($account->statement_amount) >= 0.01)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $account->code }}
                                </td>

                                <td>
                                    {{ $account->name }}
                                </td>

                                <td class="text-end fw-semibold">
                                    {{ number_format($account->statement_amount, 2) }}
                                </td>
                            </tr>
                        @endif

                    @endforeach

                @else

                    <tr>
                        <td colspan="3" class="empty-row">
                            <i class="bi bi-info-circle me-1"></i>

                            @if($expenseAccountCount === 0)
                                No expense accounts have been configured.
                            @else
                                No posted expenditure transactions found
                                for this period.
                            @endif
                        </td>
                    </tr>

                @endif

                <tr class="expenditure-total">
                    <td colspan="2">Total Expenditure</td>

                    <td class="text-end text-danger">
                        KES {{ number_format($totalExpenditure, 2) }}
                    </td>
                </tr>

            </tbody>

        </table>
    </div>

</div>

@endsection
