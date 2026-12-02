
@extends('accountant.layouts.app')

@section('title', 'Review Journal')
@section('page-title', 'Review Journal')

@section('content')

<style>
    .review-page {
        color: #334155;
    }

    .review-card {
        background: #fff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .review-label {
        color: #64748b;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        margin-bottom: 6px;
    }

    .review-value {
        color: #0f172a;
        font-weight: 600;
        font-size: 14px;
    }

    .review-table {
        min-width: 700px;
    }

    .review-table thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        padding: 14px;
        white-space: nowrap;
    }

    .review-table tbody td {
        padding: 14px;
        font-size: 13px;
        vertical-align: middle;
    }

    .review-total {
        background: #f8fafc;
        font-weight: 700;
    }

    .review-page .btn {
        border-radius: 8px;
        font-weight: 600;
    }

    .review-status {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        text-transform: capitalize;
    }

    .review-status.draft {
        background: #fff7ed;
        color: #c2410c;
    }

    .review-status.posted {
        background: #ecfdf5;
        color: #047857;
    }
</style>

<div class="review-page">

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">

        <div>
            <h4 class="fw-bold mb-1">Journal Review</h4>
            <p class="text-muted small mb-0">
                Review the journal details and confirm its accounting entries.
            </p>
        </div>

        <a href="{{ route('accountant.accounting.journals') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Journal Register
        </a>

    </div>

    {{-- Journal information --}}
    <div class="review-card p-3 p-md-4 mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
            <h5 class="fw-bold mb-0">Journal Information</h5>

            <span class="review-status {{ $journal->status }}">
                {{ $journal->status }}
            </span>
        </div>

        <div class="row g-4">

            <div class="col-md-4">
                <div class="review-label">Entry Number</div>
                <div class="review-value text-primary">
                    {{ $journal->entry_number }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="review-label">Entry Date</div>
                <div class="review-value">
                    {{ $journal->entry_date?->format('d M Y') ?? '—' }}
                </div>
            </div>

            <div class="col-md-4">
                <div class="review-label">Reference</div>
                <div class="review-value">
                    {{ $journal->reference ?: '—' }}
                </div>
            </div>

            <div class="col-md-12">
                <div class="review-label">Description</div>
                <div class="review-value">
                    {{ $journal->description }}
                </div>
            </div>

            <div class="col-md-6">
                <div class="review-label">Created By</div>
                <div class="review-value">
                    {{ $journal->creator?->name ?? '—' }}
                </div>
            </div>

            @if($journal->status === 'posted')
                <div class="col-md-6">
                    <div class="review-label">Posted By</div>
                    <div class="review-value">
                        {{ $journal->poster?->name ?? '—' }}
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="review-label">Posted At</div>
                    <div class="review-value">
                        {{ $journal->posted_at?->format('d M Y, h:i A') ?? '—' }}
                    </div>
                </div>
            @endif

        </div>

    </div>

    {{-- Journal lines --}}
    <div class="review-card mb-4">

        <div class="p-3 p-md-4 border-bottom">
            <h5 class="fw-bold mb-1">Journal Entry Lines</h5>
            <p class="text-muted small mb-0">
                Review the accounts and amounts recorded in this journal.
            </p>
        </div>

        <div class="table-responsive">

            <table class="table review-table mb-0">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Account Code</th>
                        <th>Account Name</th>
                        <th>Description</th>
                        <th class="text-end">Debit</th>
                        <th class="text-end">Credit</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($journal->lines as $line)

                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold">
                                {{ $line->account?->code ?? '—' }}
                            </td>

                            <td>
                                {{ $line->account?->name ?? 'Unknown account' }}
                            </td>

                            <td>
                                {{ $line->description ?: '—' }}
                            </td>

                            <td class="text-end">
                                {{ number_format((float) $line->debit, 2) }}
                            </td>

                            <td class="text-end">
                                {{ number_format((float) $line->credit, 2) }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="6" class="text-center text-muted py-5">
                                No journal lines found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

                <tfoot>
                    <tr class="review-total">
                        <td colspan="4" class="text-end">
                            TOTAL
                        </td>

                        <td class="text-end">
                            {{ number_format($totalDebit, 2) }}
                        </td>

                        <td class="text-end">
                            {{ number_format($totalCredit, 2) }}
                        </td>
                    </tr>
                </tfoot>

            </table>

        </div>

    </div>

    {{-- Balance status --}}
    <div class="review-card p-3 p-md-4 mb-4">

        @if(round($totalDebit, 2) === round($totalCredit, 2))
            <div class="text-success fw-semibold">
                <i class="bi bi-check-circle-fill me-2"></i>
                Journal is balanced. Total debit equals total credit.
            </div>
        @else
            <div class="text-danger fw-semibold">
                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                Journal is not balanced. Posting is not permitted.
            </div>
        @endif

    </div>

    {{-- Actions --}}
    <div class="d-flex justify-content-end gap-2 flex-wrap">

        <a href="{{ route('accountant.accounting.journals') }}"
           class="btn btn-outline-secondary">
            Back to Register
        </a>

        @if($journal->status === 'draft')

            @if(round($totalDebit, 2) === round($totalCredit, 2))
                <form method="POST"
                      action="{{ route('accountant.accounting.journals.post', $journal->id) }}"
                      onsubmit="return confirm('Are you sure you want to post this journal? This will finalize the entry.');">

                    @csrf
                    @method('PATCH')

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Post Journal
                    </button>
                </form>
            @endif

        @else

            <span class="btn btn-success disabled">
                <i class="bi bi-check-circle-fill me-1"></i>
                Journal Posted
            </span>

        @endif

    </div>

</div>

@endsection
