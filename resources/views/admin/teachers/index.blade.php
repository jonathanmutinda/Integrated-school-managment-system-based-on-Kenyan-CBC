
@extends('layouts.adminlte')

@section('content')
<div class="teachers-page">

    {{-- Breadcrumb --}}
    <div class="teacher-breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <span>›</span>
        <span>Teachers</span>
    </div>

    {{-- Page heading --}}
    <div class="teacher-heading">
        <div>
            <div class="teacher-eyebrow">SCHOOL ADMINISTRATION</div>
            <h1>Teachers</h1>
            <p>Manage teaching staff, class allocation and employment details.</p>
        </div>

        <a href="{{ route('admin.teachers.create') }}" class="btn-add-teacher">
            <span>+</span> Add Teacher
        </a>
    </div>

    {{-- Flash message --}}
    @if(session('success'))
        <div class="teacher-alert success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="teacher-alert error">
            Please check the form for errors.
        </div>
    @endif

    {{-- Summary cards --}}
    <div class="teacher-stats">
        <div class="teacher-stat-card">
            <div class="teacher-stat-label">Total Teachers</div>
            <div class="teacher-stat-value">{{ $totalTeachers }}</div>
            <div class="teacher-stat-note">All registered teaching staff</div>
        </div>

        <div class="teacher-stat-card">
            <div class="teacher-stat-label">Active Teachers</div>
            <div class="teacher-stat-value">{{ $activeTeachers }}</div>
            <div class="teacher-stat-note">Currently active</div>
        </div>

        <div class="teacher-stat-card">
            <div class="teacher-stat-label">Inactive Teachers</div>
            <div class="teacher-stat-value">{{ $inactiveTeachers }}</div>
            <div class="teacher-stat-note">Currently inactive</div>
        </div>
    </div>

    {{-- Search and filters --}}
    <div class="teacher-toolbar">
        <form method="GET"
              action="{{ route('admin.teachers.index') }}"
              class="teacher-filters">

            <div class="teacher-search">
                <span class="search-symbol">⌕</span>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search teacher..."
                    aria-label="Search teacher"
                >
            </div>

            <select name="status" class="teacher-status-filter"
                    aria-label="Filter by teacher status">
                <option value="">All statuses</option>
                <option value="active" @selected(request('status') === 'active')>
                    Active
                </option>
                <option value="onleave" @selected(request('status') === 'onleave')>
                    On Leave
                </option>
                <option value="inactive" @selected(request('status') === 'inactive')>
                    Inactive
                </option>
            </select>

            <button type="submit" class="teacher-btn teacher-btn-dark">
                Filter
            </button>

            <a href="{{ route('admin.teachers.index') }}"
               class="teacher-btn teacher-btn-light">
                Reset
            </a>
        </form>

        <div class="teacher-export-actions">
            @if(\Illuminate\Support\Facades\Route::has('admin.teachers.export'))
                <a href="{{ route('admin.teachers.export', request()->query()) }}"
                   class="teacher-btn teacher-btn-light">
                    Export CSV
                </a>
            @endif

            <button type="button"
                    onclick="window.print()"
                    class="teacher-btn teacher-btn-light">
                Print
            </button>
        </div>
    </div>

    {{-- Teachers table --}}
    <div class="teacher-table-card">
        <div class="teacher-table-scroll">
            <table class="teacher-table">
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="select-all-teachers"
                                   aria-label="Select all teachers">
                        </th>
                        <th>Staff No.</th>
                        <th>Teacher</th>
                        <th>Subject</th>
                        <th>Class / Grade</th>
                        <th>Phone</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($teachers as $teacher)
                        <tr>
                            <td>
                                <input type="checkbox"
                                       class="teacher-checkbox"
                                       value="{{ $teacher->id }}"
                                       aria-label="Select {{ $teacher->user?->name ?? 'teacher' }}">
                            </td>

                            <td class="teacher-staff-number">
                                {{ $teacher->employee_number }}
                            </td>

                            <td>
                                <div class="teacher-name">
                                    {{ $teacher->user?->name ?? 'Name unavailable' }}
                                </div>
                                <div class="teacher-email">
                                    {{ $teacher->user?->email ?? '' }}
                                </div>
                            </td>

                            <td>
                                @forelse($teacher->subjects as $subject)
                                    <span class="teacher-subject">
                                        {{ $subject->name }}
                                    </span>
                                @empty
                                    <span class="teacher-muted">Not assigned</span>
                                @endforelse
                            </td>

                            <td>
                                <span class="teacher-muted">Not assigned</span>
                            </td>

                            <td>{{ $teacher->phone ?: '—' }}</td>

                            <td>
                                @php
                                    $status = $teacher->employment_status ?? 'active';
                                @endphp

                                <span class="teacher-badge status-{{ $status }}">
                                    {{ $status === 'onleave' ? 'On Leave' : ucfirst($status) }}
                                </span>
                            </td>

                            <td>
                                <div class="teacher-row-actions">
                                    <a href="{{ route('admin.teachers.show', $teacher) }}"
                                       class="action-view">View</a>

                                    <a href="{{ route('admin.teachers.edit', $teacher) }}"
                                       class="action-edit">Edit</a>

                                    <button type="button"
                                            class="action-delete"
                                            onclick="openTeacherDeleteModal({{ $teacher->id }}, {{ Illuminate\Support\Js::from($teacher->user?->name ?? 'this teacher') }})">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="teacher-empty">
                                <strong>No teachers found</strong>
                                <p>Try changing your search or add a new teacher.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Table footer --}}
        <div class="teacher-table-footer">
            <div class="teacher-showing">
                Showing
                {{ $teachers->firstItem() ?? 0 }}–{{ $teachers->lastItem() ?? 0 }}
                of {{ $teachers->total() }}
            </div>

            <div class="teacher-pagination">
                {{ $teachers->links() }}
            </div>
        </div>
    </div>
</div>

{{-- Delete confirmation modal --}}
@include('admin.teachers.partials.delete-confirmation')

@endsection

@push('styles')
<style>
.teachers-page {
    color: #243247;
    padding: 8px 4px 28px;
    font-family: inherit;
}
.teacher-breadcrumb {
    display:flex; gap:10px; align-items:center;
    color:#7b8798; font-size:13px; margin-bottom:25px;
}
.teacher-breadcrumb a { color:#64748b; text-decoration:none; }
.teacher-breadcrumb a:hover { color:#2563eb; }
.teacher-heading {
    display:flex; justify-content:space-between; align-items:center;
    gap:18px; margin-bottom:25px;
}
.teacher-eyebrow {
    color:#64748b; font-size:11px; font-weight:700;
    letter-spacing:1.3px; margin-bottom:7px;
}
.teacher-heading h1 { font-size:27px; font-weight:700; margin:0 0 6px; }
.teacher-heading p { color:#7b8798; font-size:14px; margin:0; }
.btn-add-teacher {
    background:#2563eb; color:#fff; padding:11px 17px;
    border-radius:7px; display:inline-flex; gap:8px;
    align-items:center; text-decoration:none; font-weight:600;
    white-space:nowrap; border:1px solid #2563eb;
}
.btn-add-teacher:hover { background:#1d4ed8; color:#fff; }
.btn-add-teacher span { font-size:21px; line-height:16px; }
.teacher-stats {
    display:grid; grid-template-columns:repeat(3,minmax(0,1fr));
    gap:18px; margin-bottom:25px;
}
.teacher-stat-card {
    background:#fff; border:1px solid #e5eaf1; border-radius:10px;
    padding:21px 23px; box-shadow:0 2px 5px rgba(20,35,60,.025);
}
.teacher-stat-label { color:#64748b; font-size:13px; font-weight:500; }
.teacher-stat-value { font-size:29px; font-weight:700; margin:9px 0 5px; color:#172b4d; }
.teacher-stat-note { font-size:12px; color:#8a96a8; }
.teacher-toolbar {
    display:flex; justify-content:space-between; align-items:center;
    flex-wrap:wrap; gap:13px; margin-bottom:18px;
}
.teacher-filters,.teacher-export-actions {
    display:flex; flex-wrap:wrap; align-items:center; gap:9px;
}
.teacher-search {
    position:relative; min-width:240px;
}
.teacher-search input {
    width:100%; height:40px; border:1px solid #dce3ec;
    border-radius:7px; padding:9px 12px 9px 36px;
    background:#fff; outline:none; font-size:13px;
}
.teacher-search input:focus,.teacher-status-filter:focus {
    border-color:#7da7fa; box-shadow:0 0 0 3px rgba(37,99,235,.08);
}
.search-symbol {
    position:absolute; left:12px; top:7px; font-size:22px;
    line-height:22px; color:#8794a8;
}
.teacher-status-filter {
    height:40px; min-width:145px; border:1px solid #dce3ec;
    border-radius:7px; padding:0 11px; background:#fff;
    color:#42516a; font-size:13px;
}
.teacher-btn {
    min-height:39px; padding:9px 13px; border-radius:7px;
    display:inline-flex; justify-content:center; align-items:center;
    font-size:13px; font-weight:600; cursor:pointer;
    text-decoration:none; white-space:nowrap;
}
.teacher-btn-dark { background:#172b4d; border:1px solid #172b4d; color:#fff; }
.teacher-btn-dark:hover { background:#263e63; color:#fff; }
.teacher-btn-light { background:#fff; color:#475569; border:1px solid #dce3ec; }
.teacher-btn-light:hover { background:#f4f7fb; color:#172b4d; }
.teacher-table-card {
    background:#fff; border:1px solid #e5eaf1; border-radius:10px;
    overflow:hidden;
}
.teacher-table-scroll { overflow-x:auto; width:100%; }
.teacher-table {
    width: 100%;
    min-width: 1150px;
    border-collapse: separate;
    border-spacing: 0;
    font-size: 16px;
}
.teacher-table thead th {
    padding:15px 14px; text-align:left; white-space:nowrap;
    background:#f8fafc; color:#64748b; font-size:11px;
    text-transform:uppercase; letter-spacing:.45px;
    border-bottom:1px solid #e5eaf1; font-weight:700;
}
.teacher-table tbody td {
    padding:16px 14px; border-bottom:1px solid #edf1f6;
    vertical-align:middle; color:#475569;
}
.teacher-table tbody tr:last-child td { border-bottom:0; }
.teacher-table tbody tr:hover { background:#fbfdff; }
.teacher-table input[type="checkbox"] { width:15px; height:15px; cursor:pointer; }
.teacher-staff-number { font-weight:600; color:#34445d !important; }
.teacher-name { color:#243247; font-weight:600; margin-bottom:4px; }
.teacher-email { color:#8995a7; font-size:12px; }
.teacher-subject {
    display:inline-block; background:#eff6ff; color:#2458a6;
    border-radius:5px; padding:5px 8px; margin:2px 3px 2px 0;
    font-size:11px; white-space:nowrap;
}
.teacher-muted { color:#9aa4b2; font-size:12px; }
.teacher-badge {
    display:inline-block; padding:5px 9px; border-radius:20px;
    font-size:11px; font-weight:600; white-space:nowrap;
}
.status-active { color:#15803d; background:#dcfce7; }
.status-inactive { color:#64748b; background:#eef2f6; }
.status-onleave { color:#a16207; background:#fef3c7; }
.teacher-row-actions { display:flex; align-items:center; gap:10px; white-space:nowrap; }
.teacher-row-actions a,.teacher-row-actions button {
    padding:0; border:0; background:transparent; font-size:12px;
    font-weight:600; text-decoration:none; cursor:pointer;
}
.action-view { color:#2563eb; }
.action-edit { color:#475569; }
.action-delete { color:#dc2626; }
.teacher-empty { text-align:center !important; padding:45px 15px !important; }
.teacher-empty strong { color:#334155; font-size:14px; }
.teacher-empty p { color:#94a3b8; margin:7px 0 0; }
.teacher-table-footer {
    padding:16px 19px; display:flex; justify-content:space-between;
    align-items:center; gap:15px; flex-wrap:wrap;
    border-top:1px solid #e5eaf1;
}
.teacher-showing { color:#7b8798; font-size:12px; }
.teacher-pagination nav p { margin:0; }
.teacher-pagination nav div:first-child { display:none; }
.teacher-pagination nav div:last-child { display:flex; align-items:center; gap:5px; }
.teacher-pagination nav a,.teacher-pagination nav span span {
    display:inline-flex; align-items:center; justify-content:center;
    min-width:31px; height:31px; padding:0 9px; border-radius:6px;
    font-size:12px; text-decoration:none;
}
.teacher-pagination nav a { color:#475569; border:1px solid #e2e8f0; }
.teacher-pagination nav span[aria-current="page"] span {
    color:#fff; background:#2563eb; border:1px solid #2563eb;
}
.teacher-alert { padding:12px 15px; border-radius:7px; margin-bottom:18px; font-size:13px; }
.teacher-alert.success { background:#ecfdf5; color:#047857; border:1px solid #a7f3d0; }
.teacher-alert.error { background:#fef2f2; color:#b91c1c; border:1px solid #fecaca; }
.teacher-delete-modal[hidden] { display:none !important; }
.teacher-delete-modal {
    position:fixed; inset:0; z-index:2000; background:rgba(15,23,42,.48);
    display:flex; align-items:center; justify-content:center; padding:20px;
}
.teacher-delete-dialog {
    background:#fff; width:100%; max-width:420px; padding:25px;
    border-radius:12px; box-shadow:0 20px 60px rgba(0,0,0,.18);
}
.teacher-delete-dialog h3 { margin:0 0 10px; font-size:19px; }
.teacher-delete-dialog p { color:#64748b; font-size:14px; line-height:1.6; }
.teacher-delete-buttons { display:flex; justify-content:flex-end; gap:9px; margin-top:22px; }
.teacher-delete-buttons button,.teacher-delete-buttons a {
    padding:9px 13px; border-radius:7px; font-size:13px;
    cursor:pointer; text-decoration:none; border:1px solid #dce3ec;
}
.teacher-delete-cancel { background:#fff; color:#475569; }
.teacher-delete-confirm { background:#dc2626; color:#fff; border-color:#dc2626 !important; }
@media(max-width:900px) {
    .teacher-toolbar { align-items:stretch; }
    .teacher-filters { width:100%; }
    .teacher-export-actions { width:100%; }
    .teacher-search { flex:1; }
}
@media(max-width:650px) {
    .teacher-heading { align-items:flex-start; flex-direction:column; }
    .teacher-stats { grid-template-columns:1fr; gap:12px; }
    .teacher-filters { display:grid; grid-template-columns:1fr 1fr; }
    .teacher-search { grid-column:1 / -1; min-width:0; }
    .teacher-status-filter { width:100%; }
    .teacher-export-actions { justify-content:flex-start; }
}

/* Remove the black background from the table scrollbar */
/* =========================================
   TABLE HORIZONTAL SCROLLBAR
========================================= */

.teacher-table-scroll {
    overflow-x: auto;
    overflow-y: hidden;
    width: 100%;
    background: #ffffff;

    /* Firefox */
    scrollbar-width: thin;
    scrollbar-color: #cbd5e1 #f1f5f9;
}

/* Chrome, Edge and Safari */
.teacher-table-scroll::-webkit-scrollbar {
    height: 9px;
}

.teacher-table-scroll::-webkit-scrollbar-track {
    background: #f1f5f9;
    border-radius: 10px;
}

.teacher-table-scroll::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
    border: 2px solid #f1f5f9;
}

.teacher-table-scroll::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

.teacher-table-wrapper::-webkit-scrollbar {
    height: 8px;
}

.teacher-table-wrapper::-webkit-scrollbar-track {
    background: #ffffff;
    border-radius: 8px;
}

.teacher-table-wrapper::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 8px;
}

.teacher-table-wrapper::-webkit-scrollbar-thumb:hover {
    background: #94a3b8;
}

@media print {
    .teacher-breadcrumb,.btn-add-teacher,.teacher-toolbar,
    .teacher-row-actions,.teacher-table-footer .teacher-pagination,
    .teacher-delete-modal { display:none !important; }
    .teachers-page { padding:0; }
    .teacher-table-card { border:0; }
    .teacher-table { min-width:0; }
    .teacher-table-scroll { overflow:visible; }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('select-all-teachers');

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            document.querySelectorAll('.teacher-checkbox').forEach(function (checkbox) {
                checkbox.checked = selectAll.checked;
            });
        });
    }
});

function openTeacherDeleteModal(id, name) {
    const modal = document.getElementById('teacher-delete-modal');
    const form = document.getElementById('teacher-delete-form');
    const message = document.getElementById('teacher-delete-message');

    form.action = @json(url('/admin/teachers')) + '/' + id;
    message.textContent = 'Are you sure you want to delete ' + name + '? This action cannot be undone.';
    modal.hidden = false;
}

function closeTeacherDeleteModal() {
    document.getElementById('teacher-delete-modal').hidden = true;
}
</script>
@endpush
