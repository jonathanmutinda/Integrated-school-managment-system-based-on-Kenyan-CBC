
@extends('accountant.layouts.app')

@section('title', 'Student Fee Statements')
@section('page-title', 'Student Fee Statements')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Student Fee Statements</h4>
            <p class="text-muted mb-0">
                Search learners and view their financial statements.
            </p>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('accountant.fees.statements') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-lg-5">
                        <label class="form-label fw-semibold">Search Learner</label>
                        <input type="search"
                               name="search"
                               class="form-control"
                               value="{{ request('search') }}"
                               placeholder="Admission number or learner name">
                    </div>

                    <div class="col-lg-3">
                        <label class="form-label fw-semibold">Grade</label>
                        <select name="grade" class="form-select">
                            <option value="">All Grades</option>
                            @foreach($grades as $grade)
                                <option value="{{ $grade }}"
                                    @selected(request('grade') == $grade)>
                                    {{ $grade }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-lg-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Search
                        </button>

                        <a href="{{ route('accountant.fees.statements') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Learner Accounts</h5>
        </div>

        <div class="card-body">
            @if($students->count())

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Admission Number</th>
                                <th>Learner Name</th>
                                <th>Grade</th>
                                <th>Stream</th>
                                <th>Status</th>
                                <th class="text-end">Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($students as $student)
                                <tr>
                                    <td class="fw-semibold">
                                        {{ $student->admission_number }}
                                    </td>

                                    <td>
                                        {{ $student->full_name ??
                                            trim($student->first_name.' '.$student->middle_name.' '.$student->last_name) }}
                                    </td>

                                    <td>{{ $student->grade ?? '—' }}</td>
                                    <td>{{ $student->stream ?? '—' }}</td>

                                    <td>
                                        @if($student->feeAssignments->count())
                                            <span class="badge bg-success-subtle text-success">
                                                Fee Assigned
                                            </span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary">
                                                No Assignment
                                            </span>
                                        @endif
                                    </td>

                                    <td class="text-end">
                                        <a href="{{ route('accountant.fees.statements.show', $student->id) }}"
                                           class="btn btn-sm btn-primary">
                                            <i class="bi bi-file-earmark-text me-1"></i>
                                            View Statement
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $students->links() }}
                </div>

            @else
                <div class="text-center py-5">
                    <i class="bi bi-search text-muted"
                       style="font-size: 42px;"></i>
                    <h5 class="mt-3">No Learners Found</h5>
                    <p class="text-muted mb-0">
                        Try another name or admission number.
                    </p>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection
