
@extends('layouts.adminlte')

@section('title', 'Add Teacher')

@section('content')
<div class="teacher-page">

    {{-- Breadcrumb --}}
    <div class="teacher-breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <span>/</span>
        <a href="{{ route('admin.teachers.index') }}">Teachers</a>
        <span>/</span>
        <span>Add Teacher</span>
    </div>

    {{-- Page heading --}}
    <div class="teacher-page-header">
        <div>
            <div class="teacher-eyebrow">SCHOOL ADMINISTRATION</div>
            <h1>Add Teacher</h1>
            <p>Register a teacher and manage employment details.</p>
        </div>
    </div>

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

    {{-- Teacher registration form --}}
    <form action="{{ route('admin.teachers.store') }}"
          method="POST"
          class="teacher-form">

        @csrf

        {{-- Teacher information --}}
        <div class="teacher-form-card">

            <div class="teacher-form-heading">
                <div>
                    <h2>Teacher Information</h2>
                    <p>
                        Fields marked with
                        <span class="required-star">*</span>
                        are required.
                    </p>
                </div>
            </div>

            <div class="teacher-form-grid">

                {{-- Staff Number --}}
                <div class="teacher-field">
                    <label for="employee_number">
                        Staff Number <span class="required-star">*</span>
                    </label>

                    <input
                        type="text"
                        id="employee_number"
                        name="employee_number"
                        value="{{ old('employee_number') }}"
                        placeholder="e.g. TCH001"
                        class="form-control"
                        required
                    >
                </div>

                {{-- Full Name --}}
                <div class="teacher-field">
                    <label for="name">
                        Full Name <span class="required-star">*</span>
                    </label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Enter teacher's full name"
                        class="form-control"
                        autocomplete="name"
                        required
                    >
                </div>

                {{-- Email --}}
                <div class="teacher-field">
                    <label for="email">
                        Email Address <span class="required-star">*</span>
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="teacher@example.com"
                        class="form-control"
                        autocomplete="email"
                        required
                    >
                </div>

                {{-- Phone --}}
                <div class="teacher-field">
                    <label for="phone">Phone Number</label>

                    <input
                        type="tel"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="Enter phone number"
                        class="form-control"
                        autocomplete="tel"
                    >
                </div>

                {{-- Gender --}}
                <div class="teacher-field">
                    <label for="gender">
                        Gender <span class="required-star">*</span>
                    </label>

                    <select
                        id="gender"
                        name="gender"
                        class="form-select"
                        required
                    >
                        <option value="">Select gender</option>

                        <option value="male" @selected(old('gender') === 'male')>
                            Male
                        </option>

                        <option value="female" @selected(old('gender') === 'female')>
                            Female
                        </option>

                        <option value="other" @selected(old('gender') === 'other')>
                            Other
                        </option>
                    </select>
                </div>

                {{-- Assigned Subjects - Multiple Selection --}}
                <div class="teacher-field teacher-subject-field">
                    <label for="subjects">
                        Assigned Subjects
                        <span class="required-star">*</span>
                    </label>

                    <select
                        id="subjects"
                        name="subjects[]"
                        class="form-select"
                        multiple
                        size="6"
                        required
                    >
                        @foreach ($subjects as $subject)
                            <option
                                value="{{ $subject->id }}"
                                @selected(in_array(
                                    $subject->id,
                                    old('subjects', [])
                                ))
                            >
                                {{ $subject->name }}
                                @if ($subject->code)
                                    ({{ $subject->code }})
                                @endif
                            </option>
                        @endforeach
                    </select>

                    <small class="text-muted">
                        Select one or more subjects. Hold Ctrl on Windows
                        or Command on Mac to select multiple subjects.
                    </small>

                    @if ($subjects->isEmpty())
                        <small class="text-danger">
                            No active subjects are available for your school.
                            Add subjects first.
                        </small>
                    @endif
                </div>

                {{-- Assigned Class --}}
                <div class="teacher-field">
                    <label for="assigned_class">
                        Assigned Class <span class="required-star">*</span>
                    </label>

                    <select
                        id="assigned_class"
                        name="assigned_class"
                        class="form-select"
                        required
                    >
                        <option value="">Select class or grade</option>

                        @for ($grade = 1; $grade <= 10; $grade++)
                            <option
                                value="Grade {{ $grade }}"
                                @selected(old('assigned_class') === "Grade {$grade}")
                            >
                                Grade {{ $grade }}
                            </option>
                        @endfor
                    </select>
                </div>

                {{-- Employment Date --}}
                <div class="teacher-field">
                    <label for="hire_date">Employment Date</label>

                    <input
                        type="date"
                        id="hire_date"
                        name="hire_date"
                        value="{{ old('hire_date') }}"
                        class="form-control"
                    >
                </div>

                {{-- Employment Status --}}
                <div class="teacher-field">
                    <label for="employment_status">
                        Employment Status
                        <span class="required-star">*</span>
                    </label>

                    <select
                        id="employment_status"
                        name="employment_status"
                        class="form-select"
                        required
                    >
                        <option value="">Select status</option>

                        <option
                            value="active"
                            @selected(old('employment_status', 'active') === 'active')
                        >
                            Active
                        </option>

                        <option
                            value="onleave"
                            @selected(old('employment_status') === 'onleave')
                        >
                            On Leave
                        </option>

                        <option
                            value="inactive"
                            @selected(old('employment_status') === 'inactive')
                        >
                            Inactive
                        </option>
                    </select>
                </div>

            </div>
        </div>

        {{-- Login Credentials --}}
        <div class="teacher-form-card mt-4">

            <div class="teacher-form-heading">
                <div>
                    <h2>Login Credentials</h2>
                    <p>
                        Create login details the teacher will use to
                        access the teacher dashboard.
                    </p>
                </div>
            </div>

            <div class="teacher-form-grid">

                {{-- Password --}}
                <div class="teacher-field">
                    <label for="password">
                        Password <span class="required-star">*</span>
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-control"
                        placeholder="Enter temporary password"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >
                </div>

                {{-- Confirm Password --}}
                <div class="teacher-field">
                    <label for="password_confirmation">
                        Confirm Password
                        <span class="required-star">*</span>
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        class="form-control"
                        placeholder="Confirm teacher password"
                        autocomplete="new-password"
                        minlength="8"
                        required
                    >
                </div>

            </div>

            <small class="text-muted d-block mt-3">
                The teacher will use the email address entered above
                and this password to log in.
            </small>

        </div>

        {{-- Form Actions --}}
        <div class="teacher-form-actions">

            <button type="reset" class="teacher-btn teacher-btn-reset">
                <i class="bi bi-arrow-counterclockwise"></i>
                Reset
            </button>

            <div class="teacher-action-right">

                <a href="{{ route('admin.teachers.index') }}"
                   class="teacher-btn teacher-btn-cancel">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="teacher-btn teacher-btn-save"
                    @disabled($subjects->isEmpty())
                >
                    <i class="bi bi-check2-circle"></i>
                    Save Teacher
                </button>

            </div>
        </div>

    </form>

</div>
@endsection


@push('styles')
<style>
    .teacher-page {
        padding: 8px 4px 28px;
        color: #24334d;
    }

    .teacher-breadcrumb {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        gap: 10px;
        margin: 0 0 18px;
        color: #8190a8;
        font-size: 13px;
    }

    .teacher-breadcrumb a {
        color: #1769e8;
        text-decoration: none;
    }

    .teacher-breadcrumb a:hover {
        text-decoration: underline;
    }

    .teacher-page-header {
        padding: 22px 24px;
        margin-bottom: 22px;
        background: #fff;
        border: 1px solid #e5ebf4;
        border-radius: 12px;
    }

    .teacher-eyebrow {
        margin-bottom: 5px;
        color: #5879a8;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .08em;
    }

    .teacher-page-header h1 {
        margin: 0 0 6px;
        color: #182b49;
        font-size: 26px;
        font-weight: 700;
    }

    .teacher-page-header p {
        margin: 0;
        color: #72819a;
        font-size: 14px;
    }

    .teacher-form-card {
        padding: 24px;
        background: #fff;
        border: 1px solid #e4eaf3;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(30, 50, 80, .035);
    }

    .teacher-form-heading {
        padding-bottom: 18px;
        margin-bottom: 22px;
        border-bottom: 1px solid #edf1f7;
    }

    .teacher-form-heading h2 {
        margin: 0 0 6px;
        color: #203451;
        font-size: 17px;
        font-weight: 700;
    }

    .teacher-form-heading p {
        margin: 0;
        color: #8793a6;
        font-size: 12px;
    }

    .required-star {
        color: #e5394f;
    }

    .teacher-form-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 22px 24px;
    }

    .teacher-field {
        min-width: 0;
    }

    .teacher-field label {
        display: block;
        margin-bottom: 8px;
        color: #33445e;
        font-size: 13px;
        font-weight: 600;
    }

    .teacher-field .form-control,
    .teacher-field .form-select {
        width: 100%;
        min-height: 44px;
        padding: 10px 13px;
        color: #273954;
        background-color: #fff;
        border: 1px solid #dce4ef;
        border-radius: 7px;
        font-size: 13px;
        box-shadow: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .teacher-field .form-control::placeholder {
        color: #a0aabc;
        opacity: 1;
    }

    .teacher-field .form-control:focus,
    .teacher-field .form-select:focus {
        border-color: #3981f6;
        box-shadow: 0 0 0 3px rgba(57, 129, 246, .12);
    }

    /* Multiple subject selection */
    .teacher-field select[multiple] {
        min-height: 150px;
        padding: 8px;
        cursor: pointer;
    }

    .teacher-field select[multiple] option {
        padding: 8px 10px;
        border-radius: 4px;
    }

    .teacher-field select[multiple] option:checked {
        background: #1769e8 linear-gradient(#1769e8, #1769e8);
        color: #fff;
    }

    .teacher-field small {
        display: block;
        margin-top: 7px;
        font-size: 12px;
    }

    .teacher-form-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-top: 22px;
        padding: 18px 20px;
        background: #fff;
        border: 1px solid #e4eaf3;
        border-radius: 12px;
    }

    .teacher-action-right {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 12px;
    }

    .teacher-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        min-height: 40px;
        padding: 9px 17px;
        border: 1px solid transparent;
        border-radius: 7px;
        font-size: 13px;
        font-weight: 600;
        text-decoration: none;
        cursor: pointer;
        transition: background-color .2s, border-color .2s, color .2s;
    }

    .teacher-btn-reset {
        color: #3e526f;
        background: #fff;
        border-color: #d5deea;
    }

    .teacher-btn-reset:hover {
        color: #1c2f4a;
        background: #f1f5fa;
    }

    .teacher-btn-cancel {
        color: #40516b;
        background: #fff;
        border-color: #d5deea;
    }

    .teacher-btn-cancel:hover {
        color: #1d2e49;
        background: #f1f5fa;
    }

    .teacher-btn-save {
        color: #fff;
        background: #1769e8;
        border-color: #1769e8;
    }

    .teacher-btn-save:hover {
        color: #fff;
        background: #0e55c5;
        border-color: #0e55c5;
    }

    .teacher-btn-save:disabled {
        cursor: not-allowed;
        opacity: .55;
    }

    @media (max-width: 767px) {
        .teacher-form-grid {
            grid-template-columns: 1fr;
            gap: 18px;
        }

        .teacher-form-card {
            padding: 18px;
        }

        .teacher-form-actions {
            align-items: stretch;
            flex-direction: column;
        }

        .teacher-action-right {
            width: 100%;
        }

        .teacher-action-right .teacher-btn {
            flex: 1;
        }
    }
</style>
@endpush
