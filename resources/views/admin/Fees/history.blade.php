
@extends('layouts.adminlte')

@section('title', 'Payment History')

@push('styles')
<style>
    /* Admin Payment History */
    .admin-payment-history {
        color: #334155;
        font-family: inherit;
    }

    .admin-payment-history .page-header {
        margin-bottom: 24px;
    }

    .admin-payment-history .eyebrow {
        color: #64748b;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .admin-payment-history h1 {
        color: #1e293b;
        font-size: 25px;
        font-weight: 700;
        margin: 5px 0;
    }

    .admin-payment-history .page-description {
        color: #64748b !important;
        font-size: 13px;
    }

    /* Search */
    .admin-payment-history .input-group-text,
    .admin-payment-history .form-control {
        background: #fff !important;
        color: #334155 !important;
        border: 1px solid #dbe2ea !important;
        min-height: 40px;
    }

    .admin-payment-history .form-control::placeholder {
        color: #94a3b8 !important;
    }

    .admin-payment-history .form-control:focus {
        border-color: #93c5fd !important;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12) !important;
    }

    /* Main card */
    .admin-payment-history .history-card {
        background: #fff !important;
        border: 1px solid #e2e8f0 !important;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
    }

    .admin-payment-history .history-card table {
        width: 100%;
        margin-bottom: 0;
        background: #fff !important;
    }

    .admin-payment-history .history-card thead th {
        background: #f1f5f9 !important;
        color: #334155 !important;
        font-size: 12px;
        font-weight: 700;
        border-bottom: 1px solid #e2e8f0 !important;
        white-space: nowrap;
    }
    /* Admin Payment History scrollbar */
.admin-payment-history .table-responsive {
    background: #ffffff !important;
    scrollbar-color: #cbd5e1 #f8fafc !important;
    scrollbar-width: thin;
}

/* Chrome, Edge and Safari */
.admin-payment-history .table-responsive::-webkit-scrollbar {
    width: 8px;
    height: 8px;
}

.admin-payment-history .table-responsive::-webkit-scrollbar-track {
    background: #f8fafc !important;
    border-radius: 10px;
}

.admin-payment-history .table-responsive::-webkit-scrollbar-thumb {
    background: #cbd5e1 !important;
    border-radius: 10px;
    border: 2px solid #f8fafc;
}

.admin-payment-history .table-responsive::-webkit-scrollbar-thumb:hover {
    background: #94a3b8 !important;
}

/* Prevent dark background around the table */
.admin-payment-history .history-card,
.admin-payment-history .history-card .card-footer {
    background-color: #ffffff !important;
}

    .admin-payment-history .history-card tbody td {
        background: #fff !important;
        color: #475569 !important;
        font-size: 13px;
        border-bottom: 1px solid #edf0f4 !important;
        vertical-align: middle;
    }

    .admin-payment-history .history-card tbody tr:hover td {
        background: #f8fafc !important;
    }

    .admin-payment-history .history-card .card-footer {
        background: #fff !important;
        border-top: 1px solid #e2e8f0 !important;
    }

    /* Pagination */
    .admin-payment-history .pagination {
        margin-bottom: 0;
    }
   
/* =================================
   COMPACT PAYMENT HISTORY PAGINATION
   Admin and Reception
   ================================= */

.pagination {
    display: flex !important;
    flex-wrap: wrap;
    align-items: center;
    justify-content: flex-end;
    gap: 4px;
    margin: 0 !important;
    padding: 8px 0 !important;
}

.pagination .page-item {
    margin: 0 !important;
}

.pagination .page-link {
    display: flex !important;
    align-items: center;
    justify-content: center;
    min-width: 32px !important;
    height: 32px !important;
    padding: 5px 10px !important;
    font-size: 12px !important;
    line-height: 1 !important;
    font-weight: 500;
    color: #475569 !important;
    background: #ffffff !important;
    border: 1px solid #e2e8f0 !important;
    border-radius: 5px !important;
    box-shadow: none !important;
}

/* Previous and Next buttons */
.pagination .page-item:first-child .page-link,
.pagination .page-item:last-child .page-link {
    min-width: auto !important;
    padding: 5px 10px !important;
    font-size: 11px !important;
    white-space: nowrap;
}

/* Reduce arrow size */
.pagination .page-link svg {
    width: 12px !important;
    height: 12px !important;
}

.pagination .page-link i {
    font-size: 11px !important;
}

/* Active page */
.pagination .page-item.active .page-link {
    color: #ffffff !important;
    background: #2563eb !important;
    border-color: #2563eb !important;
}

/* Hover */
.pagination .page-item:not(.active):not(.disabled) .page-link:hover {
    color: #1d4ed8 !important;
    background: #eff6ff !important;
    border-color: #bfdbfe !important;
}

/* Disabled Previous / Next */
.pagination .page-item.disabled .page-link {
    color: #94a3b8 !important;
    background: #f8fafc !important;
    opacity: 0.8;
    cursor: not-allowed;
}

/* Pagination footer */
.card-footer {
    padding: 8px 14px !important;
    background: #ffffff !important;
    border-top: 1px solid #e2e8f0 !important;
}

/* Small screens */
@media (max-width: 576px) {
    .pagination {
        justify-content: center;
        gap: 3px;
    }

    .pagination .page-link {
        min-width: 29px !important;
        height: 29px !important;
        padding: 4px 7px !important;
        font-size: 11px !important;
    }
}

    .admin-payment-history .page-link {
        color: #2563eb !important;
        background: #fff !important;
        border-color: #e2e8f0 !important;
    }

    /* Laravel pagination results summary */
.pagination,
.pagination + p,
nav[role="navigation"] p,
nav[aria-label="Pagination Navigation"] p,
.small.text-muted {
    color: #64748b !important;
    opacity: 1 !important;
    font-size: 12px !important;
}

nav[role="navigation"] span,
nav[role="navigation"] div {
    color: #64748b !important;
}

/* Make result numbers visible */
nav[role="navigation"] p span,
nav[role="navigation"] p strong {
    color: #334155 !important;
    font-weight: 600 !important;
}
    .admin-payment-history .page-item.active .page-link {
        background: #2563eb !important;
        border-color: #2563eb !important;
        color: #fff !important;
    }

    @media (max-width: 767px) {
        .admin-payment-history .history-card {
            overflow-x: auto;
        }

        .admin-payment-history .history-card table {
            min-width: 850px;
        }
    }
</style>
@endpush

@section('content')
<div class="admin-payment-history">

    <div class="page-header d-flex flex-wrap align-items-end justify-content-between gap-3">
        <div>
            <span class="eyebrow">FEE PAYMENTS</span>
            <h1>Payment History</h1>
            <p class="page-description mb-0">
                All fee payments received and receipts issued.
            </p>
        </div>

        <a href="{{ route('admin.fee-payments.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Record Payment
        </a>
    </div>

    {{-- Payment Search --}}
    <form method="GET"
          action="{{ route('admin.fee-payments.history') }}"
          class="mb-3">

        <div class="row g-2 align-items-center">
            <div class="col-md-6 col-lg-5">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>

                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Search receipt, student, admission number..."
                           value="{{ $search ?? '' }}">
                </div>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary">
                    Search
                </button>
            </div>

            <div class="col-auto">
                <a href="{{ route('admin.fee-payments.history') }}"
                   class="btn btn-light border">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Payments Table --}}
    <div class="card history-card overflow-hidden">

        @include('reception.partials.payments-table', [
            'payments' => $payments
        ])

        <div class="card-footer">
           {{ $payments->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>

    </div>

</div>
@endsection
