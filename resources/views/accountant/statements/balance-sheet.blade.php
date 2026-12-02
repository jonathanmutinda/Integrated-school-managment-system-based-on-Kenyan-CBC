@extends('accountant.layouts.app')

@section('title', 'Balance Sheet')
@section('page-title', 'Balance Sheet')

@section('content')

<style>
    .bs-page {
        color: #334155;
    }

    .bs-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .bs-stat {
        padding: 20px;
        height: 100%;
    }

    .bs-stat-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .bs-stat-value {
        color: #0f172a;
        font-size: 23px;
        font-weight: 700;
    }

    .bs-section-title {
        color: #0f172a;
        font-size: 16px;
        font-weight: 700;
        padding-bottom: 13px;
        border-bottom: 1px solid #e5eaf1;
        margin-bottom: 15px;
    }

    .bs-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .bs-table th {
        color: #64748b;
        font-weight: 700;
        background: #f8fafc;
        padding: 12px;
        border-bottom: 1px solid #e5eaf1;
    }

    .bs-table td {
        padding: 12px;
        border-bottom: 1px solid #edf1f5;
    }

    .bs-table .total-row td {
        background: #f8fafc;
        color: #0f172a;
        font-weight: 700;
        border-top: 1px solid #dbe2ea;
    }

    .bs-amount {
        text-align: right;
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .bs-filter-label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .bs-filter .form-control {
        min-height: 42px;
        border: 1px solid #dbe2ea;
        border-radius: 8px;
    }

    .bs-empty {
        padding: 25px;
        text-align: center;
        color: #64748b;
    }

    .bs-empty i {
        font-size: 28px;
        display: block;
        margin-bottom: 8px;
    }

    .bs-status {
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 12px;
        font-weight: 700;
    }
</style>

@php
    $currency = 'KES';
    $difference = $totalAssets - $totalLiabilitiesAndEquity;
    $isBalanced = abs($difference) < 0.01;
@endphp

<div class="bs-page">

    {{-- Heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Balance Sheet</h4>
            <p class="text-muted mb-0">
                Financial position of the school as at the selected date.
            </p>
        </div>

        <button type="button"
                onclick="window.print()"
                class="btn btn-outline-primary">
            <i class="bi bi-printer me-1"></i>
            Print Report
        </button>
    </div>

    {{-- Date filter --}}
    <div class="bs-card p-4 mb-4 bs-filter">
        <form method="GET"
              action="{{ route('accountant.statements.balance-sheet') }}"
              class="row g-3 align-items-end">

            <div class="col-md-4">
                <label class="bs-filter-label">Statement Date</label>
                <input type="date"
                       name="as_at"
                       class="form-control"
                       value="{{ $asAt }}">
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>
                    Generate Statement
                </button>
            </div>

            <div class="col-md-5 text-md-end">
                <span class="text-muted small">Reporting date:</span>
                <strong>{{ \Carbon\Carbon::parse($asAt)->format('d M Y') }}</strong>
            </div>

        </form>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="bs-card bs-stat">
                <div class="bs-stat-label">Total Assets</div>
                <div class="bs-stat-value">
                    {{ $currency }} {{ number_format($totalAssets, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bs-card bs-stat">
                <div class="bs-stat-label">Total Liabilities</div>
                <div class="bs-stat-value">
                    {{ $currency }} {{ number_format($totalLiabilities, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="bs-card bs-stat">
                <div class="bs-stat-label">Total Equity</div>
                <div class="bs-stat-value">
                    {{ $currency }} {{ number_format($totalEquity, 2) }}
                </div>
            </div>
        </div>

    </div>

    {{-- Balance Sheet --}}
    <div class="bs-card p-4 mb-4">

        <div class="text-center mb-4">
            <h5 class="fw-bold mb-1">STATEMENT OF FINANCIAL POSITION</h5>
            <p class="text-muted mb-0">
                As at {{ \Carbon\Carbon::parse($asAt)->format('d F Y') }}
            </p>
        </div>

        <div class="row g-4">

            {{-- Assets --}}
            <div class="col-lg-6">

                <h6 class="bs-section-title">
                    <i class="bi bi-building me-2 text-primary"></i>
                    ASSETS
                </h6>

                <div class="table-responsive">
                    <table class="bs-table">

                        <thead>
                            <tr>
                                <th>Account</th>
                                <th class="text-end">Balance (KES)</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($assets as $account)
                                @if(abs($account->ledger_balance) >= 0.01)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $account->name }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $account->code }}
                                            </small>
                                        </td>

                                        <td class="bs-amount">
                                            {{ number_format($account->ledger_balance, 2) }}
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="2" class="bs-empty">
                                        No asset accounts found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot>
                            <tr class="total-row">
                                <td>Total Assets</td>
                                <td class="bs-amount">
                                    {{ number_format($totalAssets, 2) }}
                                </td>
                            </tr>
                        </tfoot>

                    </table>
                </div>

            </div>

            {{-- Liabilities and Equity --}}
            <div class="col-lg-6">

                <h6 class="bs-section-title">
                    <i class="bi bi-bank me-2 text-primary"></i>
                    LIABILITIES
                </h6>

                <div class="table-responsive mb-4">
                    <table class="bs-table">

                        <thead>
                            <tr>
                                <th>Account</th>
                                <th class="text-end">Balance (KES)</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($liabilities as $account)
                                @if(abs($account->ledger_balance) >= 0.01)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $account->name }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $account->code }}
                                            </small>
                                        </td>

                                        <td class="bs-amount">
                                            {{ number_format($account->ledger_balance, 2) }}
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="2" class="bs-empty">
                                        No liability accounts found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot>
                            <tr class="total-row">
                                <td>Total Liabilities</td>
                                <td class="bs-amount">
                                    {{ number_format($totalLiabilities, 2) }}
                                </td>
                            </tr>
                        </tfoot>

                    </table>
                </div>

                <h6 class="bs-section-title">
                    <i class="bi bi-pie-chart me-2 text-primary"></i>
                    EQUITY
                </h6>

                <div class="table-responsive">
                    <table class="bs-table">

                        <thead>
                            <tr>
                                <th>Account</th>
                                <th class="text-end">Balance (KES)</th>
                            </tr>
                        </thead>

                        <tbody>
                            @forelse($equity as $account)
                                @if(abs($account->ledger_balance) >= 0.01)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">
                                                {{ $account->name }}
                                            </div>
                                            <small class="text-muted">
                                                {{ $account->code }}
                                            </small>
                                        </td>

                                        <td class="bs-amount">
                                            {{ number_format($account->ledger_balance, 2) }}
                                        </td>
                                    </tr>
                                @endif
                            @empty
                                <tr>
                                    <td colspan="2" class="bs-empty">
                                        No equity accounts found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>

                        <tfoot>
                            <tr class="total-row">
                                <td>Total Equity</td>
                                <td class="bs-amount">
                                    {{ number_format($totalEquity, 2) }}
                                </td>
                            </tr>
                        </tfoot>

                    </table>
                </div>

            </div>

        </div>

        {{-- Final totals --}}
        <div class="border-top mt-4 pt-4">

            <div class="row justify-content-end">
                <div class="col-lg-6">

                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total Assets</strong>
                        <strong>
                            {{ $currency }} {{ number_format($totalAssets, 2) }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total Liabilities and Equity</strong>
                        <strong>
                            {{ $currency }}
                            {{ number_format($totalLiabilitiesAndEquity, 2) }}
                        </strong>
                    </div>

                    <div class="d-flex justify-content-between border-top pt-3">
                        <strong>Difference</strong>
                        <strong>
                            {{ $currency }} {{ number_format(abs($difference), 2) }}
                        </strong>
                    </div>

                    <div class="mt-3">
                        @if($isBalanced)
                            <span class="bs-status bg-success-subtle text-success">
                                <i class="bi bi-check-circle me-1"></i>
                                Balance Sheet Balanced
                            </span>
                        @else
                            <span class="bs-status bg-danger-subtle text-danger">
                                <i class="bi bi-exclamation-circle me-1"></i>
                                Balance Sheet Not Balanced
                            </span>
                        @endif
                    </div>

                </div>
            </div>

        </div>

    </div>

</div>

<style>
    @media print {
        body {
            background: #fff !important;
        }

        .app-sidebar,
        .app-header,
        .app-footer,
        .btn,
        form {
            display: none !important;
        }

        .bs-card {
            box-shadow: none !important;
            border: none !important;
        }

        .bs-page {
            color: #000 !important;
        }
    }
</style>

@endsection
