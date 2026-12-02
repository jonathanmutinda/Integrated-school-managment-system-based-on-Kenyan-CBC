
@extends('layouts.adminlte')

@section('content')
<div class="container-fluid student-import-page">

    {{-- Page heading and template download --}}
    <div class="student-import-heading">
        <h1>Import Learners</h1>

        <a href="{{ route('admin.students.import.template') }}"
           class="student-template-link">
            <i class="bi bi-download me-1"></i>
            Download CSV Template
        </a>
    </div>

    {{-- Import instructions --}}
    <div class="student-import-card">

        <div class="student-import-description">
            <p>
                Upload a CSV or Excel file with columns:
                <code>admission_number</code>,
                <code>first_name</code>,
                <code>last_name</code>,
                <code>gender</code>,
                <code>date_of_birth</code>,
                <code>grade_level</code>,
                and optionally
                <code>class_name</code>,
                <code>boarding_status</code>,
                <code>kemis_upi</code>.
            </p>

            <p class="student-import-hint">
                Download the template above to get the exact format.
            </p>
        </div>

        {{-- Success message --}}
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        {{-- Validation errors --}}
        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Please correct the following errors:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- File upload --}}
        <form
            action="{{ route('admin.students.import.store') }}"
            method="POST"
            enctype="multipart/form-data"
        >
            @csrf

            <div class="student-file-section">
                <label for="file" class="form-label">
                    Select file
                </label>

                <input
                    type="file"
                    name="file"
                    id="file"
                    class="form-control student-file-input"
                    accept=".csv,.xlsx,.xls"
                    required
                >

                  <div class="student-file-hint">
                      <i class="bi bi-file-earmark-check"></i>
                          <span>
                           <strong>Accepted formats:</strong>
                            CSV, XLSX and XLS
                           </span>
                  </div>
            </div>

            <div class="student-import-actions">
                <a href="{{ route('admin.students.index') }}"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-dark">
                    <i class="bi bi-upload me-1"></i>
                    Import Students
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<style>
.student-import-page {
    padding-bottom: 28px;
    color: #1f2937;
}

.student-import-heading {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 20px;
    flex-wrap: wrap;
    margin-bottom: 28px;
}

.student-import-heading h1 {
    font-size: 25px;
    font-weight: 700;
    margin: 0;
}

.student-template-link {
    color: #374151;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
}

.student-template-link:hover {
    color: #111827;
    text-decoration: underline;
}

.student-import-card {
    background: #fff;
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    padding: 28px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
}

.student-import-description {
    margin-bottom: 28px;
    line-height: 1.9;
    font-size: 14px;
}

.student-import-description p {
    margin-bottom: 8px;
}

.student-import-description code {
    color: #374151;
    background: #f3f4f6;
    padding: 3px 6px;
    border-radius: 4px;
    white-space: nowrap;
}

.student-import-hint {
    color: #6b7280;
}

.student-file-section {
    max-width: 100%;
    margin-bottom: 28px;
}

.student-file-section .form-label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 10px;
}

.student-file-input {
    min-height: 48px;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background: #fff;
    margin-bottom: 8px;
}
.student-file-input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    outline: none;
}



.student-import-actions {
    display: flex;
    justify-content: flex-end;
    align-items: center;
    gap: 12px;
    border-top: 1px solid #e5e7eb;
    padding-top: 22px;
}

.student-import-actions .btn {
    min-height: 42px;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
}


/* Import Students button — default appearance */
.student-import-actions .btn-dark {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    min-height: 44px;
    padding: 11px 22px;
    background: #1f2937;
    border: 1px solid #1f2937;
    border-radius: 8px;
    color: #fff;
    font-size: 14px;
    font-weight: 600;
    box-shadow: 0 2px 4px rgba(15, 23, 42, 0.12);
    transition: background 0.2s ease, border-color 0.2s ease,
                box-shadow 0.2s ease, transform 0.2s ease;
}


.student-import-actions .btn-dark:hover {
    background: #374151;
    border-color: #374151;
}

@media (max-width: 576px) {
    .student-import-card {
        padding: 18px;
    }

    .student-import-heading h1 {
        font-size: 22px;
    }

    .student-import-actions {
        flex-wrap: wrap;
    }

    .student-import-actions .btn {
        flex: 1;
    }
}
</style>
@endpush
