
@extends('layouts.adminlte')

@section('title', 'School Users')

@section('content')

<style>
    .school-users-page {
        padding: 24px 0;
        background: transparent !important;
    }

    /* Page heading */
    .school-users-page .page-title {
        font-size: 25px;
        font-weight: 700;
        color: #1f2937;
    }

    .school-users-page .page-subtitle {
        color: #6b7280;
        font-size: 14px;
    }

    /* Add user button */
    .school-users-page .add-user-btn {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 11px 19px;
        background: #2563eb;
        border: 1px solid #2563eb;
        border-radius: 8px;
        color: #fff;
        font-weight: 600;
        text-decoration: none;
        transition: .2s ease;
    }

    .school-users-page .add-user-btn:hover {
        background: #1d4ed8;
        color: #fff;
    }

    /* Statistics cards */
    .school-users-page .stats-row {
        display: flex;
        flex-wrap: wrap;
        row-gap: 20px;
    }

    .school-users-page .stat-column {
        padding-left: 12px;
        padding-right: 12px;
    }

    .school-users-page .stat-card {
        background: #fff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 12px;
        box-shadow: none !important;
        height: 100%;
        margin: 0;
    }

    .school-users-page .stat-card .card-body {
        padding: 23px;
    }

    .school-users-page .stat-label {
        color: #4b5563;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 10px;
    }

    .school-users-page .stat-number {
        color: #1f2937;
        font-size: 29px;
        font-weight: 700;
        margin: 0;
    }

    .school-users-page .stat-number.active {
        color: #198754;
    }

    .school-users-page .stat-number.inactive {
        color: #dc3545;
    }

    /* Search and filter card */
    .school-users-page .filter-card {
        background: #fff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 12px;
        box-shadow: none !important;
    }

    .school-users-page .filter-card .card-body {
        padding: 22px;
    }

    .school-users-page .form-label {
        display: block;
        color: #1f2937 !important;
        font-size: 14px;
        font-weight: 700 !important;
        margin-bottom: 9px;
    }

    .school-users-page .form-control,
    .school-users-page .form-select {
        min-height: 45px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background-color: #fff !important;
        color: #374151;
        box-shadow: none !important;
        font-size: 14px;
    }

    .school-users-page .form-control:focus,
    .school-users-page .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12) !important;
    }

    .school-users-page .filter-btn {
        min-height: 45px;
        background: #2563eb;
        border: 1px solid #2563eb;
        border-radius: 8px;
        color: #fff;
        font-weight: 600;
    }

    .school-users-page .filter-btn:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .school-users-page .reset-btn {
        min-height: 45px;
        min-width: 45px;
        border-radius: 8px;
    }

    /* Staff accounts table */
    .school-users-page .table-card {
        background: #fff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 12px;
        box-shadow: none !important;
        overflow: hidden;
    }

    .school-users-page .table-card .card-header,
    .school-users-page .table-card .card-footer {
        background: #fff !important;
        color: #1f2937 !important;
        border-color: #e5e7eb;
        padding: 18px 21px;
    }

    .school-users-page .table-card .card-header h5 {
        color: #1f2937;
        font-size: 16px;
        font-weight: 700 !important;
        margin: 0;
    }

    .school-users-page .table {
        margin-bottom: 0;
        background: #fff !important;
    }

    .school-users-page .table thead th {
        background: #f8fafc !important;
        color: #374151 !important;
        font-size: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .4px;
        padding: 16px;
        border-bottom: 1px solid #e5e7eb;
        white-space: nowrap;
    }

    .school-users-page .table tbody td {
        background: #fff !important;
        color: #475569;
        font-size: 14px;
        padding: 16px;
        border-color: #f1f5f9;
        vertical-align: middle;
    }

    .school-users-page .table tbody tr:hover td {
        background: #f8fafc !important;
    }

    /* Action buttons */
    .school-users-page .action-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 35px;
        height: 35px;
        border-radius: 7px;
        margin-left: 3px;
        text-decoration: none;
        cursor: pointer;
    }

    .school-users-page .edit-btn {
        color: #2563eb;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
    }

    .school-users-page .edit-btn:hover {
        color: #fff;
        background: #2563eb;
    }

    .school-users-page .status-btn {
        color: #b45309;
        background: #fffbeb;
        border: 1px solid #fde68a;
    }

    .school-users-page .status-btn:hover {
        color: #fff;
        background: #d97706;
    }

    .school-users-page .delete-btn {
        color: #dc2626;
        background: #fef2f2;
        border: 1px solid #fecaca;
    }

    .school-users-page .delete-btn:hover {
        color: #fff;
        background: #dc2626;
    }

    /* Empty table state - no black background */
    .school-users-page .empty-users {
        background: #fff !important;
        color: #374151 !important;
        padding: 48px 20px !important;
        border: none !important;
    }

    .school-users-page .empty-users p {
        color: #374151 !important;
        font-weight: 600;
    }

    .school-users-page .empty-users .empty-icon {
        color: #9ca3af;
        font-size: 38px;
    }

    .school-users-page .empty-users a {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        margin-top: 10px;
        padding: 10px 17px;
        background: #2563eb;
        color: #fff !important;
        border-radius: 8px;
        text-decoration: none;
        font-size: 14px;
        font-weight: 600;
    }

    .school-users-page .empty-users a:hover {
        background: #1d4ed8;
    }

    /* Remove unwanted shadows and dark backgrounds */
    .school-users-page .card,
    .school-users-page .card-header,
    .school-users-page .card-body,
    .school-users-page .card-footer {
        box-shadow: none !important;
    }

    .school-users-page .card,
    .school-users-page .card-body,
    .school-users-page .card-header,
    .school-users-page .card-footer {
        background-color: #fff;
    }

    @media(max-width: 767px) {
        .school-users-page .page-header {
            flex-direction: column;
            align-items: flex-start !important;
            gap: 16px;
        }

        .school-users-page .add-user-btn {
            width: 100%;
            justify-content: center;
        }

        .school-users-page .stat-column {
            width: 100%;
        }
    }
</style>

<div class="container-fluid school-users-page">

    {{-- Page heading --}}
    <div class="d-flex justify-content-between align-items-center page-header mb-4">

        <div>
            <h2 class="page-title mb-1">School Users</h2>

            <p class="page-subtitle mb-0">
                Manage staff accounts, roles and access.
            </p>
        </div>

        <a href="{{ route('admin.users.create') }}" class="add-user-btn">
            <i class="bi bi-person-plus"></i>
            Add New User
        </a>

    </div>

    {{-- Success message --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}

            <button type="button"
                    class="btn-close"
                    data-bs-dismiss="alert">
            </button>
        </div>
    @endif

    {{-- Validation errors --}}
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Statistics --}}
    <div class="row stats-row mb-4">

        <div class="col-md-4 stat-column">
            <div class="card stat-card">
                <div class="card-body">
                    <p class="stat-label">Total Users</p>
                    <h3 class="stat-number">{{ $totalUsers }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 stat-column">
            <div class="card stat-card">
                <div class="card-body">
                    <p class="stat-label">Active Users</p>
                    <h3 class="stat-number active">{{ $activeUsers }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 stat-column">
            <div class="card stat-card">
                <div class="card-body">
                    <p class="stat-label">Inactive Users</p>
                    <h3 class="stat-number inactive">{{ $inactiveUsers }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Search and filters --}}
    <div class="card filter-card mb-4">

        <div class="card-body">

            <form method="GET" action="{{ route('admin.users.index') }}">

                <div class="row g-3 align-items-end">

                    <div class="col-lg-5 col-md-6">
                        <label class="form-label">Search Users</label>

                        <input
                            type="text"
                            name="search"
                            class="form-control"
                            placeholder="Enter name or email address..."
                            value="{{ request('search') }}"
                        >
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <label class="form-label">Role</label>

                        <select name="role" class="form-select">
                            <option value="">All Roles</option>

                            <option value="accountant"
                                @selected(request('role') === 'accountant')>
                                Accountant
                            </option>

                            <option value="librarian"
                                @selected(request('role') === 'librarian')>
                                Librarian
                            </option>

                            <option value="receptionist"
                                @selected(request('role') === 'receptionist')>
                                Receptionist
                            </option>

                            <option value="staff"
                                @selected(request('role') === 'staff')>
                                Other Staff
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6">
                        <label class="form-label">Status</label>

                        <select name="status" class="form-select">
                            <option value="">All Status</option>

                            <option value="active"
                                @selected(request('status') === 'active')>
                                Active
                            </option>

                            <option value="inactive"
                                @selected(request('status') === 'inactive')>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-lg-2 col-md-6 d-flex gap-2">

                        <button type="submit"
                                class="btn filter-btn flex-grow-1">
                            <i class="bi bi-search me-1"></i>
                            Filter
                        </button>

                        <a href="{{ route('admin.users.index') }}"
                           class="btn btn-outline-secondary reset-btn"
                           title="Reset filters">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>

                    </div>

                </div>

            </form>

        </div>

    </div>

    {{-- Staff accounts table --}}
    <div class="card table-card">

        <div class="card-header">
            <h5>Staff Accounts</h5>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Created</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($users as $user)

                        <tr>

                            <td>
                                {{ $users->firstItem() + $loop->index }}
                            </td>

                            <td>
                                <strong>{{ $user->name }}</strong>
                            </td>

                            <td>{{ $user->email }}</td>

                            <td>
                                <span class="badge bg-info text-dark">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td>
                                @if($user->is_active)
                                    <span class="badge bg-success">
                                        Active
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        Inactive
                                    </span>
                                @endif
                            </td>

                            <td>
                                {{ $user->created_at?->format('d M Y') }}
                            </td>

                            <td class="text-end text-nowrap">

                                {{-- Edit --}}
                                <a href="{{ route('admin.users.edit', $user) }}"
                                   class="action-btn edit-btn"
                                   title="Edit user">
                                    <i class="bi bi-pencil"></i>
                                </a>

                                @if($user->id !== auth()->id())

                                    {{-- Activate / Deactivate --}}
                                    <form method="POST"
                                          action="{{ route('admin.users.status', $user) }}"
                                          class="d-inline">

                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="action-btn status-btn"
                                                title="Activate or deactivate">
                                            <i class="bi bi-power"></i>
                                        </button>

                                    </form>

                                    {{-- Delete --}}
                                    <form method="POST"
                                          action="{{ route('admin.users.destroy', $user) }}"
                                          class="d-inline"
                                          onsubmit="return confirm('Are you sure you want to delete this account?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="action-btn delete-btn"
                                                title="Delete user">
                                            <i class="bi bi-trash"></i>
                                        </button>

                                    </form>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="7" class="empty-users text-center">

                                <i class="bi bi-people empty-icon"></i>

                                <p class="mt-3 mb-1">
                                    No staff users found.
                                </p>

                                <a href="{{ route('admin.users.create') }}">
                                    <i class="bi bi-person-plus"></i>
                                    Add your first staff user
                                </a>

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="card-footer">
            {{ $users->links() }}
        </div>

    </div>

</div>

@endsection
