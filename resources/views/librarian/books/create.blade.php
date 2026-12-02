
@extends('layouts.adminlte')

@section('title', 'Issue Book')
@section('page_title', 'Issue Book')
@section('page_subtitle', 'Issue a library book to a student or teacher.')

@section('content')

<div class="container-fluid librarian-issue-create">

    <style>
        .librarian-issue-create .form-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        }

        .librarian-issue-create .form-label {
            color: #344054;
            font-weight: 600;
            margin-bottom: 7px;
        }

        .librarian-issue-create .form-control,
        .librarian-issue-create .form-select {
            min-height: 44px;
            border: 1px solid #d0d5dd;
            border-radius: 7px;
            box-shadow: none;
            background-color: #fff;
            color: #344054;
        }

        .librarian-issue-create textarea.form-control {
            background-color: #fff !important;
            color: #344054 !important;
            min-height: 100px;
            resize: vertical;
        }

        .librarian-issue-create .form-control:focus,
        .librarian-issue-create .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, .12);
        }

        .librarian-issue-create .section-title {
            color: #1d2939;
            font-size: 15px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .librarian-issue-create .btn {
            min-height: 40px;
            border-radius: 7px;
            padding: 8px 17px;
            font-weight: 600;
        }

        .librarian-issue-create .borrower-group {
            display: none;
        }

        .librarian-issue-create .borrower-group.active {
            display: block;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-4">
        <div>
            <h4 class="fw-bold mb-1">Issue a Book</h4>
            <p class="text-muted mb-0">Select a book and the person borrowing it.</p>
        </div>

        <a href="{{ route('librarian.books.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Issues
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

    @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('librarian.books.store') }}" method="POST">
        @csrf

        {{-- Book Information --}}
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
                        <option value="">Choose a book</option>

                        @foreach ($books as $book)
                            <option value="{{ $book->id }}"
                                {{ old('book_id') == $book->id ? 'selected' : '' }}>
                                {{ $book->title }} — {{ $book->available_copies }} available
                            </option>
                        @endforeach
                    </select>

                    @if ($books->isEmpty())
                        <small class="text-danger">
                            No active books with available copies were found.
                        </small>
                    @endif

                    @error('book_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Borrower Information --}}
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
                            {{ old('borrower_type', 'student') === 'student' ? 'selected' : '' }}>
                            Student
                        </option>

                        <option value="teacher"
                            {{ old('borrower_type') === 'teacher' ? 'selected' : '' }}>
                            Teacher
                        </option>
                    </select>

                    @error('borrower_type')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-7 borrower-group {{ old('borrower_type', 'student') === 'student' ? 'active' : '' }}"
                     id="student_group">

                    <label for="student_id" class="form-label">
                        Select Student <span class="text-danger">*</span>
                    </label>

                    <select name="student_id" id="student_id" class="form-select">
                        <option value="">Choose a student</option>

                        @foreach ($students as $student)
                            <option value="{{ $student->id }}"
                                {{ old('student_id') == $student->id ? 'selected' : '' }}>
                                {{ $student->full_name }} — {{ $student->admission_number }}
                            </option>
                        @endforeach
                    </select>

                    @if ($students->isEmpty())
                        <small class="text-muted">No active students found.</small>
                    @endif

                    @error('student_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

                <div class="col-md-7 borrower-group {{ old('borrower_type') === 'teacher' ? 'active' : '' }}"
                     id="teacher_group">

                    <label for="teacher_id" class="form-label">
                        Select Teacher <span class="text-danger">*</span>
                    </label>

                    <select name="teacher_id" id="teacher_id" class="form-select">
                        <option value="">Choose a teacher</option>

                        @foreach ($teachers as $teacher)
                            <option value="{{ $teacher->id }}"
                                {{ old('teacher_id') == $teacher->id ? 'selected' : '' }}>
                                {{ $teacher->user->name ?? 'Unnamed Teacher' }} — {{ $teacher->employee_number }}
                            </option>
                        @endforeach
                    </select>

                    @if ($teachers->isEmpty())
                        <small class="text-muted">No active teachers found.</small>
                    @endif

                    @error('teacher_id')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Issue Details --}}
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
                           value="{{ old('issued_at', now()->toDateString()) }}"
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
                           value="{{ old('due_date', now()->addDays(14)->toDateString()) }}"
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
                              placeholder="Enter any additional information...">{{ old('notes') }}</textarea>

                    @error('notes')
                        <small class="text-danger">{{ $message }}</small>
                    @enderror
                </div>

            </div>
        </div>

        {{-- Form Actions --}}
        <div class="d-flex justify-content-end gap-2 mb-4">

            <a href="{{ route('librarian.books.index') }}" class="btn btn-outline-secondary">
                Cancel
            </a>

            <button type="submit" class="btn btn-primary"
                {{ $books->isEmpty() ? 'disabled' : '' }}>
                <i class="bi bi-journal-plus me-1"></i>
                Issue Book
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
