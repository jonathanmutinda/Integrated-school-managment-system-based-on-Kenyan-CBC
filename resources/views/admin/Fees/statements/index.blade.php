
@extends('layouts.adminlte')

@section('title', 'Student Fee Statements')

@section('content')

<style>
    .admin-statements {
        color: #334155;
        padding-bottom: 25px;
    }

    .admin-statements .page-heading {
        margin-bottom: 24px;
    }

    .admin-statements .page-heading h3 {
        font-size: 23px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 6px;
    }

    .admin-statements .page-heading p {
        color: #64748b;
        margin: 0;
        font-size: 14px;
    }

    .admin-statements .statement-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        margin-bottom: 22px;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        overflow: hidden;
    }

    .admin-statements .statement-card-body {
        padding: 22px;
    }

    .admin-statements .statement-card-header {
        padding: 17px 22px;
        border-bottom: 1px solid #e2e8f0;
        background: #fff;
    }

    .admin-statements .statement-card-header h5 {
        font-size: 16px;
        font-weight: 700;
        color: #1e293b;
        margin: 0;
    }

    .admin-statements .form-label {
        display: block;
        font-size: 13px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 8px;
    }

    .admin-statements .form-control,
    .admin-statements .form-select {
        width: 100%;
        min-height: 43px;
        border: 1px solid #cbd5e1;
        border-radius: 7px;
        padding: 9px 12px;
        background: #fff;
        color: #334155;
        font-size: 14px;
        box-shadow: none;
    }

    .admin-statements .form-control:focus,
    .admin-statements .form-select:focus {
        border-color: #3b82f6;
        outline: 0;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    .admin-statements .filter-grid {
        display: grid;
        grid-template-columns: minmax(220px, 1.5fr) minmax(150px, .8fr) auto;
        gap: 16px;
        align-items: end;
    }

    .admin-statements .filter-actions {
        display: flex;
        gap: 9px;
        flex-wrap: wrap;
    }

    .admin-statements .btn-admin {
        min-height: 42px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        padding: 9px 16px;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
    }

    .admin-statements .btn-search {
        background: #2563eb;
        color: #fff;
    }

    .admin-statements .btn-search:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .admin-statements .btn-reset {
        background: #fff;
        border-color: #cbd5e1;
        color: #475569;
    }

    .admin-statements .btn-reset:hover {
        background: #f8fafc;
        color: #1e293b;
    }

    .admin-statements .table-responsive {
        width: 100%;
        overflow-x: auto;
    }

    .admin-statements table {
        width: 100%;
        border-collapse: collapse;
        margin: 0;
    }

    .admin-statements thead th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        padding: 14px 16px;
        border-bottom: 1px solid #e2e8f0;
        white-space: nowrap;
    }

    .admin-statements tbody td {
        padding: 15px 16px;
        border-bottom: 1px solid #f1f5f9;
        font-size: 13px;
        color: #475569;
        vertical-align: middle;
    }

    .admin-statements tbody tr:hover {
        background: #f8fafc;
    }

    .admin-statements .admission-number {
        font-weight: 700;
        color: #1e293b;
    }

    .admin-statements .status-badge {
        display: inline-block;
        padding: 6px 10px;
        border-radius: 20px;
        font-size: 11px;
        font-weight: 700;
        white-space: nowrap;
    }

    .admin-statements .status-assigned {
        color: #15803d;
        background: #dcfce7;
    }

    .admin-statements .status-unassigned {
        color: #64748b;
        background: #f1f5f9;
    }

    .admin-statements .btn-view {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 8px 12px;
        border-radius: 6px;
        background: #2563eb;
        color: #fff;
        font-size: 12px;
        font-weight: 600;
        text-decoration: none;
        white-space: nowrap;
    }

    .admin-statements .btn-view:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .admin-statements .empty-state {
        text-align: center;
        padding: 55px 20px;
    }

    .admin-statements .empty-state .empty-icon {
        font-size: 38px;
        color: #94a3b8;
        margin-bottom: 12px;
    }

    .admin-statements .empty-state h5 {
        color: #1e293b;
        font-weight: 700;
        font-size: 16px;
    }

    .admin-statements .empty-state p {
        color: #64748b;
        font-size: 13px;
        margin: 0;
    }

    .admin-statements .pagination {
        display: flex;
        flex-wrap: wrap;
        gap: 5px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .admin-statements .pagination a,
    .admin-statements .pagination span {
        display: inline-block;
        padding: 7px 11px;
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        color: #475569;
        text-decoration: none;
        font-size: 12px;
    }

    .admin-statements .pagination .active span {
        background: #2563eb;
        border-color: #2563eb;
        color: #fff;
    }

    @media (max-width: 768px) {
        .admin-statements .filter-grid {
            grid-template-columns: 1fr;
        }

        .admin-statements .filter-actions {
            width: 100%;
        }

        .admin-statements .btn-admin {
            flex: 1;
        }

        .admin-statements .statement-card-body {
            padding: 16px;
        }
    }
</style>

<div class="admin-statements">

    <div class="page-heading">
        <h3>Student Fee Statements</h3>
        <p>Search learners and view their financial statements.</p>
    </div>

    {{-- Search and filters --}}
    <div class="statement-card">
        <div class="statement-card-body">

            <form method="GET" action="{{ route('admin.fees.statements') }}">

                <div class="filter-grid">

                    <div>
                        <label class="form-label">Search Learner</label>
                        <input
                            type="search"
                            name="search"
                            class="form-control"
                            value="{{ request('search') }}"
                            placeholder="Admission number or learner name"
                        >
                    </div>

                    <div>
                        <label class="form-label">Grade</label>
                        <select name="grade" class="form-select">
                            <option value="">All Grades</option>

                            @foreach($grades as $grade)
                                <option
                                    value="{{ $grade }}"
                                    @selected(request('grade') == $grade)
                                >
                                    {{ $grade }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="filter-actions">
                        <button type="submit" class="btn-admin btn-search">
                            <i class="bi bi-search"></i>
                            Search
                        </button>

                        <a
                            href="{{ route('admin.fees.statements') }}"
                            class="btn-admin btn-reset"
                        >
                            Reset
                        </a>
                    </div>

                </div>

            </form>

        </div>
    </div>

    {{-- Learner accounts --}}
    <div class="statement-card">

        <div class="statement-card-header">
            <h5>Learner Accounts</h5>
        </div>

        <div class="statement-card-body">

            @if($students->count())

                <div class="table-responsive">

                    <table>

                        <thead>
                            <tr>
                                <th>Admission Number</th>
                                <th>Learner Name</th>
                                <th>Grade</th>
                                <th>Stream</th>
                                <th>Status</th>
                                <th style="text-align: right;">Action</th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($students as $student)

                                <tr>

                                    <td class="admission-number">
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
                                            <span class="status-badge status-assigned">
                                                Fee Assigned
                                            </span>
                                        @else
                                            <span class="status-badge status-unassigned">
                                                No Assignment
                                            </span>
                                        @endif
                                    </td>

                                    <td style="text-align: right;">
                                        <a
                                            href="{{ route('admin.fees.statements.show', $student->id) }}"
                                            class="btn-view"
                                        >
                                            <i class="bi bi-file-earmark-text"></i>
                                            View Statement
                                        </a>
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div style="margin-top: 20px;">
                    {{ $students->links() }}
                </div>

            @else

                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="bi bi-search"></i>
                    </div>

                    <h5>No Learners Found</h5>

                    <p>
                        Try another name or admission number.
                    </p>
                </div>

            @endif

        </div>

    </div>

</div>

@endsection
