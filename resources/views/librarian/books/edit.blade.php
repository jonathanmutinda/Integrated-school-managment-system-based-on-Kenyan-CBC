@extends('layouts.adminlte')

@section('title', 'Edit Book Issue')
@section('page_title', 'Edit Book Issue')
@section('page_subtitle', 'Update the details of an existing book issue.')

@section('content')

<div class="container-fluid librarian-issue-edit">

    <style>
        .librarian-issue-edit .form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
            box-shadow: 0 2px 7px rgba(15, 23, 42, .04);
        }

        .librarian-issue-edit .section-title {
            color: #101828;
            font-size: 15px;
            font-weight: 700;
            padding-bottom: 13px;
            border-bottom: 1px solid #eaecf0;
            margin-bottom: 20px;
        }

        .librarian-issue-edit .form-label {
            color: #344054;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .librarian-issue-edit .form-control,
        .librarian-issue-edit .form-select {
            min-height: 43px;
            border: 1px solid #d0d5dd;
            border-radius: 7px;
            box-shadow: none;
            font-size: 13px;
            background-color: #fff;
            color: #344054;
        }

        .librarian-issue-edit textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .librarian-issue-edit .form-control:focus,
        .librarian-issue-edit .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, .10);
        }

        .librarian-issue-edit .borrower-group {
            display: none;
        }

        .librarian-issue-edit .borrower-group.active {
            display: block;
        }

        .librarian-issue-edit .btn {
            min-height: 40px;
            border-radius: 7px;
            padding: 8px 17px;
            font-weight: 600;
        }

        .librarian-issue-edit .status-note {
            padding: 12px 14px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            color: #475467;
            font-size: 13px;
        }
    </style>

    @php
        $currentBorrowerType = $issue->student_id ? 'student' : 'teacher';
        $selectedBorrowerType = old('borrower_type', $currentBorrowerType);
    @endphp

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h4 class="fw-bold mb-1">Edit Issue Record</h4>
            <p class="text-muted mb-0">
                Reference: ISS-{{ str_pad($issue->id, 5, '0', STR_PAD_LEFT) }}
            </p>
        </div>

        <a href="{{ route('librarian.books.show', $issue) }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Issue Details
        </a>

    </div>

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

    <form action="{{ route('librarian.books.update', $issue) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Book information --}}
        <div class="form-card p-4 mb-4">

            <h6 class="section-title">
                <i class="bi bi-book me-2 text-primary"></i>
                Book Information
            </h6>

            <div class="row g-3">

                <div class="col-md-8">

                    <label for="book_id" class="form-label">
                        Select Book <span class="text-danger">*</span>
                    </label>

                    <select name="book_id" id="book_id" class="form-select" required>

                        @foreach ($books as $book)
                            <option value="{{ $book->id }}"
                                {{ old('book_id', $issue->book_id) == $book->id ? 'selected' : '' }}>
                                {{ $book->title }} — {{ $book->available_copies }} available
                            </option>
                        @endforeach

                    </select>

                    @error('book_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

            </div>
        </div>

        {{-- Borrower information --}}
        <div class="form-card p-4 mb-4">

            <h6 class="section-title">
                <i class="bi bi-person me-2 text-primary"></i>
                Borrower Information
            </h6>

            <div class="row g-3">

                <div class="col-md-5">

                    <label for="borrower_type" class="form-label">
                        Borrower Type <span class="text-danger">*</span>
                    </label>

                    <select name="borrower_type" id="borrower_type" class="form-select" required>

                        <option value="student"
                            {{ $selectedBorrowerType === 'student' ? 'selected' : '' }}>
                            Student
                        </option>

                        <option value="teacher"
                            {{ $selectedBorrowerType === 'teacher' ? 'selected' : '' }}>
                            Teacher
                        </option>

                    </select>

                    @error('borrower_type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="col-md-7 borrower-group {{ $selectedBorrowerType === 'student' ? 'active' : '' }}"
                     id="student_group">

                    <label for="student_id" class="form-label">
                        Select Student <span class="text-danger">*</span>
                    </label>

                    <select name="student_id" id="student_id" class="form-select">

                        <option value="">Choose a student</option>

                        @foreach ($students as $student)
                            <option value="{{ $student->id }}"
                                {{ old('student_id', $issue->student_id) == $student->id ? 'selected' : '' }}>
                                {{ $student->full_name }} — {{ $student->admission_number }}
                            </option>
                        @endforeach

                    </select>

                    @error('student_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="col-md-7 borrower-group {{ $selectedBorrowerType === 'teacher' ? 'active' : '' }}"
                     id="teacher_group">

                    <label for="teacher_id" class="form-label">
                        Select Teacher <span class="text-danger">*</span>
                    </label>

                    <select name="teacher_id" id="teacher_id" class="form-select">

                        <option value="">Choose a teacher</option>

                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}"
                                {{ old('teacher_id', $issue->teacher_id) == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->user->name ?? 'Unnamed Teacher' }} — {{ $teacher->employee_number }}
                            </option>
                        @endforeach

                    </select>

                    @error('teacher_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

            </div>
        </div>

        {{-- Issue dates --}}
        <div class="form-card p-4 mb-4">

            <h6 class="section-title">
                <i class="bi bi-calendar-event me-2 text-primary"></i>
                Issue Details
            </h6>

            <div class="row g-3">

                <div class="col-md-6">

                    <label for="issued_at" class="form-label">
                        Issued Date <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="issued_at"
                           id="issued_at"
                           class="form-control"
                           value="{{ old('issued_at', $issue->issued_at?->format('Y-m-d')) }}"
                           required>

                    @error('issued_at')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="col-md-6">

                    <label for="due_date" class="form-label">
                        Expected Return Date <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="due_date"
                           id="due_date"
                           class="form-control"
                           value="{{ old('due_date', $issue->due_date?->format('Y-m-d')) }}"
                           required>

                    @error('due_date')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

                <div class="col-12">

                    <label for="notes" class="form-label">
                        Notes <span class="text-muted fw-normal">(Optional)</span>
                    </label>

                    <textarea name="notes"
                              id="notes"
                              rows="3"
                              class="form-control"
                              placeholder="Enter additional information...">{{ old('notes', $issue->notes) }}</textarea>

                    @error('notes')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror

                </div>

            </div>
        </div>

        {{-- Current status --}}
        <div class="form-card p-4 mb-4">

            <h6 class="section-title">
                <i class="bi bi-info-circle me-2 text-primary"></i>
                Current Issue Status
            </h6>

            <div class="status-note">

                <strong>Status:</strong>
                {{ ucfirst($issue->status) }}

                @if ($issue->returned_at)
                    <span class="ms-2">
                        — Returned on {{ $issue->returned_at->format('d M Y') }}
                    </span>
                @endif

                <div class="mt-2">
                    The issue status and return date are managed through the Book Returns process.
                </div>

            </div>

        </div>

        {{-- Form actions --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('librarian.books.show', $issue) }}"
               class="btn btn-outline-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-check-lg me-1"></i>
                Update Issue
            </button>

        </div>

    </form>

</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {

        const borrowerType = document.getElementById('borrower_type');

        const studentGroup = document.getElementById('student_group');
        const teacherGroup = document.getElementById('teacher_group');

        const studentSelect = document.getElementById('student_id');
        const teacherSelect = document.getElementById('teacher_id');

        function updateBorrowerFields() {

            const isStudent = borrowerType.value === 'student';

            studentGroup.classList.toggle('active', isStudent);
            teacherGroup.classList.toggle('active', !isStudent);

            studentSelect.required = isStudent;
            teacherSelect.required = !isStudent;

            studentSelect.disabled = !isStudent;
            teacherSelect.disabled = isStudent;
        }

        borrowerType.addEventListener('change', updateBorrowerFields);

        updateBorrowerFields();

    });
</script>

@endsection
