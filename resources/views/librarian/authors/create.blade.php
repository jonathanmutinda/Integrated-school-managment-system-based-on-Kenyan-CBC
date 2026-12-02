
@extends('layouts.adminlte')

@section('title', 'Add Author')
@section('page_title', 'Add Author')
@section('page_subtitle', 'Register a new author in the school library.')

@section('content')

<div class="container-fluid librarian-author-create">

    <style>
        .librarian-author-create {
            color: #334155;
        }

        .librarian-author-create .form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .librarian-author-create .form-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
        }
        .librarian-author-create textarea.form-control {
    background-color: #fff !important;
    color: #334155 !important;
    border: 1px solid #cbd5e1 !important;
    box-shadow: none !important;
}

.librarian-author-create textarea.form-control::placeholder {
    color: #94a3b8 !important;
}

        .librarian-author-create .form-card-body {
            padding: 24px;
        }

        .librarian-author-create .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 7px;
        }

        .librarian-author-create .form-control,
        .librarian-author-create .form-select {
            min-height: 42px;
            border: 1px solid #dbe1e8;
            border-radius: 7px;
            font-size: 13px;
            box-shadow: none;
        }

        .librarian-author-create .form-control:focus,
        .librarian-author-create .form-select:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .librarian-author-create textarea.form-control {
            min-height: 130px;
            resize: vertical;
        }

        .librarian-author-create .form-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }

        .librarian-author-create .form-actions {
            border-top: 1px solid #e5e7eb;
            padding: 18px 24px;
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }
    </style>

    <div class="mb-4">
        <a href="{{ route('librarian.authors.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Authors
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

    <div class="form-card">

        <div class="form-card-header">
            <h5 class="fw-bold mb-1">Author Information</h5>
            <p class="text-muted small mb-0">
                Enter the author's basic details below.
            </p>
        </div>

        <form action="{{ route('librarian.authors.store') }}" method="POST">
            @csrf

            <div class="form-card-body">

                <div class="row g-4">

                    <div class="col-md-8">
                        <label for="name" class="form-label">
                            Author Full Name <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               id="name"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Enter author's full name"
                               maxlength="255"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="is_active" class="form-label">
                            Status <span class="text-danger">*</span>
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

                    <div class="col-12">
                        <label for="biography" class="form-label">
                            Biography
                        </label>

                        <textarea name="biography"
                                  id="biography"
                                  class="form-control @error('biography') is-invalid @enderror"
                                  placeholder="Enter a short biography about the author (optional)..."
                                  rows="5">{{ old('biography') }}</textarea>

                        <div class="form-hint">
                            This field is optional.
                        </div>

                        @error('biography')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

            </div>

            <div class="form-actions">
                <a href="{{ route('librarian.authors.index') }}"
                   class="btn btn-outline-secondary px-4">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary px-4">
                    <i class="bi bi-check-circle me-1"></i> Save Author
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
