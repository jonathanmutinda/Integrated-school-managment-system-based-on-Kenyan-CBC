
@extends('layouts.adminlte')

@section('title', 'Add Publisher')
@section('page_title', 'Add Publisher')
@section('page_subtitle', 'Register a new publisher in the school library.')

@section('content')

<div class="container-fluid librarian-publisher-create">

    <style>
        .librarian-publisher-create {
            color: #334155;
            font-size: 14px;
        }

        .librarian-publisher-create .form-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
            overflow: hidden;
        }

        .librarian-publisher-create .form-card-header {
            padding: 18px 22px;
            background: #fff;
            border-bottom: 1px solid #e2e8f0;
        }

        .librarian-publisher-create .form-card-body {
            padding: 24px;
        }

        .librarian-publisher-create .form-label {
            display: block;
            color: #334155;
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .librarian-publisher-create .form-control,
        .librarian-publisher-create .form-select {
            min-height: 42px;
            background: #fff !important;
            color: #334155 !important;
            border: 1px solid #cbd5e1 !important;
            border-radius: 7px;
            font-size: 13px;
            box-shadow: none !important;
        }

        .librarian-publisher-create .form-control:focus,
        .librarian-publisher-create .form-select:focus {
            border-color: #60a5fa !important;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .12) !important;
        }

        .librarian-publisher-create .form-control::placeholder {
            color: #94a3b8;
        }

        .librarian-publisher-create .form-control.is-invalid,
        .librarian-publisher-create .form-select.is-invalid {
            border-color: #dc3545 !important;
        }

        .librarian-publisher-create .form-actions {
            padding: 18px 24px;
            background: #f8fafc;
            border-top: 1px solid #e2e8f0;
        }
        
        /* Keep muted text readable on white backgrounds */
.librarian-publisher-create .text-muted {
    color: #64748b !important;
}

/* Improve input placeholder visibility */
.librarian-publisher-create .form-control::placeholder {
    color: #94a3b8 !important;
    opacity: 1;
}
        .librarian-publisher-create .btn-primary {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #fff !important;
        }

        .librarian-publisher-create .btn-outline-secondary {
            color: #475569 !important;
            border-color: #cbd5e1 !important;
            background: #fff !important;
        }

        .librarian-publisher-create .required-mark {
            color: #dc2626;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">New Publisher</h4>
            <p class="text-muted small mb-0">
                Enter the publisher's details below.
            </p>
        </div>

        <a href="{{ route('librarian.publishers.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Publishers
        </a>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following errors:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('librarian.publishers.store') }}" method="POST">
        @csrf

        <div class="form-card">

            <div class="form-card-header">
                <h6 class="fw-bold mb-1">Publisher Information</h6>
                <small class="text-muted">
                    Fields marked with <span class="required-mark">*</span> are required.
                </small>
            </div>

            <div class="form-card-body">
                <div class="row g-4">

                    <div class="col-md-7">
                        <label for="name" class="form-label">
                            Publisher Name <span class="required-mark">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Enter publisher name"
                               maxlength="255"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="publication_date" class="form-label">
                            Date of Publication
                        </label>

                        <input type="date"
                               name="publication_date"
                               id="publication_date"
                               class="form-control @error('publication_date') is-invalid @enderror"
                               value="{{ old('publication_date') }}">

                        @error('publication_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-5">
                        <label for="is_active" class="form-label">
                            Status <span class="required-mark">*</span>
                        </label>

                        <select name="is_active"
                                id="is_active"
                                class="form-select @error('is_active') is-invalid @enderror"
                                required>
                            <option value="1" @selected(old('is_active', '1') == '1')>
                                Active
                            </option>
                            <option value="0" @selected(old('is_active') === '0')>
                                Inactive
                            </option>
                        </select>

                        @error('is_active')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="form-actions d-flex justify-content-end gap-2 flex-wrap">
                <a href="{{ route('librarian.publishers.index') }}"
                   class="btn btn-outline-secondary px-4">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-lg me-1"></i> Save Publisher
                </button>
            </div>

        </div>
    </form>

</div>

@endsection
