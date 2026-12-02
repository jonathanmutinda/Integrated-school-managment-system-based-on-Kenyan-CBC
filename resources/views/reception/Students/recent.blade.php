
@extends('reception.layouts.app')

@section('title', 'Recently Admitted Students')

@section('content')
<div class="container-fluid">

    {{-- Page Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <span class="text-primary fw-semibold small">STUDENT ADMISSIONS</span>
            <h2 class="fw-bold mb-1">Recently Admitted</h2>
            <p class="text-muted mb-0">
                View the latest students admitted into your school.
            </p>
        </div>

        <a href="{{ route('reception.students.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i>
            Admit New Student
        </a>
    </div>

    {{-- Recent Admissions Table --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Latest 20 Admissions</h5>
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
                            <th>Admission Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($students as $student)
                            <tr>
                                <td class="ps-3">{{ $loop->iteration }}</td>

                                <td class="fw-semibold">
                                    {{ $student->admission_number }}
                                </td>

                                <td>{{ $student->full_name }}</td>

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
                                    <i class="bi bi-clock-history fs-1 text-muted"></i>

                                    <h6 class="fw-bold mt-3">
                                        No recent admissions
                                    </h6>

                                    <p class="text-muted mb-3">
                                        Newly admitted students will appear here.
                                    </p>

                                    <a href="{{ route('reception.students.create') }}"
                                       class="btn btn-primary btn-sm">
                                        Admit New Student
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

    </div>

</div>
@endsection
