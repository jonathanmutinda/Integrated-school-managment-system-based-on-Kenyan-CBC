
@extends('layouts.adminlte')

@section('title', 'Edit Author')
@section('page_title', 'Edit Author')
@section('page_subtitle', 'Update the author information.')

@section('content')

<div class="container-fluid librarian-author-edit">

    <style>
        .librarian-author-edit {
            color: #334155;
        }

        .librarian-author-edit .form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .librarian-author-edit .form-card-header {
            padding: 18px 22px;
            border-bottom: 1px solid #e5e7eb;
        }

        .librarian-author-edit .form-card-body {
            padding: 24px;
        }

        .librarian-author-edit .form-label {
            font-size: 13px;
            font-weight: 700;
            color: #475569;
            margin-bottom: 7px;
        }

        .librarian-author-edit .form-control,
        .librarian-author-edit .form-select {
            min-height: 42px;
            border: 1px solid #dbe1e8;
            border-radius: 7px;
            font-size: 13px;
            box-shadow: none;
        }

        .librarian-author-edit .form-control:focus,
        .librarian-author-edit .form-select:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        .librarian-author-edit textarea.form-control {
            min-height: 130px;
            resize: vertical;
        }

        .librarian-author-edit .form-hint {
            font-size: 12px;
            color: #64748b;
            margin-top: 5px;
        }

        .librarian-author-edit .form-actions {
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
            <h5 class="fw-bold mb-1">Edit Author Information</h5>
            <p class="text-muted small mb-0">
                Update the details for {{ $author->name }}.
            </p>
        </div>

        <form action="{{ route('librarian.authors.update', $author) }}" method="POST">
            @csrf
            @method('PUT')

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
                               value="{{ old('name', $author->name) }}"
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
                            <option value="1" @selected((string) old('is_active', (int) $author->is_active) === '1')>
                                Active
                            </option>
                            <option value="0" @selected((string) old('is_active', (int) $author->is_active) === '0')>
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
                                  rows="5"
                                  placeholder="Enter a short biography (optional)...">{{ old('biography', $author->biography) }}</textarea>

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
                    <i class="bi bi-save me-1"></i> Update Author
                </button>
            </div>

        </form>

    </div>

</div>

@endsection
