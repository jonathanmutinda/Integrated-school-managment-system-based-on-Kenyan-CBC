
@extends('accountant.layouts.app')

@section('title', 'General Ledger')
@section('page-title', 'General Ledger')

@section('content')

<style>
    .ledger-page {
        color: #334155;
    }

    .ledger-card {
        background: #ffffff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .ledger-stat {
        padding: 20px;
        height: 100%;
    }

    .ledger-stat-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
        margin-bottom: 8px;
    }

    .ledger-stat-value {
        color: #0f172a;
        font-size: 24px;
        font-weight: 700;
    }

    .ledger-filter-label {
        display: block;
        color: #334155;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .ledger-filter .form-control,
    .ledger-filter .form-select {
        min-height: 42px;
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        color: #334155;
    }

    .ledger-account-heading {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        padding: 13px 16px;
        margin-bottom: 12px;
    }

    .ledger-account-heading h6 {
        color: #0f172a;
        font-weight: 700;
        margin: 0;
    }

    .ledger-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 13px;
    }

    .ledger-table thead th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        padding: 12px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .ledger-table tbody td {
        padding: 12px;
        border-bottom: 1px solid #edf1f5;
        vertical-align: middle;
    }

    .ledger-table tfoot td {
        background: #f8fafc;
        color: #0f172a;
        font-weight: 700;
        padding: 12px;
        border-top: 1px solid #e2e8f0;
    }

    .ledger-muted {
        color: #64748b;
    }

    .ledger-empty {
        padding: 45px 20px;
        text-align: center;
        color: #64748b;
    }

    .ledger-empty i {
        display: block;
        font-size: 35px;
        margin-bottom: 12px;
        color: #94a3b8;
    }

    .ledger-amount {
        font-weight: 600;
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .ledger-running {
        color: #0f172a;
        font-weight: 700;
        white-space: nowrap;
    }
</style>

@php
    $groupedLines = $ledgerLines->groupBy('account_id');
    $currency = 'KES';
@endphp

<div class="ledger-page">

    {{-- Page heading --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">General Ledger</h4>
            <p class="text-muted mb-0">
                Account-by-account history of posted financial transactions.
            </p>
        </div>

        <a href="{{ route('accountant.accounting.chart') }}"
           class="btn btn-outline-primary">
            <i class="bi bi-list-ul me-1"></i>
            Chart of Accounts
        </a>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="ledger-card ledger-stat">
                <div class="ledger-stat-label">Total Debit</div>
                <div class="ledger-stat-value">
                    {{ $currency }} {{ number_format($totalDebit, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ledger-card ledger-stat">
                <div class="ledger-stat-label">Total Credit</div>
                <div class="ledger-stat-value">
                    {{ $currency }} {{ number_format($totalCredit, 2) }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ledger-card ledger-stat">
                <div class="ledger-stat-label">Posted Transactions</div>
                <div class="ledger-stat-value">
                    {{ $ledgerLines->count() }}
                </div>
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="ledger-card p-4 mb-4">

        <h6 class="fw-bold mb-3">
            <i class="bi bi-funnel me-2 text-primary"></i>
            Filter Ledger
        </h6>

        <form method="GET"
              action="{{ route('accountant.accounting.ledger') }}"
              class="ledger-filter">

            <div class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label class="ledger-filter-label">Account</label>

                    <select name="account_id" class="form-select">
                        <option value="">All Accounts</option>

                        @foreach($accounts as $account)
                            <option value="{{ $account->id }}"
                                @selected((string) $selectedAccount === (string) $account->id)>
                                {{ $account->code }} - {{ $account->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="ledger-filter-label">Date From</label>
                    <input type="date"
                           name="date_from"
                           class="form-control"
                           value="{{ $dateFrom }}">
                </div>

                <div class="col-md-3">
                    <label class="ledger-filter-label">Date To</label>
                    <input type="date"
                           name="date_to"
                           class="form-control"
                           value="{{ $dateTo }}">
                </div>

                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i>
                        Filter
                    </button>

                    <a href="{{ route('accountant.accounting.ledger') }}"
                       class="btn btn-outline-secondary"
                       title="Reset filters">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Ledger transactions --}}
    <div class="ledger-card p-4">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="fw-bold mb-0">Account Transactions</h6>
            <span class="badge bg-success-subtle text-success">
                Posted Entries Only
            </span>
        </div>

        @forelse($groupedLines as $accountId => $lines)

           @php
    $firstLine = $lines->first();

    $accountDebit = $lines->sum('debit');
    $accountCredit = $lines->sum('credit');

    $opening = $openingBalances[$accountId] ?? [
        'balance' => 0,
        'debit' => 0,
        'credit' => 0,
    ];

    $openingBalance = $opening['balance'];
@endphp

            <div class="ledger-account-heading mt-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div>
                        <h6>
                            {{ $firstLine['account_code'] }}
                            - {{ $firstLine['account_name'] }}
                        </h6>
                        <small class="ledger-muted">
                            {{ $lines->count() }} transaction(s)
                        </small>
                    </div>

                    <div class="text-end">
                        <small class="ledger-muted d-block">Account Movement</small>
                        <strong>
                            {{ $currency }}
                            {{ number_format($accountDebit, 2) }}
                        </strong>
                    </div>
                </div>
            </div>

            <div class="table-responsive mb-4">
                <table class="ledger-table">

                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Journal No.</th>
                            <th>Reference</th>
                            <th>Description</th>
                            <th class="text-end">Debit</th>
                            <th class="text-end">Credit</th>
                            <th class="text-end">Running Balance</th>
                        </tr>
                    </thead>

                    <tbody>
                        @if($openingBalance != 0)
    <tr class="table-light">
        <td colspan="4" class="fw-bold">
            Opening Balance
        </td>
        <td class="text-end">—</td>
        <td class="text-end">—</td>
        <td class="text-end fw-bold">
            {{ number_format($openingBalance, 2) }}
        </td>
    </tr>
@endif
                        @foreach($lines as $line)
                            <tr>
                                <td>
                                    {{ $line['entry_date']->format('d M Y') }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $line['entry_number'] }}
                                </td>

                                <td>
                                    {{ $line['reference'] ?: '—' }}
                                </td>

                                <td>
                                    {{ $line['description'] ?: $line['journal_description'] }}
                                </td>

                                <td class="text-end ledger-amount">
                                    @if($line['debit'] > 0)
                                        {{ number_format($line['debit'], 2) }}
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="text-end ledger-amount">
                                    @if($line['credit'] > 0)
                                        {{ number_format($line['credit'], 2) }}
                                    @else
                                        —
                                    @endif
                                </td>

                                <td class="text-end ledger-running">
                                    {{ number_format($line['running_balance'], 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                    <tfoot>
                        <tr>
                            <td colspan="4">Account Totals</td>
                            <td class="text-end">
                                {{ number_format($accountDebit, 2) }}
                            </td>
                            <td class="text-end">
                                {{ number_format($accountCredit, 2) }}
                            </td>
                            <td class="text-end">
                                {{ number_format($lines->last()['running_balance'], 2) }}
                            </td>
                        </tr>
                    </tfoot>

                </table>
            </div>

        @empty

            <div class="ledger-empty">
                <i class="bi bi-journal-text"></i>
                <h6 class="fw-bold text-dark">No posted transactions found</h6>
                <p class="mb-0">
                    Posted journal entries will appear here once available.
                    Try changing your filters or post a balanced journal entry.
                </p>
            </div>

        @endforelse

        @if($ledgerLines->isNotEmpty())
            <div class="border-top pt-3 mt-3">
                <div class="row g-3">
                    <div class="col-md-4">
                        <span class="ledger-muted">Overall Debit</span>
                        <div class="fw-bold">
                            {{ $currency }} {{ number_format($totalDebit, 2) }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <span class="ledger-muted">Overall Credit</span>
                        <div class="fw-bold">
                            {{ $currency }} {{ number_format($totalCredit, 2) }}
                        </div>
                    </div>

                    <div class="col-md-4">
                        <span class="ledger-muted">Difference</span>
                        <div class="fw-bold">
                            {{ $currency }}
                            {{ number_format(abs($totalDebit - $totalCredit), 2) }}
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>

</div>

@endsection
