
@extends('layouts.adminlte')

@section('title', 'View Subject')

@push('styles')
    @vite('resources/css/admin-subjects.css')
@endpush

@section('content')
<div class="subjects-page">
    <div class="subjects-heading">
        <div>
            <div class="subjects-eyebrow">SCHOOL ADMINISTRATION</div>
            <h1>{{ $subject->name }}</h1>
            <p>Subject details, applicable grades and lead teacher.</p>
        </div>

        <div class="subject-heading-actions">
            <a href="{{ route('admin.subjects.index') }}" class="subject-btn subject-btn-light">Back to Subjects</a>
            <a href="{{ route('admin.subjects.edit', $subject) }}" class="subject-btn subject-btn-primary">Edit Subject</a>
        </div>
    </div>

    <div class="subjects-panel subject-details-panel">
        <div class="subject-details-header">
            <div>
                <span class="subject-code">{{ $subject->code }}</span>
                <h2>{{ $subject->name }}</h2>
            </div>

            <span class="subject-status {{ $subject->is_active ? 'is-active' : 'is-inactive' }}">
                {{ $subject->is_active ? 'Active' : 'Inactive' }}
            </span>
        </div>

        <div class="row g-4 subject-details-grid">
            <div class="col-md-6">
                <span class="subject-detail-label">Subject Code</span>
                <p>{{ $subject->code }}</p>
            </div>
            <div class="col-md-6">
                <span class="subject-detail-label">Subject Name</span>
                <p>{{ $subject->name }}</p>
            </div>
            <div class="col-md-6">
                <span class="subject-detail-label">Category</span>
                <p>{{ ucfirst($subject->category) }}</p>
            </div>
            <div class="col-md-6">
                <span class="subject-detail-label">Lead Teacher</span>
                <p>{{ $subject->leadTeacher?->user?->name ?? 'Not assigned' }}</p>
            </div>
            <div class="col-12">
                <span class="subject-detail-label">Applicable Grades</span>
                <div class="subject-detail-grades">
                    @forelse (($subject->grades ?? []) as $grade)
                        <span class="subject-grade-badge">Grade {{ $grade }}</span>
                    @empty
                        <span class="text-muted">No grades assigned</span>
                    @endforelse
                </div>
            </div>
            <div class="col-md-6">
                <span class="subject-detail-label">Created</span>
                <p>{{ $subject->created_at?->format('d M Y, h:i A') }}</p>
            </div>
            <div class="col-md-6">
                <span class="subject-detail-label">Last Updated</span>
                <p>{{ $subject->updated_at?->format('d M Y, h:i A') }}</p>
            </div>
        </div>
    </div>

    <div class="subjects-panel subject-details-panel mt-4">
        <div class="subject-table-heading">
            <div>
                <h2>Allocated Teachers</h2>
                <p>Teachers linked through the existing teacher-subject allocation table.</p>
            </div>
            <span class="subject-count">{{ $subject->teachers->count() }} teachers</span>
        </div>

        @forelse ($subject->teachers as $teacher)
            <div class="allocated-teacher-row">
                <div class="allocated-teacher-avatar">
                    {{ strtoupper(substr($teacher->user?->name ?? 'T', 0, 1)) }}
                </div>
                <div>
                    <strong>{{ $teacher->user?->name ?? 'Teacher #' . $teacher->id }}</strong>
                    <p>{{ $teacher->employee_number ?? 'No employee number' }}</p>
                </div>
            </div>
        @empty
            <p class="text-muted mb-0">No teachers have been allocated to this subject yet.</p>
        @endforelse
    </div>
</div>
@endsection
