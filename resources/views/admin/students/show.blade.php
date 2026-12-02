@extends('layouts.adminlte')

@section('title', 'Student Details')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1">Student Details</h1>
            <p class="text-secondary mb-0">{{ $student->full_name }}</p>
        </div>

        <a href="{{ route('admin.students.edit', $student) }}"
           class="btn btn-primary">
            <i class="bi bi-pencil me-1"></i> Edit Student
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <div class="row g-4">
                <div class="col-md-6">
                    <small class="text-secondary">Admission Number</small>
                    <p class="fw-semibold">{{ $student->admission_number }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Full Name</small>
                    <p class="fw-semibold">{{ $student->full_name }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Date of Birth</small>
                    <p>{{ $student->date_of_birth?->format('d M Y') ?? '—' }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Gender</small>
                    <p>{{ $student->gender ?: '—' }}</p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Status</small>
                    <p>
                        {{ $student->is_active ? 'Active' : 'Inactive' }}
                    </p>
                </div>

                <div class="col-md-6">
                    <small class="text-secondary">Class / Grade</small>
                    <p>Not assigned</p>
                </div>
            </div>

            <a href="{{ route('admin.students.index') }}"
               class="btn btn-outline-secondary">
                Back to Students
            </a>
        </div>
    </div>
</div>
@endsection