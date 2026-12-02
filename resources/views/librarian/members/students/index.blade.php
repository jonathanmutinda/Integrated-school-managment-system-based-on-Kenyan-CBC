
@extends('layouts.adminlte')

@section('title', 'Student Members')
@section('page_title', 'Student Members')
@section('page_subtitle', 'View students available as library members.')

@section('content')
<div class="librarian-student-members-page">

    <style>
        .librarian-student-members-page {
            color: #334155;
        }

        .librarian-student-members-page .members-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .librarian-student-members-page .form-label {
            color: #334155 !important;
            font-weight: 600;
        }

        .librarian-student-members-page .text-muted {
            color: #64748b !important;
        }

        .librarian-student-members-page .form-control,
        .librarian-student-members-page .form-select {
            min-height: 42px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            color: #334155;
        }

        .librarian-student-members-page .table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .librarian-student-members-page .table td {
            color: #334155;
            vertical-align: middle;
            padding: 13px 12px;
        }

        .librarian-student-members-page .status-badge {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .librarian-student-members-page .status-active {
            color: #166534;
            background: #dcfce7;
        }

        .librarian-student-members-page .status-inactive {
            color: #991b1b;
            background: #fee2e2;
        }

        .librarian-student-members-page .btn-search {
            background: #2563eb;
            color: #fff;
            border: 1px solid #2563eb;
        }

        .librarian-student-members-page .btn-search:hover {
            background: #1d4ed8;
            color: #fff;
        }
        /* Keep student table rows white */
.librarian-student-members-page .table {
    background: #fff !important;
    --bs-table-bg: #fff;
    --bs-table-color: #334155;
    --bs-table-hover-bg: #f8fafc;
    --bs-table-hover-color: #334155;
}

.librarian-student-members-page .table thead th {
    background: #f1f5f9 !important;
    color: #334155 !important;
}

.librarian-student-members-page .table tbody tr,
.librarian-student-members-page .table tbody td {
    background-color: #fff !important;
    color: #334155 !important;
}

.librarian-student-members-page .table tbody tr:hover td {
    background-color: #f8fafc !important;
}
/* Improve table footer and pagination readability */
.librarian-student-members-page .members-card > .d-flex {
    font-size: 14px;
}

.librarian-student-members-page .pagination {
    margin-bottom: 0;
    gap: 4px;
}

.librarian-student-members-page .pagination .page-link {
    font-size: 15px;
    padding: 8px 13px;
    color: #2563eb;
}

.librarian-student-members-page .pagination .active .page-link {
    background: #2563eb;
    border-color: #2563eb;
    color: #fff;
}

.librarian-student-members-page .pagination .page-link:hover {
    background: #eff6ff;
}
/* Increase student table data readability */
.librarian-student-members-page .table tbody td {
    font-size: 15px !important;
    line-height: 1.6;
    padding: 15px 12px !important;
}

.librarian-student-members-page .table thead th {
    font-size: 13px !important;
    padding: 14px 12px !important;
}

.librarian-student-members-page .status-badge {
    font-size: 13px;
    padding: 6px 12px;
}
    </style>

    {{-- Search and filter --}}
    <div class="members-card p-3 mb-4">
        <form method="GET"
              action="{{ route('librarian.members.students.index') }}">
            <div class="row g-3 align-items-end">

                <div class="col-md-6">
                    <label for="search" class="form-label">
                        Search Students
                    </label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Admission number or student name"
                    >
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">
                        Status
                    </label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All Students</option>
                        <option value="active"
                            {{ request('status') === 'active' ? 'selected' : '' }}>
                            Active
                        </option>
                        <option value="inactive"
                            {{ request('status') === 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-search">
                        <i class="bi bi-search me-1"></i> Search
                    </button>

                    <a href="{{ route('librarian.members.students.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Student members table --}}
    <div class="members-card">
        <div class="p-3 border-bottom">
            <h5 class="mb-1 fw-semibold">Registered Students</h5>
            <small class="text-muted">
                Existing students in your school
            </small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>Admission No.</th>
                        <th>Student Name</th>
                        <th>Stream</th>
                        <th>Grade</th>
                        <th>Gender</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($students as $student)
                        <tr>
                            <td class="fw-semibold">
                                {{ $student->admission_number }}
                            </td>

                            <td>
                                {{ $student->full_name }}
                            </td>

                            <td>
                                {{ $student->stream ?: 'Not assigned' }}
                            </td>

                            <td>
                                {{ $student->grade ?: 'Not assigned' }}
                            </td>

                            <td>
                                {{ $student->gender ?: '—' }}
                            </td>

                            <td>
                                @if($student->is_active)
                                    <span class="status-badge status-active">
                                        Active
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-people fs-2 text-muted"></i>
                                <p class="mt-2 mb-1 fw-semibold">
                                    No students found
                                </p>
                                <small class="text-muted">
                                    Try changing your search or status filter.
                                </small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($students->hasPages() || $students->total() > 0)
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3">
                <small class="text-muted">
                    Showing {{ $students->firstItem() ?? 0 }}
                    to {{ $students->lastItem() ?? 0 }}
                    of {{ $students->total() }} students
                </small>

                {{ $students->links('pagination::bootstrap-5') }}
            </div>
        @endif
    </div>

</div>
@endsection
