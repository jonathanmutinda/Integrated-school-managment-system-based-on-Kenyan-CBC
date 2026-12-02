@extends('accountant.layouts.app')

@section('title', 'Trial Balance')
@section('page-title', 'Trial Balance')

@section('content')

<style>
    .trial-page {
        color: #334155;
    }

    .trial-card {
        background: #ffffff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        padding: 20px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
        height: 100%;
    }

    .trial-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .trial-value {
        color: #0f172a;
        font-size: 23px;
        font-weight: 700;
    }

    .trial-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 12px 10px;
    }

    .trial-table td {
        padding: 11px 10px;
        vertical-align: middle;
        font-size: 13px;
    }

    .trial-table tfoot td {
        background: #f8fafc;
        font-weight: 700;
        border-top: 2px solid #dbe3ed;
    }

    .trial-filter {
        background: #ffffff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        padding: 18px;
        margin-bottom: 20px;
    }

    .trial-filter label {
        font-size: 13px;
        font-weight: 700;
        color: #475569;
        margin-bottom: 7px;
    }

    .trial-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 700;
    }

    .trial-status.balanced {
        color: #166534;
        background: #dcfce7;
    }

    .trial-status.unbalanced {
        color: #991b1b;
        background: #fee2e2;
    }

    @media print {
        .trial-no-print,
        .main-sidebar,
        .main-header,
        .app-header,
        .app-sidebar,
        .btn {
            display: none !important;
        }

        .trial-card,
        .trial-filter {
            box-shadow: none;
            border: 1px solid #ddd;
        }

        body {
            background: #ffffff !important;
        }

        .trial-page {
            padding: 0 !important;
        }
    }
</style>

<div class="trial-page">

    {{-- Report heading --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Trial Balance</h4>
            <p class="text-muted mb-0">
                Account balances and movements for the selected period.
            </p>
        </div>

        <button type="button"
                onclick="window.print()"
                class="btn btn-primary trial-no-print">
            <i class="bi bi-printer me-1"></i>
            Print Report
        </button>
    </div>

    {{-- Date filters --}}
    <div class="trial-filter trial-no-print">
        <form method="GET"
              action="{{ route('accountant.statements.trial-balance') }}">

            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label for="date_from">From Date</label>
                    <input type="date"
                           name="date_from"
                           id="date_from"
                           class="form-control"
                           value="{{ $dateFrom }}">
                </div>

                <div class="col-md-4">
                    <label for="date_to">To Date</label>
                    <input type="date"
                           name="date_to"
                           id="date_to"
                           class="form-control"
                           value="{{ $dateTo }}">
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-filter me-1"></i>
                        Generate Report
                    </button>

                    <a href="{{ route('accountant.statements.trial-balance') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="trial-card">
                <div class="trial-label">Opening Debit</div>
                <div class="trial-value">
                    KES {{ number_format($totalOpeningDebit, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="trial-card">
                <div class="trial-label">Period Debits</div>
                <div class="trial-value">
                    KES {{ number_format($totalPeriodDebit, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="trial-card">
                <div class="trial-label">Closing Debit</div>
                <div class="trial-value">
                    KES {{ number_format($totalClosingDebit, 2) }}
                </div>
            </div>
        </div>

    </div>

    {{-- Trial balance table --}}
    <div class="trial-card mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
            <div>
                <h5 class="fw-bold mb-1">Account Balances</h5>
                <p class="text-muted small mb-0">
                    Period: {{ \Carbon\Carbon::parse($dateFrom)->format('d M Y') }}
                    –
                    {{ \Carbon\Carbon::parse($dateTo)->format('d M Y') }}
                </p>
            </div>

            @if($isBalanced)
                <span class="trial-status balanced">
                    <i class="bi bi-check-circle me-1"></i>
                    Balanced
                </span>
            @else
                <span class="trial-status unbalanced">
                    <i class="bi bi-exclamation-circle me-1"></i>
                    Difference: KES {{ number_format($difference, 2) }}
                </span>
            @endif
        </div>

        <div class="table-responsive">
            <table class="table table-bordered table-hover trial-table mb-0">

                <thead>
                    <tr>
                        <th rowspan="2">Account Code</th>
                        <th rowspan="2">Account Name</th>
                        <th colspan="2" class="text-center">Opening Balance</th>
                        <th colspan="2" class="text-center">Period Movement</th>
                        <th colspan="2" class="text-center">Closing Balance</th>
                    </tr>
                    <tr>
                        <th class="text-end">Debit</th>
                        <th class="text-end">Credit</th>
                        <th class="text-end">Debit</th>
                        <th class="text-end">Credit</th>
                        <th class="text-end">Debit</th>
                        <th class="text-end">Credit</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($trialBalance as $row)
                        <tr>
                            <td class="fw-semibold">
                                {{ $row['code'] }}
                            </td>

                            <td>
                                {{ $row['name'] }}
                            </td>

                            <td class="text-end">
                                {{ $row['opening_debit'] > 0
                                    ? number_format($row['opening_debit'], 2)
                                    : '-' }}
                            </td>

                            <td class="text-end">
                                {{ $row['opening_credit'] > 0
                                    ? number_format($row['opening_credit'], 2)
                                    : '-' }}
                            </td>

                            <td class="text-end">
                                {{ $row['period_debit'] > 0
                                    ? number_format($row['period_debit'], 2)
                                    : '-' }}
                            </td>

                            <td class="text-end">
                                {{ $row['period_credit'] > 0
                                    ? number_format($row['period_credit'], 2)
                                    : '-' }}
                            </td>

                            <td class="text-end">
                                {{ $row['closing_debit'] > 0
                                    ? number_format($row['closing_debit'], 2)
                                    : '-' }}
                            </td>

                            <td class="text-end">
                                {{ $row['closing_credit'] > 0
                                    ? number_format($row['closing_credit'], 2)
                                    : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center text-muted py-4">
                                No account records found.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="2">TOTALS</td>

                        <td class="text-end">
                            {{ number_format($totalOpeningDebit, 2) }}
                        </td>

                        <td class="text-end">
                            {{ number_format($totalOpeningCredit, 2) }}
                        </td>

                        <td class="text-end">
                            {{ number_format($totalPeriodDebit, 2) }}
                        </td>

                        <td class="text-end">
                            {{ number_format($totalPeriodCredit, 2) }}
                        </td>

                        <td class="text-end">
                            {{ number_format($totalClosingDebit, 2) }}
                        </td>

                        <td class="text-end">
                            {{ number_format($totalClosingCredit, 2) }}
                        </td>
                    </tr>
                </tfoot>

            </table>
        </div>

    </div>

    {{-- Balance check --}}
    <div class="trial-card">
        <h6 class="fw-bold mb-3">Trial Balance Verification</h6>

        <div class="row g-3">

            <div class="col-md-4">
                <div class="trial-label">Total Closing Debits</div>
                <div class="fw-bold fs-5">
                    KES {{ number_format($totalClosingDebit, 2) }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="trial-label">Total Closing Credits</div>
                <div class="fw-bold fs-5">
                    KES {{ number_format($totalClosingCredit, 2) }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="trial-label">Difference</div>
                <div class="fw-bold fs-5 {{ $isBalanced ? 'text-success' : 'text-danger' }}">
                    KES {{ number_format($difference, 2) }}
                </div>
            </div>

        </div>

        <hr>

        <p class="mb-0 text-muted small">
            A balanced trial balance has equal total debit and credit balances.
            This report includes posted journal entries only.
        </p>
    </div>

</div>

@endsection
