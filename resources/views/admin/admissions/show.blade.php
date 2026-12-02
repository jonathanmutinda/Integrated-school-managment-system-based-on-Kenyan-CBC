@extends('layouts.adminlte')

@section('title', 'Admission Details')

@push('styles')
    @vite('resources/css/admin-admissions.css')
@endpush

@section('content')
<div class="admissions-page">
    <div class="admissions-breadcrumb">DASHBOARD / STUDENTS / ADMISSIONS / {{ $admission->application_number }}</div>

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="admissions-page-heading">
        <div>
            <h1>Application Details</h1>
            <p>{{ $admission->application_number }} · {{ $admission->applicant_name }}</p>
        </div>
        <div class="admission-heading-actions">
            @if ($admission->status !== 'enrolled')
                <a href="{{ route('admin.admissions.edit', $admission) }}" class="btn btn-outline-secondary">Edit Application</a>
            @endif
            <a href="{{ route('admin.admissions.index') }}" class="btn btn-light">Back</a>
        </div>
    </div>

    <div class="admission-detail-card">
        <div class="admission-detail-top">
            <div>
                <span class="detail-label">Application status</span>
                <span class="admission-status status-{{ $admission->status }}">{{ ucfirst($admission->status) }}</span>
            </div>
            <div>
                <span class="detail-label">Application date</span>
                <strong>{{ $admission->application_date?->format('d M Y') }}</strong>
            </div>
            <div>
                <span class="detail-label">Applying grade</span>
                <strong>{{ $admission->grade }} {{ $admission->stream ? '· '.$admission->stream : '' }}</strong>
            </div>
        </div>

        <div class="admission-detail-grid">
            <section>
                <h3>Learner information</h3>
                <p><span>Full name</span><strong>{{ $admission->applicant_name }}</strong></p>
                <p><span>Date of birth</span><strong>{{ $admission->date_of_birth?->format('d M Y') ?? '—' }}</strong></p>
                <p><span>Gender</span><strong>{{ $admission->gender ?? '—' }}</strong></p>
                <p><span>Previous school</span><strong>{{ $admission->previous_school ?: '—' }}</strong></p>
            </section>
            <section>
                <h3>Parent / guardian</h3>
                <p><span>Name</span><strong>{{ $admission->guardian_name }}</strong></p>
                <p><span>Phone</span><strong>{{ $admission->guardian_phone }}</strong></p>
                <p><span>Email</span><strong>{{ $admission->guardian_email ?: '—' }}</strong></p>
                <p><span>Address</span><strong>{{ $admission->guardian_address ?: '—' }}</strong></p>
            </section>
        </div>

        @if ($admission->remarks)
            <section class="admission-notes"><h3>Notes</h3><p>{{ $admission->remarks }}</p></section>
        @endif

        @if ($admission->student)
            <div class="alert alert-success mt-3">
                Enrolled as student admission number:
                <strong>{{ $admission->student->admission_number }}</strong>
            </div>
        @endif
    </div>

    @if ($admission->status !== 'enrolled')
        <div class="admission-actions-card">
            <h3>Application actions</h3>
            <form method="POST" action="{{ route('admin.admissions.status', $admission) }}" class="admission-status-form">
                @csrf
                @method('PATCH')
                <select name="status" aria-label="Application status">
                    @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected', 'waitlisted' => 'Waitlisted'] as $value => $label)
                        <option value="{{ $value }}" @selected($admission->status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <input name="remarks" value="{{ old('remarks', $admission->remarks) }}" placeholder="Optional status note">
                <button class="btn btn-outline-primary">Update status</button>
            </form>

            @if ($admission->status === 'approved')
                <form method="POST" action="{{ route('admin.admissions.enroll', $admission) }}" class="mt-3"
                      onsubmit="return confirm('Enroll this learner and create a student record?')">
                    @csrf
                    <button class="btn btn-primary">Enroll learner</button>
                </form>
            @endif

            <form method="POST" action="{{ route('admin.admissions.destroy', $admission) }}" class="mt-3"
                  onsubmit="return confirm('Delete this admission application?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-outline-danger">Delete application</button>
            </form>
        </div>
    @endif
</div>
@endsection
