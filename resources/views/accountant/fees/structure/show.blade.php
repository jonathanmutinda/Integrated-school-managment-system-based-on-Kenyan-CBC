
@extends('accountant.layouts.app')

@section('title', $structure->name)
@section('breadcrumb', 'Fee Structure Details')

@section('content')

@php
    $allItems = $structure->items;

    // Annual optional total
    $annualOptionalTotal = $allItems
        ->filter(fn ($item) => (bool) $item->is_optional)
        ->sum('amount');

    // Compulsory term totals
    $termTotals = [
        'Term 1' => $structure->termOneTotal(),
        'Term 2' => $structure->termTwoTotal(),
        'Term 3' => $structure->termThreeTotal(),
    ];

    // Optional term totals
    $optionalTermTotals = [];

    foreach (['Term 1', 'Term 2', 'Term 3'] as $term) {
        $optionalTermTotals[$term] = $allItems
            ->where('term', $term)
            ->filter(fn ($item) => (bool) $item->is_optional)
            ->sum('amount');
    }
@endphp

<div class="container-fluid py-3">

    {{-- NOTIFICATIONS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- PAGE HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <a href="{{ route('accountant.fees.structure') }}"
               class="text-decoration-none small">
                <i class="bi bi-arrow-left me-1"></i>
                Fee Structures
            </a>

            <h2 class="fw-bold mt-2 mb-1">
                {{ $structure->name }}
            </h2>

            <p class="text-muted mb-0">
                Academic Year {{ $structure->academic_year }}
                &middot; {{ $structure->grade }}
                &middot; {{ $structure->stream ?: 'All streams' }}
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">

            <a href="{{ route('accountant.fees.structure.print', $structure->id) }}"
               target="_blank"
               class="btn btn-outline-secondary">
                <i class="bi bi-printer me-1"></i>
                Print
            </a>

            @if($structure->status === 'draft')

                <a href="{{ route('accountant.fees.structure.edit', $structure->id) }}"
                   class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i>
                    Edit
                </a>

                <form method="POST"
                      action="{{ route('accountant.fees.structure.publish', $structure->id) }}">
                    @csrf

                    <button type="submit" class="btn btn-success">
                        <i class="bi bi-check-circle me-1"></i>
                        Publish
                    </button>
                </form>

            @elseif($structure->status === 'published')

                <a href="{{ route('accountant.fees.structure.assign', $structure->id) }}"
                   class="btn btn-primary">
                    <i class="bi bi-people me-1"></i>
                    Assign to Learners
                </a>

            @endif

        </div>
    </div>


    {{-- ANNUAL SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        {{-- ACADEMIC YEAR --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small mb-2">
                        Academic Year
                    </div>

                    <h4 class="fw-bold mb-0">
                        {{ $structure->academic_year }}
                    </h4>
                </div>
            </div>
        </div>

        {{-- STATUS --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small mb-2">
                        Structure Status
                    </div>

                    @if($structure->status === 'published')
                        <span class="badge bg-success-subtle text-success px-3 py-2">
                            Published
                        </span>
                    @elseif($structure->status === 'draft')
                        <span class="badge bg-warning-subtle text-warning px-3 py-2">
                            Draft
                        </span>
                    @else
                        <span class="badge bg-secondary-subtle text-secondary px-3 py-2">
                            {{ ucfirst($structure->status) }}
                        </span>
                    @endif
                </div>
            </div>
        </div>

        {{-- STUDENT CATEGORY --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small mb-2">
                        Student Category
                    </div>

                    <h5 class="fw-bold mb-0">
                        {{ ucfirst($structure->student_category) }}
                    </h5>
                </div>
            </div>
        </div>

        {{-- COMPULSORY ANNUAL TOTAL --}}
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="card border-0 shadow-sm rounded-3 h-100">
                <div class="card-body p-4">
                    <div class="text-muted small mb-2">
                        Compulsory Annual Total
                    </div>

                    <h4 class="fw-bold text-primary mb-1">
                        KSh {{ number_format((float) $structure->total_amount, 2) }}
                    </h4>

                    <small class="text-muted">
                        Excludes optional items
                    </small>
                </div>
            </div>
        </div>

    </div>


    {{-- ANNUAL FEE SUMMARY --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">

        <div class="card-header bg-white border-bottom py-3">
            <h5 class="fw-bold mb-0">
                Annual Fee Summary
            </h5>

            <p class="text-muted small mb-0 mt-1">
                Compulsory and optional charges are displayed separately.
            </p>
        </div>

        <div class="card-body p-4">

            <div class="row g-3">

                @foreach($termTotals as $term => $total)

                    <div class="col-12 col-md-4">
                        <div class="border rounded-3 p-3 h-100">

                            <h6 class="fw-bold mb-3">
                                {{ $term }}
                            </h6>

                            <div class="small text-muted mb-1">
                                Compulsory Fees
                            </div>

                            <h5 class="fw-bold text-primary mb-3">
                                KSh {{ number_format((float) $total, 2) }}
                            </h5>

                            <div class="small text-muted mb-1">
                                Optional Fees
                            </div>

                            <h6 class="fw-semibold text-info mb-0">
                                KSh {{ number_format((float) $optionalTermTotals[$term], 2) }}
                            </h6>

                        </div>
                    </div>

                @endforeach

            </div>

            {{-- ANNUAL TOTALS --}}
            <div class="border-top mt-4 pt-3">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                    <span class="fw-bold">
                        Annual Compulsory Total
                    </span>

                    <span class="fs-5 fw-bold text-primary">
                        KSh {{ number_format((float) $structure->total_amount, 2) }}
                    </span>
                </div>

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="fw-semibold text-muted">
                        Annual Optional Total
                    </span>

                    <span class="fw-semibold text-info">
                        KSh {{ number_format((float) $annualOptionalTotal, 2) }}
                    </span>
                </div>

                <p class="text-muted small mt-3 mb-0">
                    Optional fees are excluded from the compulsory annual fee total.
                </p>

            </div>

        </div>
    </div>


    {{-- FEE BREAKDOWN --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">

        <div class="card-header bg-white border-bottom py-3">
            <h5 class="fw-bold mb-0">
                Fee Breakdown
            </h5>

            <p class="text-muted small mb-0 mt-1">
                Detailed fee items registered under each academic term.
            </p>
        </div>

        <div class="card-body p-4">

            @foreach(['Term 1', 'Term 2', 'Term 3'] as $term)

                @php
                    $termItems = $allItems->where('term', $term);

                    $termCompulsoryTotal = $termItems
                        ->filter(fn ($item) => !(bool) $item->is_optional)
                        ->sum('amount');

                    $termOptionalTotal = $termItems
                        ->filter(fn ($item) => (bool) $item->is_optional)
                        ->sum('amount');
                @endphp

                <div class="mb-4">

                    {{-- TERM HEADER --}}
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">

                        <h6 class="fw-bold mb-0">
                            {{ $term }}
                        </h6>

                        <div class="text-end">
                            <div class="small fw-semibold text-primary">
                                Compulsory:
                                KSh {{ number_format((float) $termCompulsoryTotal, 2) }}
                            </div>

                            <div class="small fw-semibold text-info">
                                Optional:
                                KSh {{ number_format((float) $termOptionalTotal, 2) }}
                            </div>
                        </div>

                    </div>

                    {{-- ITEMS TABLE --}}
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th>Fee Item</th>
                                    <th>Classification</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($termItems as $item)

                                    <tr>
                                        <td class="fw-semibold">
                                            {{ $item->name }}
                                        </td>

                                        <td>
                                            @if($item->is_optional)
                                                <span class="badge bg-info-subtle text-info px-2 py-2">
                                                    Optional
                                                </span>
                                            @else
                                                <span class="badge bg-success-subtle text-success px-2 py-2">
                                                    Compulsory
                                                </span>
                                            @endif
                                        </td>

                                        <td class="text-end fw-semibold">
                                            KSh {{ number_format((float) $item->amount, 2) }}
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">
                                            No fee items registered for {{ $term }}.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </div>

            @endforeach

        </div>
    </div>


    {{-- PAYMENT SCHEDULES --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">

        <div class="card-header bg-white border-bottom py-3">
            <h5 class="fw-bold mb-0">
                Payment Schedules
            </h5>

            <p class="text-muted small mb-0 mt-1">
                Instalment arrangements for each academic term.
            </p>
        </div>

        <div class="card-body p-4">

            @foreach(['Term 1', 'Term 2', 'Term 3'] as $term)

                @php
                    $termSchedules = $structure->schedules->where('term', $term);
                    $percentageTotal = $termSchedules->sum('percentage');
                @endphp

                <div class="mb-4">

                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3">

                        <h6 class="fw-bold mb-0">
                            {{ $term }}
                        </h6>

                        @if($termSchedules->isNotEmpty())
                            <span class="badge {{ abs($percentageTotal - 100) < 0.01 ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning' }}">
                                {{ number_format((float) $percentageTotal, 2) }}% scheduled
                            </span>
                        @endif

                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">

                            <thead class="table-light">
                                <tr>
                                    <th>Instalment</th>
                                    <th>Percentage</th>
                                    <th>Due Date</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse($termSchedules as $schedule)

                                    <tr>
                                        <td class="fw-semibold">
                                            {{ $schedule->name }}
                                        </td>

                                        <td>
                                            {{ number_format((float) $schedule->percentage, 2) }}%
                                        </td>

                                        <td>
                                            {{ $schedule->due_date?->format('d M Y') ?? 'Not specified' }}
                                        </td>
                                    </tr>

                                @empty

                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-3">
                                            No instalment schedule defined for {{ $term }}.
                                        </td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>
                    </div>

                </div>

            @endforeach

        </div>
    </div>


    {{-- LEARNER ASSIGNMENTS --}}
    <div class="card border-0 shadow-sm rounded-3">

        <div class="card-body p-4">

            <h5 class="fw-bold mb-1">
                Learner Assignments
            </h5>

            <p class="text-muted small mb-3">
                Number of term-specific learner assignments created under this structure.
            </p>

            <h3 class="fw-bold mb-0">
                {{ $structure->assignments()->count() }}
            </h3>

        </div>
    </div>

</div>

@endsection
