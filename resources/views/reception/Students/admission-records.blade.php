
@extends('reception.layouts.app')

@section('title', 'Admission Records')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <span class="text-primary fw-semibold small">STUDENT ADMISSIONS</span>
            <h2 class="fw-bold mb-1">Admission Records</h2>
            <p class="text-muted mb-0">
                Complete admission register for your school.
            </p>
        </div>

        <a href="{{ route('reception.students.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i>
            Admit New Student
        </a>
    </div>

    {{-- Summary --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small fw-semibold">TOTAL ADMISSIONS</div>
                    <h3 class="fw-bold mb-0 mt-2">
                        {{ number_format($totalAdmissions) }}
                    </h3>
                    <small class="text-muted">All registered students</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <div class="text-muted small fw-semibold">MATCHING RECORDS</div>
                    <h3 class="fw-bold mb-0 mt-2">
                        {{ number_format($students->total()) }}
                    </h3>
                    <small class="text-muted">Based on your current filters</small>
                </div>
            </div>
        </div>
    </div>

    {{-- Search and Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reception.students.admissions.records') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Search Admission Records</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="Admission number or student name..."
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Student Status</label>
                        <select name="status" class="form-select">
                            <option value="">All statuses</option>
                            <option value="active" @selected(request('status') === 'active')>
                                Active
                            </option>
                            <option value="inactive" @selected(request('status') === 'inactive')>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Search
                        </button>

                        <a href="{{ route('reception.students.admissions.records') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Admission Register --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="fw-bold mb-0">School Admission Register</h5>
            <span class="text-muted small">
                {{ $students->total() }} records found
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th class="ps-3">#</th>
                            <th>Admission Number</th>
                            <th>Student Name</th>
                            <th>Grade</th>
                            <th>Stream</th>
                            <th>Date Admitted</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td class="ps-3">
                                    {{ $students->firstItem() + $loop->index }}
                                </td>

                                <td class="fw-semibold">
                                    {{ $student->admission_number }}
                                </td>

                                <td>
                                    {{ $student->full_name }}
                                </td>

                                <td>{{ $student->grade ?? '—' }}</td>

                                <td>{{ $student->stream ?? '—' }}</td>

                                <td>
                                    {{ $student->admission_date
                                        ? \Carbon\Carbon::parse($student->admission_date)->format('d M Y')
                                        : '—' }}
                                </td>

                                <td>
                                    @if ($student->is_active)
                                        <span class="badge bg-success-subtle text-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">
                                            Inactive
                                        </span>
                                    @endif
                                </td>
                            </tr>

                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-journal-text fs-1 text-muted"></i>

                                    <h6 class="fw-bold mt-3">No admission records found</h6>

                                    <p class="text-muted mb-0">
                                        Try changing your search or status filter.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        {{-- Pagination --}}
        <div class="card-footer bg-white">
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">

                <div class="text-muted small">
                    @if ($students->total() > 0)
                        Showing
                        <strong>{{ $students->firstItem() }}</strong>
                        to
                        <strong>{{ $students->lastItem() }}</strong>
                        of
                        <strong>{{ number_format($students->total()) }}</strong>
                        records
                    @else
                        Showing 0 records
                    @endif
                </div>

                <div>
                    {{ $students->links() }}
                </div>

            </div>
        </div>

    </div>

</div>
@endsection
