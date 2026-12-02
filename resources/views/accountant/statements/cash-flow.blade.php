@extends('accountant.layouts.app')

@section('title', 'Cash Flow Statement')
@section('page-title', 'Cash Flow Statement')

@section('content')

@php
    $currency = 'KES';
    $isPositive = $netCashChange >= 0;
@endphp

<style>
    .cashflow-page {
        color: #334155;
    }

    .cashflow-page .report-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .cashflow-page .summary-card {
        height: 100%;
        padding: 20px;
    }

    .cashflow-page .summary-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .cashflow-page .summary-value {
        color: #0f172a;
        font-size: 23px;
        font-weight: 700;
    }

    .cashflow-page .section-title {
        color: #1e293b;
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .cashflow-page .section-description {
        color: #64748b;
        font-size: 13px;
        margin-top: 5px;
    }

    .cashflow-page .table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .04em;
        border-bottom: 1px solid #e2e8f0;
        padding: 13px 15px;
    }

    .cashflow-page .table td {
        padding: 13px 15px;
        vertical-align: middle;
        border-color: #edf1f5;
        font-size: 14px;
    }

    .cashflow-page .total-row td {
        background: #f8fafc;
        color: #0f172a;
        font-weight: 700;
        border-top: 2px solid #e2e8f0;
    }

    .cashflow-page .net-card {
        border-radius: 12px;
        padding: 22px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .cashflow-page .positive {
        color: #15803d;
    }

    .cashflow-page .negative {
        color: #dc2626;
    }

    .cashflow-page .btn-primary {
        background: #2563eb;
        border-color: #2563eb;
    }

    .cashflow-page .empty-row {
        color: #94a3b8;
        text-align: center;
        padding: 25px !important;
    }

    @media print {
        .sidebar,
        .main-sidebar,
        .main-header,
        .main-footer,
        .content-header,
        .filter-card,
        .no-print,
        .btn {
            display: none !important;
        }

        .content-wrapper {
            margin-left: 0 !important;
            background: #fff !important;
        }

        .cashflow-page .report-card {
            box-shadow: none;
            border: 1px solid #ddd;
        }

        body {
            background: #fff !important;
        }
    }
</style>

<div class="cashflow-page">

    {{-- Header --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Cash Flow Statement</h4>
            <p class="text-muted mb-0">
                Cash received and paid by the school during the reporting period.
            </p>
        </div>

        <button type="button"
                onclick="window.print()"
                class="btn btn-outline-secondary no-print">
            <i class="bi bi-printer me-1"></i>
            Print Report
        </button>
    </div>

    {{-- Date filter --}}
    <div class="report-card filter-card p-3 mb-4">
        <form method="GET"
              action="{{ route('accountant.statements.cash-flow') }}"
              class="row g-3 align-items-end">

            <div class="col-md-4">
                <label for="date_from" class="form-label fw-semibold">
                    Start Date
                </label>
                <input type="date"
                       id="date_from"
                       name="date_from"
                       class="form-control"
                       value="{{ $dateFrom }}">
            </div>

            <div class="col-md-4">
                <label for="date_to" class="form-label fw-semibold">
                    End Date
                </label>
                <input type="date"
                       id="date_to"
                       name="date_to"
                       class="form-control"
                       value="{{ $dateTo }}">
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>
                    Apply Filter
                </button>

                <a href="{{ route('accountant.statements.cash-flow') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Reporting period --}}
    <div class="small text-muted mb-3">
        <strong>Reporting period:</strong>
        {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}
        —
        {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="report-card summary-card">
                <div class="summary-label">
                    <i class="bi bi-wallet2 text-primary me-1"></i>
                    Opening Cash Balance
                </div>
                <div class="summary-value">
                    {{ $currency }} {{ number_format($openingCash, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-card summary-card">
                <div class="summary-label">
                    <i class="bi bi-arrow-left-right text-success me-1"></i>
                    Net Change in Cash
                </div>
                <div class="summary-value {{ $isPositive ? 'positive' : 'negative' }}">
                    {{ $currency }} {{ number_format($netCashChange, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-card summary-card">
                <div class="summary-label">
                    <i class="bi bi-bank text-primary me-1"></i>
                    Closing Cash Balance
                </div>
                <div class="summary-value">
                    {{ $currency }} {{ number_format($closingCash, 2) }}
                </div>
            </div>
        </div>

    </div>

    {{-- Cash accounts --}}
    <div class="report-card mb-4">
        <div class="p-3 border-bottom">
            <h6 class="section-title">Cash and Cash Equivalents</h6>
            <div class="section-description">
                Accounts included in the cash position calculation.
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Account Code</th>
                        <th>Account Name</th>
                        <th>Account Type</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($cashAccounts as $account)
                        <tr>
                            <td>{{ $account->code }}</td>
                            <td>{{ $account->name }}</td>
                            <td>
                                <span class="badge bg-light text-dark border">
                                    {{ ucfirst(str_replace('_', ' ', $account->sub_type)) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-row">
                                No cash and cash-equivalent accounts configured.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Operating activities --}}
    <div class="report-card mb-4">
        <div class="p-3 border-bottom">
            <h6 class="section-title">
                <i class="bi bi-building text-primary me-2"></i>
                Operating Activities
            </h6>
            <div class="section-description">
                Cash movements associated with normal school operations.
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="text-end">Cash Inflow (KES)</th>
                        <th class="text-end">Cash Outflow (KES)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($operatingActivities as $activity)
                        <tr>
                            <td>{{ $activity['name'] }}</td>
                            <td class="text-end text-success">
                                {{ number_format($activity['inflow'], 2) }}
                            </td>
                            <td class="text-end text-danger">
                                {{ number_format($activity['outflow'], 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-row">
                                No operating cash movements in this period.
                            </td>
                        </tr>
                    @endforelse

                    <tr class="total-row">
                        <td>Net Cash from Operating Activities</td>
                        <td class="text-end text-success">
                            {{ number_format($operatingInflow, 2) }}
                        </td>
                        <td class="text-end text-danger">
                            {{ number_format($operatingOutflow, 2) }}
                        </td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="2">Net Operating Cash Flow</td>
                        <td class="text-end {{ $netOperatingCash >= 0 ? 'positive' : 'negative' }}">
                            {{ number_format($netOperatingCash, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Investing activities --}}
    <div class="report-card mb-4">
        <div class="p-3 border-bottom">
            <h6 class="section-title">
                <i class="bi bi-buildings text-primary me-2"></i>
                Investing Activities
            </h6>
            <div class="section-description">
                Cash movements relating to long-term school assets and investments.
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="text-end">Cash Inflow (KES)</th>
                        <th class="text-end">Cash Outflow (KES)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($investingActivities as $activity)
                        <tr>
                            <td>{{ $activity['name'] }}</td>
                            <td class="text-end text-success">
                                {{ number_format($activity['inflow'], 2) }}
                            </td>
                            <td class="text-end text-danger">
                                {{ number_format($activity['outflow'], 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-row">
                                No investing cash movements in this period.
                            </td>
                        </tr>
                    @endforelse

                    <tr class="total-row">
                        <td>Net Cash from Investing Activities</td>
                        <td class="text-end text-success">
                            {{ number_format($investingInflow, 2) }}
                        </td>
                        <td class="text-end text-danger">
                            {{ number_format($investingOutflow, 2) }}
                        </td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="2">Net Investing Cash Flow</td>
                        <td class="text-end {{ $netInvestingCash >= 0 ? 'positive' : 'negative' }}">
                            {{ number_format($netInvestingCash, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Financing activities --}}
    <div class="report-card mb-4">
        <div class="p-3 border-bottom">
            <h6 class="section-title">
                <i class="bi bi-cash-stack text-primary me-2"></i>
                Financing Activities
            </h6>
            <div class="section-description">
                Cash movements from loans, capital and school financing.
            </div>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th>Description</th>
                        <th class="text-end">Cash Inflow (KES)</th>
                        <th class="text-end">Cash Outflow (KES)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($financingActivities as $activity)
                        <tr>
                            <td>{{ $activity['name'] }}</td>
                            <td class="text-end text-success">
                                {{ number_format($activity['inflow'], 2) }}
                            </td>
                            <td class="text-end text-danger">
                                {{ number_format($activity['outflow'], 2) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="empty-row">
                                No financing cash movements in this period.
                            </td>
                        </tr>
                    @endforelse

                    <tr class="total-row">
                        <td>Net Cash from Financing Activities</td>
                        <td class="text-end text-success">
                            {{ number_format($financingInflow, 2) }}
                        </td>
                        <td class="text-end text-danger">
                            {{ number_format($financingOutflow, 2) }}
                        </td>
                    </tr>
                    <tr class="total-row">
                        <td colspan="2">Net Financing Cash Flow</td>
                        <td class="text-end {{ $netFinancingCash >= 0 ? 'positive' : 'negative' }}">
                            {{ number_format($netFinancingCash, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Cash reconciliation --}}
    <div class="net-card mb-4">
        <h6 class="fw-bold mb-3">Cash Flow Summary</h6>

        <div class="d-flex justify-content-between mb-2">
            <span>Net Operating Cash Flow</span>
            <strong>{{ $currency }} {{ number_format($netOperatingCash, 2) }}</strong>
        </div>

        <div class="d-flex justify-content-between mb-2">
            <span>Net Investing Cash Flow</span>
            <strong>{{ $currency }} {{ number_format($netInvestingCash, 2) }}</strong>
        </div>

        <div class="d-flex justify-content-between mb-3">
            <span>Net Financing Cash Flow</span>
            <strong>{{ $currency }} {{ number_format($netFinancingCash, 2) }}</strong>
        </div>

        <hr>

        <div class="d-flex justify-content-between mb-2">
            <span class="fw-semibold">Net Change in Cash</span>
            <strong class="{{ $isPositive ? 'positive' : 'negative' }}">
                {{ $currency }} {{ number_format($netCashChange, 2) }}
            </strong>
        </div>

        <div class="d-flex justify-content-between mb-2">
            <span>Opening Cash Balance</span>
            <strong>{{ $currency }} {{ number_format($openingCash, 2) }}</strong>
        </div>

        <div class="d-flex justify-content-between pt-3 border-top">
            <span class="fw-bold fs-5">Closing Cash Balance</span>
            <strong class="fs-5">
                {{ $currency }} {{ number_format($closingCash, 2) }}
            </strong>
        </div>
    </div>

</div>

@endsection
