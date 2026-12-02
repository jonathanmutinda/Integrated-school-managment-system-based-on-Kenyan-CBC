
@extends('reception.layouts.app')

@section('title', 'All Students')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <span class="text-primary fw-semibold small">STUDENT ADMISSIONS</span>
            <h2 class="fw-bold mb-1">All Students</h2>
            <p class="text-muted mb-0">View and manage students registered in your school.</p>
        </div>

        <a href="{{ route('reception.students.create') }}" class="btn btn-primary">
            <i class="bi bi-person-plus me-1"></i> Admit New Student
        </a>
    </div>

    {{-- Statistics --}}
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold">TOTAL STUDENTS</div>
                    <h3 class="fw-bold mb-0 mt-2">{{ $totalStudents }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold">ACTIVE STUDENTS</div>
                    <h3 class="fw-bold text-success mb-0 mt-2">{{ $activeStudents }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <div class="text-muted small fw-semibold">INACTIVE STUDENTS</div>
                    <h3 class="fw-bold text-secondary mb-0 mt-2">{{ $inactiveStudents }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Search and filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('reception.students.index') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Search Students</label>
                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Search by admission number or student name..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Status</label>
                        <select name="status" class="form-select">
                            <option value="">All Students</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-3 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-search me-1"></i> Search
                        </button>

                        <a href="{{ route('reception.students.index') }}" class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Students table --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Student Directory</h5>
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
                                        <span class="badge bg-success-subtle text-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary">Inactive</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-people fs-1 text-muted"></i>
                                    <h6 class="fw-bold mt-3">No students found</h6>
                                    <p class="text-muted mb-3">
                                        No students match your search or filter.
                                    </p>
                                    <a href="{{ route('reception.students.create') }}" class="btn btn-primary btn-sm">
                                        Admit New Student
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($students->hasPages())
            <div class="card-footer bg-white">
                {{ $students->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
