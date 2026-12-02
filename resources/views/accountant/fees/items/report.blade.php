
@extends('accountant.layouts.app')

@section('title', $item->name . ' Outstanding Report')
@section('breadcrumb', 'Fee Item Report')

@section('content')

<div class="container-fluid py-4">

    {{-- PAGE HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <div class="text-primary fw-bold small text-uppercase mb-1">
                Fee Management / Item Report
            </div>

            <h3 class="fw-bold mb-1">
                {{ $item->name }} Report
            </h3>

            <p class="text-muted mb-0">
                {{ $item->term }} ·
                {{ $item->is_optional ? 'Optional Fee Item' : 'Compulsory Fee Item' }}
            </p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('accountant.fees.outstanding') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i>
                Back
            </a>

            @if($selectedGrade)
                <a href="{{ route('accountant.fees.items.print', [
                    'feeItem' => $item->id,
                    'grade' => $selectedGrade
                ]) }}"
                   class="btn btn-primary">
                    <i class="bi bi-printer me-1"></i>
                    Print Report
                </a>
            @endif
        </div>
    </div>

    {{-- FEE ITEM INFORMATION --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <div class="row g-3">

                <div class="col-md-3">
                    <small class="text-muted d-block mb-1">Fee Item</small>
                    <strong>{{ $item->name }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block mb-1">Term</small>
                    <strong>{{ $item->term }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block mb-1">Amount Per Learner</small>
                    <strong>KSh {{ number_format($item->amount, 2) }}</strong>
                </div>

                <div class="col-md-3">
                    <small class="text-muted d-block mb-1">Fee Classification</small>

                    @if($item->is_optional)
                        <span class="badge bg-info text-dark">Optional</span>
                    @else
                        <span class="badge bg-success">Compulsory</span>
                    @endif
                </div>

            </div>
        </div>
    </div>

    {{-- GRADE FILTER --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">

            <form method="GET"
                  action="{{ route('accountant.fees.items.report', $item->id) }}">

                <div class="row align-items-end g-3">

                    <div class="col-md-5">
                        <label class="form-label fw-semibold">
                            Select Grade
                        </label>

                        <select name="grade"
                                class="form-select"
                                required
                                onchange="this.form.submit()">

                            <option value="">Choose Grade</option>

                            @foreach($grades as $grade)
                                <option value="{{ $grade }}"
                                    @selected((string)$selectedGrade === (string)$grade)>
                                    {{ $grade }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div class="col-md-3">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-search me-1"></i>
                            View Learners
                        </button>
                    </div>

                </div>
            </form>

        </div>
    </div>

    {{-- LEARNER REPORT --}}
    @if($selectedGrade)

        <div class="card border-0 shadow-sm">

            <div class="card-header bg-white border-0 p-4">
                <h5 class="fw-bold mb-1">
                    {{ $item->name }} - {{ $selectedGrade }}
                </h5>

                <small class="text-muted">
                    Learner fee item balances
                </small>
            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover align-middle mb-0">

                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">#</th>
                                <th>Learner</th>
                                <th>Admission No.</th>
                                <th>Grade</th>
                                <th class="text-end">Amount Charged</th>
                                <th class="text-end">Amount Paid</th>
                                <th class="text-end">Balance</th>
                                <th class="text-center pe-4">Status</th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse($learners as $index => $learner)

                                <tr>
                                    <td class="ps-4">{{ $index + 1 }}</td>

                                    <td class="fw-semibold">
                                        {{ $learner->student->full_name
                                            ?? $learner->student->first_name
                                            ?? 'Unknown Learner' }}
                                    </td>

                                    <td>
                                        {{ $learner->student->admission_number }}
                                    </td>

                                    <td>
                                        {{ $learner->student->grade }}
                                    </td>

                                    <td class="text-end">
                                        KSh {{ number_format($learner->amount_charged, 2) }}
                                    </td>

                                    <td class="text-end text-success">
                                        KSh {{ number_format($learner->amount_paid, 2) }}
                                    </td>

                                    <td class="text-end fw-bold">
                                        KSh {{ number_format($learner->balance_amount, 2) }}
                                    </td>

                                    <td class="text-center pe-4">
                                        @if((float)$learner->balance_amount <= 0)
                                            <span class="badge bg-success">Paid</span>
                                        @elseif((float)$learner->amount_paid > 0)
                                            <span class="badge bg-warning text-dark">Partial</span>
                                        @else
                                            <span class="badge bg-danger">Unpaid</span>
                                        @endif
                                    </td>
                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <i class="bi bi-inbox fs-2 text-muted"></i>

                                        <h6 class="fw-bold mt-2">
                                            No learner records found
                                        </h6>

                                        <p class="text-muted mb-0">
                                            No individual fee-item assignments exist
                                            for this grade yet.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                        @if($learners->count())
                            <tfoot class="table-light fw-bold">
                                <tr>
                                    <td colspan="4" class="ps-4">
                                        TOTAL
                                    </td>

                                    <td class="text-end">
                                        KSh {{ number_format($learners->sum('amount_charged'), 2) }}
                                    </td>

                                    <td class="text-end text-success">
                                        KSh {{ number_format($learners->sum('amount_paid'), 2) }}
                                    </td>

                                    <td class="text-end">
                                        KSh {{ number_format($learners->sum('balance_amount'), 2) }}
                                    </td>

                                    <td></td>
                                </tr>
                            </tfoot>
                        @endif

                    </table>

                </div>

            </div>
        </div>

    @else

        <div class="card border-0 shadow-sm">
            <div class="card-body text-center py-5">
                <i class="bi bi-people fs-1 text-primary"></i>

                <h5 class="fw-bold mt-3">
                    Select a Grade
                </h5>

                <p class="text-muted mb-0">
                    Choose a grade above to view learners assigned
                    to this fee item.
                </p>
            </div>
        </div>

    @endif

</div>

@endsection
