
@extends('layouts.adminlte')

@section('title', 'Academic Year Details')

@section('content')

@push('styles')
    @vite('resources/css/admin-academic-years.css')
@endpush
<div class="academic-years-page">

    <div class="academic-years-heading">
        <div>
            <div class="academic-years-breadcrumb">
                Dashboard / Academics / Academic Years
            </div>

            <span class="academic-years-eyebrow">ACADEMIC YEAR DETAILS</span>

            <h1>{{ $academicYear->year }}</h1>

            <p>View the school's academic calendar.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('admin.academic-years.edit', $academicYear) }}"
               class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> Edit
            </a>

            <a href="{{ route('admin.academic-years.index') }}"
               class="btn btn-light">
                Back
            </a>
        </div>
    </div>

    <div class="academic-years-panel">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="mb-0">Academic Year Overview</h5>

            <span class="academic-status status-{{ $academicYear->status }}">
                <span></span>
                {{ ucfirst($academicYear->status) }}
            </span>
        </div>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="academic-detail-item">
                    <span>Academic Year</span>
                    <strong>{{ $academicYear->year }}</strong>
                </div>
            </div>

            <div class="col-md-4">
                <div class="academic-detail-item">
                    <span>Start Date</span>
                    <strong>{{ $academicYear->start_date->format('d F, Y') }}</strong>
                </div>
            </div>

            <div class="col-md-4">
                <div class="academic-detail-item">
                    <span>End Date</span>
                    <strong>{{ $academicYear->end_date->format('d F, Y') }}</strong>
                </div>
            </div>

            <div class="col-12">
                <div class="academic-detail-item">
                    <span>Description / Notes</span>
                    <p>{{ $academicYear->description ?: 'No additional notes.' }}</p>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection
