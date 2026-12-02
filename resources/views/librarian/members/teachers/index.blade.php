
@extends('layouts.adminlte')

@section('title', 'Teacher Members')
@section('page_title', 'Teacher Members')
@section('page_subtitle', 'View existing teachers available as library members.')

@section('content')
<div class="librarian-teacher-members-page">

    <style>
        .librarian-teacher-members-page {
            color: #334155;
        }

        .librarian-teacher-members-page .members-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .librarian-teacher-members-page .form-label {
            color: #334155 !important;
            font-weight: 600;
        }

        .librarian-teacher-members-page .text-muted {
            color: #64748b !important;
        }

        .librarian-teacher-members-page .form-control,
        .librarian-teacher-members-page .form-select {
            min-height: 42px;
            border: 1px solid #cbd5e1;
            border-radius: 7px;
            color: #334155;
        }

        .librarian-teacher-members-page .table {
            background: #fff !important;
            --bs-table-bg: #fff;
            --bs-table-color: #334155;
            --bs-table-hover-bg: #f8fafc;
            --bs-table-hover-color: #334155;
        }

        .librarian-teacher-members-page .table thead th {
            background: #f1f5f9 !important;
            color: #334155 !important;
            font-size: 13px;
            font-weight: 700;
            padding: 14px 12px;
            text-transform: uppercase;
            white-space: nowrap;
        }

        .librarian-teacher-members-page .table tbody tr,
        .librarian-teacher-members-page .table tbody td {
            background-color: #fff !important;
            color: #334155 !important;
        }

        .librarian-teacher-members-page .table tbody tr:hover td {
            background-color: #f8fafc !important;
        }

        .librarian-teacher-members-page .table tbody td {
            font-size: 15px !important;
            line-height: 1.6;
            padding: 15px 12px !important;
            vertical-align: middle;
        }

        .librarian-teacher-members-page .status-badge {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: 600;
        }

        .librarian-teacher-members-page .status-active {
            color: #166534;
            background: #dcfce7;
        }

        .librarian-teacher-members-page .status-inactive {
            color: #991b1b;
            background: #fee2e2;
        }

        .librarian-teacher-members-page .btn-search {
            background: #2563eb;
            color: #fff;
            border: 1px solid #2563eb;
        }

        .librarian-teacher-members-page .btn-search:hover {
            background: #1d4ed8;
            color: #fff;
        }

        .librarian-teacher-members-page .pagination {
            margin-bottom: 0;
            gap: 4px;
        }

        .librarian-teacher-members-page .pagination .page-link {
            font-size: 14px;
            padding: 8px 13px;
            color: #2563eb;
        }

        .librarian-teacher-members-page .pagination .active .page-link {
            background: #2563eb;
            border-color: #2563eb;
            color: #fff;
        }
    </style>

    {{-- Search and filter --}}
    <div class="members-card p-3 mb-4">
        <form method="GET"
              action="{{ route('librarian.members.teachers.index') }}">

            <div class="row g-3 align-items-end">

                <div class="col-md-6">
                    <label for="search" class="form-label">
                        Search Teachers
                    </label>

                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Employee number or teacher name"
                    >
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">
                        Employment Status
                    </label>

                    <select name="status" id="status" class="form-select">
                        <option value="">All Teachers</option>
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

                    <a href="{{ route('librarian.members.teachers.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>

    {{-- Teachers table --}}
    <div class="members-card">

        <div class="p-3 border-bottom">
            <h5 class="mb-1 fw-semibold">Registered Teachers</h5>
            <small class="text-muted">
                Existing teachers in your school
            </small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead>
                    <tr>
                        <th>Employee No.</th>
                        <th>Teacher Name</th>
                        <th>Specialization</th>
                        <th>Assigned Class</th>
                        <th>Gender</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td class="fw-semibold">
                                {{ $teacher->employee_number ?: '—' }}
                            </td>

                            <td>
                                {{ $teacher->user?->name ?? 'Name unavailable' }}
                            </td>

                            <td>
                                {{ $teacher->specialization ?: '—' }}
                            </td>

                            <td>
                                {{ $teacher->assigned_class ?: 'Not assigned' }}
                            </td>

                            <td>
                                {{ $teacher->gender ?: '—' }}
                            </td>

                            <td>
                                @if($teacher->employment_status === 'active')
                                    <span class="status-badge status-active">
                                        Active
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        {{ ucfirst($teacher->employment_status ?? 'Inactive') }}
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="bi bi-people fs-2 text-muted"></i>

                                <p class="mt-2 mb-1 fw-semibold">
                                    No teachers found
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

        @if($teachers->total() > 0)
            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 p-3">

                <small class="text-muted" style="font-size: 14px;">
                    Showing {{ $teachers->firstItem() }}
                    to {{ $teachers->lastItem() }}
                    of {{ $teachers->total() }} teachers
                </small>

                {{ $teachers->links('pagination::bootstrap-5') }}

            </div>
        @endif

    </div>

</div>
@endsection
