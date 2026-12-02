
@extends('reception.layouts.app')

@section('title', 'Payment History')

@section('content')
    <div class="page-header d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <span class="eyebrow">FEE PAYMENTS</span>
            <h1>Payment History</h1>
            <p class="text-secondary small mb-0">
                All fee payments received and receipts issued.
            </p>
        </div>

        <a href="{{ route('reception.fees.create') }}" class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Record payment
        </a>
    </div>

    {{-- Payment Search --}}
    <form method="GET"
          action="{{ route('reception.fees.history') }}"
          class="mb-3">

        <div class="row g-2 align-items-center">
            <div class="col-md-6 col-lg-5">
                <div class="input-group">
                    <span class="input-group-text bg-white">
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
                <a href="{{ route('reception.fees.history') }}"
                   class="btn btn-light border">
                    Reset
                </a>
            </div>
        </div>
    </form>

    {{-- Payments Table --}}
    <div class="card reception-card overflow-hidden">
        @include('reception.partials.payments-table', [
            'payments' => $payments
        ])

        <div class="card-footer bg-white">
          {{ $payments->onEachSide(1)->links('pagination::bootstrap-5') }}
        </div>
    </div>
@endsection
