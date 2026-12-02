
@extends('accountant.layouts.app')

@section('title', 'Financial Summary')
@section('page-title', 'Financial Summary')

@section('content')

@php
    $isSurplus = $netSurplus >= 0;
@endphp

<style>
    .summary-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 22px;
        height: 100%;
        margin-bottom: 4px;
    }

    .summary-heading {
        color: #1f2937;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .summary-muted {
        color: #64748b;
        font-size: 13px;
    }

    .summary-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .summary-value {
        font-size: 24px;
        font-weight: 800;
        margin-top: 10px;
        overflow-wrap: anywhere;
    }

    .summary-section {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
        padding: 13px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .summary-row:last-child {
        border-bottom: none;
    }

    .summary-row strong {
        text-align: right;
    }

    .summary-total {
        background: #f8fafc;
        border-radius: 8px;
        padding: 15px;
        margin-top: 10px;
        font-weight: 800;
    }

    .summary-result {
        border-left: 5px solid;
        border-radius: 10px;
        padding: 22px;
        background: #f8fafc;
    }

    .summary-result.surplus {
        border-left-color: #16a34a;
    }

    .summary-result.deficit {
        border-left-color: #dc2626;
    }

    @media print {
        .no-print {
            display: none !important;
        }

        .summary-card,
        .summary-section {
            break-inside: avoid;
            box-shadow: none !important;
        }
    }
</style>

{{-- Page heading --}}
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="summary-heading mb-1">Financial Summary</h4>

        <div class="summary-muted">
            Consolidated overview of school financial performance
        </div>
    </div>

    <button type="button"
            onclick="window.print()"
            class="btn btn-primary no-print">
        <i class="bi bi-printer me-1"></i>
        Print Summary
    </button>
</div>

{{-- Date filters --}}
<div class="summary-section no-print">

    <form method="GET"
          action="{{ route('accountant.reports.summary') }}">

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
                    <i class="bi bi-filter me-1"></i>
                    Apply Filter
                </button>

                <a href="{{ route('accountant.reports.summary') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>

            </div>

        </div>
    </form>

</div>

{{-- Reporting period --}}
<div class="summary-muted mb-3">
    Reporting period:
    <strong>{{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}</strong>
    to
    <strong>{{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}</strong>
</div>

{{-- Performance cards --}}
<div class="row g-3 mb-4">

    <div class="col-md-4">
        <div class="summary-card">
            <div class="summary-label">Total Income</div>

            <div class="summary-value text-success">
                KES {{ number_format($totalIncome, 2) }}
            </div>

            <div class="summary-muted mt-2">
                Posted income during the selected period
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="summary-card">
            <div class="summary-label">Total Expenditure</div>

            <div class="summary-value text-danger">
                KES {{ number_format($totalExpenses, 2) }}
            </div>

            <div class="summary-muted mt-2">
                Posted expenses during the selected period
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="summary-card">
            <div class="summary-label">
                Net {{ $isSurplus ? 'Surplus' : 'Deficit' }}
            </div>

            <div class="summary-value {{ $isSurplus ? 'text-success' : 'text-danger' }}">
                KES {{ number_format(abs($netSurplus), 2) }}
            </div>

            <div class="summary-muted mt-2">
                Income less expenditure
            </div>
        </div>
    </div>

</div>

{{-- Financial performance --}}
<div class="summary-section">

    <h5 class="summary-heading">Financial Performance</h5>

    <div class="summary-muted mb-3">
        Income and expenditure for the selected reporting period
    </div>

    <div class="summary-row">
        <span>Total Income</span>

        <strong class="text-success">
            KES {{ number_format($totalIncome, 2) }}
        </strong>
    </div>

    <div class="summary-row">
        <span>Total Expenditure</span>

        <strong class="text-danger">
            KES {{ number_format($totalExpenses, 2) }}
        </strong>
    </div>

    <div class="summary-total d-flex justify-content-between gap-3">
        <span>Net {{ $isSurplus ? 'Surplus' : 'Deficit' }}</span>

        <strong class="{{ $isSurplus ? 'text-success' : 'text-danger' }}">
            KES {{ number_format(abs($netSurplus), 2) }}
        </strong>
    </div>

</div>

{{-- Financial position --}}
<div class="summary-section">

    <h5 class="summary-heading">Financial Position</h5>

    <div class="summary-muted mb-3">
        Cumulative balances as at
        {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}
    </div>

    <div class="summary-row">
        <span>Total Assets</span>

        <strong class="text-primary">
            KES {{ number_format($totalAssets, 2) }}
        </strong>
    </div>

    <div class="summary-row">
        <span>Total Liabilities</span>

        <strong class="text-danger">
            KES {{ number_format($totalLiabilities, 2) }}
        </strong>
    </div>

    <div class="summary-row">
        <span>Total Equity</span>

        <strong>
            KES {{ number_format($totalEquity, 2) }}
        </strong>
    </div>

    <div class="summary-total d-flex justify-content-between gap-3">
        <span>Liabilities + Equity</span>

        <strong>
            KES {{ number_format($totalLiabilitiesAndEquity, 2) }}
        </strong>
    </div>

    <div class="summary-row mt-3">
        <span class="fw-bold">Assets less Liabilities and Equity</span>

        <strong class="{{ abs($totalAssets - $totalLiabilitiesAndEquity) < 0.01 ? 'text-success' : 'text-danger' }}">
            KES {{ number_format($totalAssets - $totalLiabilitiesAndEquity, 2) }}
        </strong>
    </div>

    @if(abs($totalAssets - $totalLiabilitiesAndEquity) < 0.01)
        <div class="summary-muted mt-2 text-success">
            <i class="bi bi-check-circle me-1"></i>
            The financial position balances.
        </div>
    @else
        <div class="summary-muted mt-2 text-danger">
            <i class="bi bi-exclamation-circle me-1"></i>
            The financial position does not balance. Review the ledger and account classifications.
        </div>
    @endif

</div>

@endsection
