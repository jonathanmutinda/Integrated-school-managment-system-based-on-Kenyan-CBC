
@extends('layouts.adminlte')

@section('title', 'Teacher Details')

@section('content')
<div class="teachers-page teacher-profile-page">

    {{-- Breadcrumb --}}
   <div class="teacher-breadcrumb">
    <a href="{{ route('admin.dashboard') }}">
        <i class="bi bi-house-door me-1"></i> Dashboard
    </a>
    <i class="bi bi-chevron-right breadcrumb-arrow"></i>
    <a href="{{ route('admin.teachers.index') }}">Teachers</a>
    <i class="bi bi-chevron-right breadcrumb-arrow"></i>
    <span class="breadcrumb-current">Teacher Profile</span>
</div>

    @php
        $teacherName = $teacher->user?->name ?? 'Name unavailable';
        $status = $teacher->employment_status ?? 'active';
    @endphp

    {{-- Page heading --}}
    <div class="teacher-heading teacher-profile-heading">
    <div>
        <div class="teacher-eyebrow">
            <span></span>
            SCHOOL ADMINISTRATION
        </div>

        <h1>Teacher Profile</h1>

        <p>
            View teacher details, employment information and academic assignments.
        </p>
    </div>

    <div class="teacher-profile-actions">
        <a href="{{ route('admin.teachers.index') }}" class="teacher-back-btn">
            <i class="bi bi-arrow-left"></i>
            Back to Teachers
        </a>

        <a href="{{ route('admin.teachers.edit', $teacher) }}" class="btn-add-teacher">
            <i class="bi bi-pencil-square"></i>
            Edit Teacher
        </a>
    </div>
</div>

    {{-- Profile header --}}
    <div class="teacher-profile-header">

        <div class="teacher-avatar">
            {{ strtoupper(substr($teacherName, 0, 1)) }}
        </div>

        <div class="teacher-profile-identity">
            <h2>{{ $teacherName }}</h2>
            <p>
                <i class="bi bi-envelope"></i>
                {{ $teacher->user?->email ?? 'No email available' }}
            </p>

            <div class="teacher-profile-meta">
                <span>
                    <i class="bi bi-person-badge"></i>
                    {{ $teacher->employee_number ?: 'No staff number' }}
                </span>

                <span class="teacher-badge status-{{ $status }}">
                    {{ $status === 'onleave' ? 'On Leave' : ucfirst($status) }}
                </span>
            </div>
        </div>
    </div>

    {{-- Profile information --}}
    <div class="teacher-profile-layout">

        {{-- Personal information --}}
        <div class="teacher-profile-card">
            <div class="teacher-section-heading">
                <div class="teacher-section-icon">
                    <i class="bi bi-person"></i>
                </div>
                <div>
                    <h3>Personal Information</h3>
                    <p>Teacher contact and personal details</p>
                </div>
            </div>

            <div class="teacher-information-grid">

                <div class="teacher-information-item">
                    <span>Full Name</span>
                    <strong>{{ $teacherName }}</strong>
                </div>

                <div class="teacher-information-item">
                    <span>Email Address</span>
                    <strong>{{ $teacher->user?->email ?? '—' }}</strong>
                </div>

                <div class="teacher-information-item">
                    <span>Phone Number</span>
                    <strong>{{ $teacher->phone ?: '—' }}</strong>
                </div>

                <div class="teacher-information-item">
                    <span>Gender</span>
                    <strong>{{ $teacher->gender ? ucfirst($teacher->gender) : '—' }}</strong>
                </div>

            </div>
        </div>

        {{-- Employment information --}}
        <div class="teacher-profile-card">
            <div class="teacher-section-heading">
                <div class="teacher-section-icon employment-icon">
                    <i class="bi bi-briefcase"></i>
                </div>
                <div>
                    <h3>Employment Information</h3>
                    <p>Staff identification and employment details</p>
                </div>
            </div>

            <div class="teacher-information-grid">

                <div class="teacher-information-item">
                    <span>Staff Number</span>
                    <strong>{{ $teacher->employee_number ?: '—' }}</strong>
                </div>

                <div class="teacher-information-item">
                    <span>Specialization</span>
                    <strong>{{ $teacher->specialization ?: '—' }}</strong>
                </div>

                <div class="teacher-information-item">
                    <span>Hire Date</span>
                    <strong>{{ $teacher->hire_date?->format('d M Y') ?? '—' }}</strong>
                </div>

                <div class="teacher-information-item">
                    <span>Employment Status</span>
                    <strong>
                        {{ $status === 'onleave' ? 'On Leave' : ucfirst($status) }}
                    </strong>
                </div>

            </div>
        </div>

        {{-- Academic assignments --}}
        <div class="teacher-profile-card teacher-assignment-card">

            <div class="teacher-section-heading">
                <div class="teacher-section-icon academic-icon">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <h3>Academic Assignments</h3>
                    <p>Subjects and classes assigned to this teacher</p>
                </div>
            </div>

            <div class="teacher-assignment-content">

                <div class="teacher-assignment-block">
                    <span class="teacher-information-label">Teaching Subjects</span>

                    <div class="teacher-subject-list">
                        @forelse($teacher->subjects as $subject)
                            <span class="teacher-subject-tag">
                                <i class="bi bi-bookmark"></i>
                                {{ $subject->name }}
                            </span>
                        @empty
                            <span class="teacher-no-assignment">
                                No subjects assigned yet.
                            </span>
                        @endforelse
                    </div>
                </div>

                <div class="teacher-assignment-block">
                    <span class="teacher-information-label">Assigned Class / Grade</span>

                    <strong class="teacher-class-value">
                        {{ $teacher->assigned_class ?: 'Not assigned' }}
                    </strong>
                </div>

            </div>
        </div>

    </div>

</div>
@endsection

@push('styles')
<style>
.teacher-profile-page {
    padding: 8px 4px 30px;
    color: #243247;
}

/* Heading actions */
.teacher-profile-actions {
    display: flex;
    align-items: center;
    gap: 10px;
    flex-wrap: wrap;
}

.teacher-back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 11px 15px;
    border: 1px solid #dce3ec;
    border-radius: 7px;
    color: #475569;
    background: #fff;
    font-size: 13px;
    font-weight: 600;
    text-decoration: none;
}

.teacher-back-btn:hover {
    background: #f8fafc;
    color: #2563eb;
}

.teacher-profile-actions .btn-add-teacher {
    font-size: 13px;
}

/* Profile header */
.teacher-profile-header {
    display: flex;
    align-items: center;
    gap: 22px;
    background: #fff;
    border: 1px solid #e5eaf1;
    border-radius: 12px;
    padding: 27px 30px;
    margin-bottom: 22px;
    box-shadow: 0 2px 5px rgba(20,35,60,.025);
}

.teacher-avatar {
    width: 76px;
    height: 76px;
    min-width: 76px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #eff6ff;
    color: #2563eb;
    font-size: 29px;
    font-weight: 700;
    border: 1px solid #dbeafe;
}

.teacher-profile-identity h2 {
    color: #1e293b;
    font-size: 23px;
    font-weight: 700;
    margin: 0 0 8px;
}

.teacher-profile-identity > p {
    color: #64748b;
    font-size: 13px;
    margin: 0 0 12px;
}

.teacher-profile-identity > p i {
    margin-right: 5px;
}

.teacher-profile-meta {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

.teacher-profile-meta > span:first-child {
    color: #475569;
    font-size: 12px;
    font-weight: 600;
}

/* Profile cards */
.teacher-profile-layout {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 20px;
}

.teacher-profile-card {
    background: #fff;
    border: 1px solid #e5eaf1;
    border-radius: 11px;
    padding: 24px;
    box-shadow: 0 2px 5px rgba(20,35,60,.025);
}

.teacher-section-heading {
    display: flex;
    align-items: center;
    gap: 13px;
    padding-bottom: 19px;
    margin-bottom: 19px;
    border-bottom: 1px solid #edf1f6;
}

.teacher-section-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: #eff6ff;
    color: #2563eb;
    border-radius: 9px;
    font-size: 19px;
}

.employment-icon {
    background: #ecfdf5;
    color: #059669;
}

.academic-icon {
    background: #f5f3ff;
    color: #7c3aed;
}

.teacher-section-heading h3 {
    color: #243247;
    font-size: 16px;
    font-weight: 700;
    margin: 0 0 5px;
}

.teacher-section-heading p {
    color: #94a3b8;
    font-size: 12px;
    margin: 0;
}

/* Information grid */
.teacher-information-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px 18px;
}

.teacher-information-item span,
.teacher-information-label {
    display: block;
    color: #94a3b8;
    font-size: 12px;
    font-weight: 500;
    margin-bottom: 7px;
}

.teacher-information-item strong {
    display: block;
    color: #334155;
    font-size: 14px;
    font-weight: 600;
    overflow-wrap: anywhere;
}

/* Academic assignments */
.teacher-assignment-card {
    grid-column: 1 / -1;
}

.teacher-assignment-content {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 25px;
}

.teacher-assignment-block {
    min-width: 0;
}

.teacher-subject-list {
    display: flex;
    flex-wrap: wrap;
    gap: 9px;
}

.teacher-subject-tag {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #eff6ff;
    color: #2458a6;
    border: 1px solid #dbeafe;
    padding: 8px 12px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
}

.teacher-no-assignment {
    color: #94a3b8;
    font-size: 13px;
}

.teacher-class-value {
    color: #334155;
    font-size: 14px;
    font-weight: 600;
}

@media(max-width: 850px) {
    .teacher-profile-layout {
        grid-template-columns: 1fr;
    }

    .teacher-assignment-card {
        grid-column: auto;
    }
}

@media(max-width: 650px) {
    .teacher-heading {
        align-items: flex-start;
    }

    .teacher-profile-actions {
        width: 100%;
    }

    .teacher-profile-header {
        align-items: flex-start;
        padding: 20px;
        gap: 15px;
    }

    .teacher-avatar {
        width: 55px;
        height: 55px;
        min-width: 55px;
        font-size: 22px;
    }

    .teacher-profile-identity h2 {
        font-size: 18px;
    }

    .teacher-profile-card {
        padding: 19px;
    }

    .teacher-information-grid {
        grid-template-columns: 1fr;
        gap: 18px;
    }

    .teacher-assignment-content {
        grid-template-columns: 1fr;
    }
}
/* =========================================
   TEACHER PROFILE PAGE HEADER
========================================= */

.teacher-profile-heading {
    margin-bottom: 28px;
    align-items: center;
}

.teacher-profile-heading .teacher-eyebrow {
    display: flex;
    align-items: center;
    gap: 9px;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    letter-spacing: 1.4px;
    margin-bottom: 10px;
}

.teacher-profile-heading .teacher-eyebrow span {
    width: 22px;
    height: 3px;
    border-radius: 5px;
    background: #2563eb;
}

.teacher-profile-heading h1 {
    color: #172b4d;
    font-size: 30px;
    font-weight: 750;
    letter-spacing: -.7px;
    margin: 0 0 8px;
}

.teacher-profile-heading p {
    color: #7b8798;
    font-size: 14px;
    line-height: 1.6;
    margin: 0;
}

/* Breadcrumb refinement */
.teacher-profile-page .teacher-breadcrumb {
    display: flex;
    align-items: center;
    gap: 11px;
    margin-bottom: 27px;
    font-size: 12px;
    color: #94a3b8;
}

.teacher-profile-page .teacher-breadcrumb a {
    color: #64748b;
    text-decoration: none;
    font-weight: 500;
    transition: color .2s ease;
}

.teacher-profile-page .teacher-breadcrumb a:hover {
    color: #2563eb;
}

.teacher-profile-page .breadcrumb-arrow {
    font-size: 9px;
    color: #cbd5e1;
}

.teacher-profile-page .breadcrumb-current {
    color: #2563eb;
    font-weight: 600;
}

@media(max-width: 650px) {
    .teacher-profile-heading h1 {
        font-size: 25px;
    }

    .teacher-profile-page .teacher-breadcrumb {
        gap: 7px;
        font-size: 11px;
        flex-wrap: wrap;
    }
}
</style>
@endpush
