@extends('accountant.layouts.app')

@section('title', 'Income Statement')
@section('page-title', 'Income Statement')

@section('content')

@php
    $currency = 'KES';
    $isSurplus = $netSurplus >= 0;
@endphp

<style>
    .income-page {
        color: #334155;
    }

    .income-page .report-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .income-page .summary-card {
        padding: 20px;
        height: 100%;
    }

    .income-page .summary-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 9px;
    }

    .income-page .summary-value {
        color: #0f172a;
        font-size: 24px;
        font-weight: 700;
    }

    .income-page .section-title {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0;
    }

    .income-page .table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: .04em;
        border-bottom: 1px solid #e2e8f0;
        padding: 13px 15px;
    }

    .income-page .table td {
        padding: 13px 15px;
        vertical-align: middle;
        border-color: #edf1f5;
        font-size: 14px;
    }

    .income-page .account-code {
        color: #64748b;
        font-size: 12px;
    }

    .income-page .total-row td {
        background: #f8fafc;
        font-weight: 700;
        color: #0f172a;
        border-top: 2px solid #e2e8f0;
    }

    .income-page .net-result {
        border-radius: 12px;
        padding: 22px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
    }

    .income-page .net-result.surplus {
        border-left: 4px solid #16a34a;
    }

    .income-page .net-result.deficit {
        border-left: 4px solid #dc2626;
    }

    .income-page .btn-primary {
        background: #2563eb;
        border-color: #2563eb;
    }

    .income-page .empty-row {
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

        .income-page .report-card {
            box-shadow: none;
            border: 1px solid #ddd;
        }

        body {
            background: #fff !important;
        }
    }
</style>

<div class="income-page">

    {{-- Report heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Income Statement</h4>
            <p class="text-muted mb-0">
                Summary of school income and expenditure for a selected period.
            </p>
        </div>

        <button type="button" onclick="window.print()"
                class="btn btn-outline-secondary no-print">
            <i class="bi bi-printer me-1"></i>
            Print Report
        </button>
    </div>

    {{-- Date filters --}}
    <div class="report-card p-3 mb-4 filter-card">
        <form method="GET"
              action="{{ route('accountant.statements.income-statement') }}"
              class="row g-3 align-items-end">

            <div class="col-md-4">
                <label for="date_from" class="form-label fw-semibold">
                    Start Date
                </label>
                <input type="date"
                       name="date_from"
                       id="date_from"
                       class="form-control"
                       value="{{ $dateFrom }}">
            </div>

            <div class="col-md-4">
                <label for="date_to" class="form-label fw-semibold">
                    End Date
                </label>
                <input type="date"
                       name="date_to"
                       id="date_to"
                       class="form-control"
                       value="{{ $dateTo }}">
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>
                    Apply Filter
                </button>

                <a href="{{ route('accountant.statements.income-statement') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>
        </form>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="report-card summary-card">
                <div class="summary-label">
                    <i class="bi bi-graph-up-arrow text-success me-1"></i>
                    Total Income
                </div>
                <div class="summary-value text-success">
                    {{ $currency }} {{ number_format($totalIncome, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-card summary-card">
                <div class="summary-label">
                    <i class="bi bi-graph-down-arrow text-danger me-1"></i>
                    Total Expenses
                </div>
                <div class="summary-value text-danger">
                    {{ $currency }} {{ number_format($totalExpenses, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="report-card summary-card">
                <div class="summary-label">
                    <i class="bi bi-calculator text-primary me-1"></i>
                    Net {{ $isSurplus ? 'Surplus' : 'Deficit' }}
                </div>
                <div class="summary-value {{ $isSurplus ? 'text-success' : 'text-danger' }}">
                    {{ $currency }} {{ number_format(abs($netSurplus), 2) }}
                </div>
            </div>
        </div>

    </div>

    {{-- Reporting period --}}
    <div class="mb-3 text-muted small">
        <strong>Reporting period:</strong>
        {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}
        —
        {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}
    </div>

    {{-- Income --}}
    <div class="report-card mb-4">
        <div class="p-3 border-bottom">
            <h6 class="section-title">
                <i class="bi bi-arrow-down-circle text-success me-2"></i>
                Income
            </h6>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="width: 20%">Account Code</th>
                        <th>Income Account</th>
                        <th class="text-end" style="width: 25%">Amount (KES)</th>
                    </tr>
                </thead>
                
<tbody>
    @if($hasIncomeActivity)

        @foreach($income as $account)
            @if(abs($account->statement_amount) >= 0.01)
                <tr>
                    <td class="account-code">{{ $account->code }}</td>
                    <td>{{ $account->name }}</td>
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
                @if($incomeAccountCount === 0)
                    No income accounts have been configured.
                @else
                    No posted income transactions found for this period.
                @endif
            </td>
        </tr>

    @endif

    <tr class="total-row">
        <td colspan="2">Total Income</td>
        <td class="text-end text-success">
            {{ number_format($totalIncome, 2) }}
        </td>
    </tr>
</tbody>

            </table>
        </div>
    </div>

    {{-- Expenses --}}
    <div class="report-card mb-4">
        <div class="p-3 border-bottom">
            <h6 class="section-title">
                <i class="bi bi-arrow-up-circle text-danger me-2"></i>
                Expenses
            </h6>
        </div>

        <div class="table-responsive">
            <table class="table mb-0">
                <thead>
                    <tr>
                        <th style="width: 20%">Account Code</th>
                        <th>Expense Account</th>
                        <th class="text-end" style="width: 25%">Amount (KES)</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($expenses as $account)
                        @if(abs($account->statement_amount) >= 0.01)
                            <tr>
                                <td class="account-code">{{ $account->code }}</td>
                                <td>{{ $account->name }}</td>
                                <td class="text-end fw-semibold">
                                    {{ number_format($account->statement_amount, 2) }}
                                </td>
                            </tr>
                        @endif
                    @empty
                        <tr>
                            <td colspan="3" class="empty-row">
                                No expense accounts found.
                            </td>
                        </tr>
                    @endforelse

                    <tr class="total-row">
                        <td colspan="2">Total Expenses</td>
                        <td class="text-end text-danger">
                            {{ number_format($totalExpenses, 2) }}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    {{-- Net result --}}
    <div class="net-result {{ $isSurplus ? 'surplus' : 'deficit' }} mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
            <div>
                <div class="fw-bold fs-5">
                    {{ $isSurplus ? 'Net Operating Surplus' : 'Net Operating Deficit' }}
                </div>
                <div class="text-muted small">
                    Total income less total expenses
                </div>
            </div>

            <div class="fw-bold fs-3 {{ $isSurplus ? 'text-success' : 'text-danger' }}">
                {{ $currency }} {{ number_format(abs($netSurplus), 2) }}
            </div>
        </div>
    </div>

</div>

@endsection
