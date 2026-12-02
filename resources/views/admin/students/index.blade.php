{{-- resources/views/admin/students/index.blade.php --}}

@extends('layouts.adminlte')

@section('title', 'All Students')

@section('content')
<div class="container-fluid py-3 admin-students-page">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">All Students</h1>
            <p class="text-secondary mb-0">
                Manage student registrations and records.
            </p>
        </div>

       <a href="{{ route('admin.students.create') }}" class="btn btn-add-student">
                 <i class="bi bi-plus-lg"></i>
                  Add Student
       </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"
                    aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            Please check the form for validation errors.
        </div>
    @endif

    {{-- Statistics cards --}}
   
{{-- Statistics cards --}}
<div class="row g-4 mb-4 student-statistics">
    <div class="col-12 col-md-4">
        <div class="student-stat-card h-100">
            <div class="student-stat-content">
                <p class="student-stat-label">Total Students</p>
                <h2 class="student-stat-value">{{ number_format($totalStudents) }}</h2>
                <small>All registered students</small>
            </div>
            
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="student-stat-card h-100">
            <div class="student-stat-content">
                <p class="student-stat-label">Active Students</p>
                <h2 class="student-stat-value">{{ number_format($activeStudents) }}</h2>
                <small>Currently active</small>
            </div>
            
        </div>
    </div>

    <div class="col-12 col-md-4">
        <div class="student-stat-card h-100">
            <div class="student-stat-content">
                <p class="student-stat-label">Visible Students</p>
                <h2 class="student-stat-value">{{ number_format($visibleStudents) }}</h2>
                <small>Matching current filters</small>
            </div>
            
        </div>
    </div>
</div>

    {{-- Search and filters --}}
   


{{-- Search and filters --}}
<div class="card shadow-sm border-0 mb-4 student-filter-card">
    <div class="card-body p-4">
        <form method="GET" action="{{ route('admin.students.index') }}">
            <div class="row g-4 align-items-end">

                <div class="col-12 col-lg-5">
                  
                    <div class="student-search-wrapper">
                     <i class="bi bi-search student-search-icon"></i>

                          <input
                                type="text"
                                name="search"
                                class="form-control student-search-input"
                                placeholder="Search students..."
                                value="{{ request('search') }}"
                                  >
                    </div>
                </div>

                 <div class="col-6 col-lg-2">
                     <select name="status" id="status" class="form-select student-filter-select">
                        <option value="">All Statuses</option>
                        <option value="active" @selected(request('status') === 'active')>
                         Active
                        </option>
                        <option value="inactive" @selected(request('status') === 'inactive')>
                             Inactive
                        </option>
                     </select>
                    </div>

                
                <div class="col-6 col-lg-1">
                    <button type="submit" class="btn btn-outline-secondary student-filter-reset">
                          Filter
                         </button>
                </div>

                <div class="col-6 col-lg-2">
                    <a href="{{ route('admin.students.index') }}"
                       class="btn btn-student-reset w-100">
                        <i class="bi bi-arrow-counterclockwise me-1"></i>
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

    {{-- Student table --}}

{{-- Student table --}}
<div class="card shadow-sm border-0 student-records-card mb-4">

    {{-- Student Records toolbar --}}
    <div class="card-header student-records-header">
        <div>
            <h2 class="student-records-title">Student Records</h2>
            <p class="student-records-subtitle mb-0">
                View and manage registered students
            </p>
        </div>

        <div class="student-records-actions">
            <a href="{{ route('admin.students.export', request()->query()) }}"
               class="btn btn-student-export btn-sm">
                <i class="bi bi-filetype-csv me-1"></i>
                Export CSV
            </a>

            <button type="button"
                    onclick="window.print()"
                    class="btn btn-student-print btn-sm">
                <i class="bi bi-printer me-1"></i>
                Print
            </button>
        </div>
    </div>

    {{-- Table body --}}
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 student-records-table">

                <thead>
                    <tr>
                        <th>Admission No.</th>
                        <th>Student Name</th>
                        <th>Stream</th>
                        <th>Grade</th>
                        <th>Gender</th>
                        <th>Status</th>
                        <th class="text-end no-print">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($students as $student)
                        <tr>
                            <td class="fw-semibold">
                                {{ $student->admission_number }}
                            </td>

                            <td>{{ $student->full_name }}</td>

                           {{-- Student Stream --}}
<td>
    @if ($student->stream)
        <span class="badge text-bg-info">
            {{ $student->stream }}
        </span>
    @else
        <span class="text-secondary">Not assigned</span>
    @endif
</td>

{{-- Student Grade --}}
<td>
    @if ($student->grade)
        Grade {{ $student->grade }}
    @else
        <span class="text-secondary">Not assigned</span>
    @endif
</td>

                            <td>{{ $student->gender ?: '—' }}</td>

                            <td>
                                @if ($student->is_active)
                                    <span class="badge text-bg-success">Active</span>
                                @else
                                    <span class="badge text-bg-secondary">Inactive</span>
                                @endif
                            </td>

                            <td class="text-end text-nowrap no-print">
                                <a href="{{ route('admin.students.show', $student) }}"
                                   class="btn btn-sm btn-outline-info"
                                   title="View student"
                                   aria-label="View student">
                                    <i class="bi bi-eye"></i>
                                </a>

                                <a href="{{ route('admin.students.edit', $student) }}"
                                   class="btn btn-sm btn-outline-primary"
                                   title="Edit student"
                                   aria-label="Edit student">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                <form method="POST"
                                      action="{{ route('admin.students.destroy', $student) }}"
                                      class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to delete this student? This action cannot be undone.');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-sm btn-outline-danger"
                                            title="Delete student"
                                            aria-label="Delete student">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <i class="bi bi-people fs-2 text-secondary"></i>
                                <p class="mt-2 mb-1">No students found.</p>
                                <span class="text-secondary">
                                    Try changing your search or filters, or register a student.
                                </span>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>
    </div>

    {{-- Pagination --}}
    <div class="card-footer student-records-footer d-flex flex-wrap justify-content-between align-items-center gap-3">
        <small class="text-secondary">
            Showing {{ $students->firstItem() ?? 0 }}
            to {{ $students->lastItem() ?? 0 }}
            of {{ $students->total() }} students
        </small>

       {{ $students->links('pagination::bootstrap-5') }}
    </div>

</div>

<style>
    @media print {
        .no-print,
        nav,
        aside,
        .btn,
        form,
        .card-footer {
            display: none !important;
        }

        .table-responsive {
            overflow: visible !important;
        }

        .table {
            width: 100% !important;
            font-size: 10pt;
        }

        body {
            background: #fff !important;
        }

        .card {
            border: 0 !important;
            box-shadow: none !important;
        }
    }
    /* Student statistics cards */
.student-statistics .student-stat-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    min-height: 135px;
    padding: 22px;
    background: #ffffff !important;
    color: #1f2937 !important;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}

.student-statistics .student-stat-content {
    min-width: 0;
}

.student-statistics .student-stat-label {
    margin: 0 0 8px;
    color: #64748b !important;
    font-size: 14px;
    font-weight: 500;
}

.student-statistics .student-stat-value {
    margin: 0 0 6px;
    color: #111827 !important;
    font-size: 28px;
    font-weight: 700;
    line-height: 1.2;
}

.student-statistics .student-stat-content small {
    color: #94a3b8 !important;
    font-size: 12px;
}

.student-statistics .student-stat-icon {
    display: flex;
    flex-shrink: 0;
    align-items: center;
    justify-content: center;
    width: 48px;
    height: 48px;
    border-radius: 12px;
    font-size: 23px;
}

.student-statistics .student-stat-icon-blue {
    color: #2563eb;
    background: #eff6ff;
}

.student-statistics .student-stat-icon-green {
    color: #15803d;
    background: #f0fdf4;
}

.student-statistics .student-stat-icon-purple {
    color: #7c3aed;
    background: #f5f3ff;
}

@media (max-width: 575.98px) {
    .student-statistics .student-stat-card {
        min-height: 115px;
        padding: 16px;
    }
}

.btn-add-student {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 44px;
    padding: 10px 18px;
    border: 1px solid #2563eb;
    border-radius: 8px;
    background: #2563eb;
    color: #ffffff !important;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    box-shadow: 0 2px 4px rgba(37, 99, 235, 0.15);
    transition: background-color 0.2s ease, box-shadow 0.2s ease;
}

.btn-add-student:hover {
    background: #1d4ed8;
    border-color: #1d4ed8;
    color: #ffffff !important;
    box-shadow: 0 4px 10px rgba(37, 99, 235, 0.2);
}

.btn-add-student:focus-visible {
    outline: 3px solid rgba(37, 99, 235, 0.3);
    outline-offset: 3px;
}
/* Student search and filters */
.student-filter-card,
.student-records-card {
    overflow: hidden;
    background: #ffffff;
    border: 1px solid #e5e7eb !important;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.035) !important;
}

.student-filter-label {
    display: block;
    margin-bottom: 8px;
    color: #374151;
    font-size: 13px;
    font-weight: 600;
}

.student-filter-card .form-control,
.student-filter-card .form-select,
.student-search-group .input-group-text {
    min-height: 43px;
    border-color: #dbe1ea;
    background-color: #ffffff;
    color: #1f2937;
    font-size: 13px;
    box-shadow: none;
}

.student-search-group .input-group-text {
    color: #64748b;
    background: #f8fafc;
}

.student-filter-card .form-control:focus,
.student-filter-card .form-select:focus {
    border-color: #93b4fd;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.09);
}

.student-filter-card .form-control::placeholder {
    color: #9ca3af;
}

.btn-student-filter,
.btn-student-reset {
    display: inline-flex;
    min-height: 43px;
    align-items: center;
    justify-content: center;
    gap: 5px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
    transition: background-color 0.2s ease, border-color 0.2s ease;
}

.btn-student-filter {
    border: 1px solid #2563eb;
    background: #2563eb;
    color: #ffffff !important;
}

.btn-student-filter:hover {
    border-color: #1d4ed8;
    background: #1d4ed8;
}

.btn-student-reset {
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #4b5563 !important;
}

.btn-student-reset:hover {
    border-color: #9ca3af;
    background: #f9fafb;
}

/* Student records header */
.student-records-header {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    padding: 20px 22px;
    background: #ffffff !important;
    border-bottom: 1px solid #e5e7eb;
}

.student-records-title {
    margin: 0 0 5px;
    color: #111827;
    font-size: 17px;
    font-weight: 700;
}

.student-records-subtitle {
    color: #6b7280;
    font-size: 12px;
}

.student-records-actions {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    gap: 8px;
}

.btn-student-export,
.btn-student-print {
    display: inline-flex;
    min-height: 36px;
    align-items: center;
    justify-content: center;
    gap: 5px;
    padding: 8px 12px;
    border-radius: 7px;
    font-size: 12px;
    font-weight: 600;
    text-decoration: none;
}

.btn-student-export {
    border: 1px solid #15803d;
    background: #15803d;
    color: #ffffff !important;
}

.btn-student-export:hover {
    border-color: #166534;
    background: #166534;
}

.btn-student-print {
    border: 1px solid #d1d5db;
    background: #ffffff;
    color: #374151 !important;
}

.btn-student-print:hover {
    background: #f9fafb;
    border-color: #9ca3af;
}

/* Student table */
.student-records-table {
    min-width: 850px;
}

.student-records-table thead th {
    padding: 14px 16px;
    background: #f8fafc;
    color: #64748b;
    border-bottom: 1px solid #e5e7eb;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    white-space: nowrap;
}

.student-records-table tbody td {
    padding: 15px 16px;
    color: #374151;
    border-bottom: 1px solid #f1f5f9;
    font-size: 13px;
}

.student-records-table tbody tr:hover td {
    background: #f8fafc;
}

.student-records-table tbody tr:last-child td {
    border-bottom: 0;
}

.student-records-table .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 32px;
    height: 32px;
    padding: 0;
    border-radius: 6px;
}

.student-records-table .badge {
    padding: 6px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 600;
}

.student-records-footer {
    padding: 16px 22px;
    background: #ffffff;
    border-top: 1px solid #e5e7eb;
}

/* Responsive layout */
@media (max-width: 767.98px) {
    .student-records-header {
        align-items: flex-start;
        padding: 16px;
    }

    .student-records-actions {
        width: 100%;
    }

    .student-records-actions .btn {
        flex: 1;
    }

    .student-records-footer {
        padding: 14px 16px;
    }
}
.student-records-card .card-body,
.student-records-card .table-responsive {
    display: block;
    visibility: visible;
}

.student-records-card .student-records-table {
    display: table;
    width: 100%;
    min-width: 850px;
    margin-bottom: 0;
}

.student-records-card .student-records-table thead {
    display: table-header-group;
}

.student-records-card .student-records-table tbody {
    display: table-row-group;
}

.student-records-card .student-records-table tr {
    display: table-row;
}

.student-records-card .student-records-table th,
.student-records-card .student-records-table td {
    display: table-cell;
}

.student-records-card .student-records-table thead th {
    background: #f8fafc;
    color: #475569;
    padding: 14px 16px;
    white-space: nowrap;
}
.student-statistics .student-stat-card {
    display: flex;
    align-items: center;
    min-height: 125px;
    padding: 24px;
    background: #ffffff !important;
    color: #1f2937 !important;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}
/* Search input with icon inside */
.student-search-wrapper {
    position: relative;
    width: 100%;
}

.student-search-icon {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #6b7280;
    font-size: 15px;
    pointer-events: none;
    z-index: 2;
}

.student-search-input {
    width: 100%;
    min-height: 42px;
    padding-left: 40px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background: #fff;
    color: #1f2937;
    box-shadow: none;
}

.student-search-input:focus {
    border-color: #9ca3af;
    box-shadow: 0 0 0 3px rgba(107, 114, 128, 0.12);
    outline: none;
}
/* Consistent filled status badges */
.student-status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 85px;
    padding: 7px 14px;
    border: 1px solid transparent;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.2;
    white-space: nowrap;
}

.student-status-active {
    background: #e8f5ec;
    color: #218344;
    border-color: #ccebd5;
}

.student-status-inactive {
    background: #fcebea;
    color: #b42318;
    border-color: #f5c6c2;
}
.student-filter-reset {
    min-height: 42px;
    padding: 8px 22px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background-color: #821b1b;
    color: #000308;
    font-size: 14px;
    font-weight: 500;
    transition: background-color 0.2s ease;
}

.student-filter-reset:hover {
    background-color: #215acb;
    border-color: #9ca3af;
    color: #111827;
}
</style>
@endsection