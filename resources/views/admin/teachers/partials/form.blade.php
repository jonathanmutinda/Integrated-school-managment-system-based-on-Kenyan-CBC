
@php
    $editing = isset($teacher);

    $selectedSubjects = old(
        'subjects',
        $editing ? $teacher->subjects->pluck('id')->all() : []
    );
@endphp

{{-- Teacher Form Fields --}}
<div class="teacher-form-grid">

    {{-- Staff Number --}}
    <div class="teacher-form-field">
        <label for="employee_number">
            Staff Number <span>*</span>
        </label>

        <input
            id="employee_number"
            name="employee_number"
            type="text"
            required
            value="{{ old('employee_number', $teacher->employee_number ?? '') }}"
            placeholder="e.g. TCH001"
        >

        @error('employee_number')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Full Name --}}
    <div class="teacher-form-field">
        <label for="name">
            Full Name <span>*</span>
        </label>

        <input
            id="name"
            name="name"
            type="text"
            required
            value="{{ old('name', $teacher->user->name ?? '') }}"
            placeholder="Enter teacher's full name"
        >

        @error('name')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Login Email --}}
    <div class="teacher-form-field">
        <label for="email">
            Email Address <span>*</span>
        </label>

        <input
            id="email"
            type="email"
            name="email"
            required
            autocomplete="email"
            value="{{ old('email', $teacher->user->email ?? '') }}"
            placeholder="teacher@example.com"
        >

        <small class="field-help">
            This email address will be used by the teacher to log in.
        </small>

        @error('email')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Phone Number --}}
    <div class="teacher-form-field">
        <label for="phone">Phone Number</label>

        <input
            id="phone"
            name="phone"
            type="text"
            value="{{ old('phone', $teacher->phone ?? '') }}"
            placeholder="Enter phone number"
        >

        @error('phone')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Gender --}}
    <div class="teacher-form-field">
        <label for="gender">Gender</label>

        <select id="gender" name="gender">
            <option value="">Select gender</option>

            <option value="male" @selected(old('gender', $teacher->gender ?? '') === 'male')>
                Male
            </option>

            <option value="female" @selected(old('gender', $teacher->gender ?? '') === 'female')>
                Female
            </option>

            <option value="other" @selected(old('gender', $teacher->gender ?? '') === 'other')>
                Other
            </option>
        </select>

        @error('gender')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Employment Date --}}
    <div class="teacher-form-field">
        <label for="hire_date">Employment Date</label>

        <input
            id="hire_date"
            type="date"
            name="hire_date"
            value="{{ old('hire_date', isset($teacher) && $teacher->hire_date ? $teacher->hire_date->format('Y-m-d') : '') }}"
        >

        @error('hire_date')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Assigned Class --}}
    <div class="teacher-form-field">
        <label for="assigned_class">
            Assigned Class <span>*</span>
        </label>

        <select id="assigned_class" name="assigned_class" required>
            <option value="">Select class</option>

            @foreach(range(1, 10) as $grade)
                <option
                    value="Grade {{ $grade }}"
                    @selected(old('assigned_class', $teacher->assigned_class ?? '') === "Grade {$grade}")
                >
                    Grade {{ $grade }}
                </option>
            @endforeach
        </select>

        @error('assigned_class')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Employment Status --}}
    <div class="teacher-form-field">
        <label for="employment_status">
            Employment Status <span>*</span>
        </label>

        <select id="employment_status" name="employment_status" required>
            <option
                value="active"
                @selected(old('employment_status', $teacher->employment_status ?? 'active') === 'active')
            >
                Active
            </option>

            <option
                value="onleave"
                @selected(old('employment_status', $teacher->employment_status ?? '') === 'onleave')
            >
                On Leave
            </option>

            <option
                value="inactive"
                @selected(old('employment_status', $teacher->employment_status ?? '') === 'inactive')
            >
                Inactive
            </option>
        </select>

        @error('employment_status')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Assigned Subjects --}}
    <div class="teacher-form-field">
        <label for="subjects">
            Assigned Subjects
            @unless($editing)
                <span>*</span>
            @endunless
        </label>

        <select
            id="subjects"
            name="subjects[]"
            multiple
            size="5"
            @unless($editing) required @endunless
        >
            @foreach($subjects as $subject)
                <option
                    value="{{ $subject->id }}"
                    @selected(in_array($subject->id, $selectedSubjects))
                >
                    {{ $subject->name }}
                </option>
            @endforeach
        </select>

        <small class="field-help">
            Hold Ctrl (Windows) or Command (Mac) to select multiple subjects.
        </small>

        @error('subjects')
            <small class="field-error">{{ $message }}</small>
        @enderror

        @error('subjects.*')
            <small class="field-error">{{ $message }}</small>
        @enderror
    </div>

    {{-- Password Fields --}}
    @if(!$editing)

        <div class="teacher-form-field">
            <label for="password">
                Login Password <span>*</span>
            </label>

            <input
                id="password"
                type="password"
                name="password"
                required
                autocomplete="new-password"
                placeholder="Create a secure password"
            >

            <small class="field-help">
                This will be the teacher's initial login password.
            </small>

            @error('password')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="teacher-form-field">
            <label for="password_confirmation">
                Confirm Password <span>*</span>
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                required
                autocomplete="new-password"
                placeholder="Repeat the password"
            >
        </div>

    @else

        <div class="teacher-form-field">
            <label for="password">New Login Password</label>

            <input
                id="password"
                type="password"
                name="password"
                autocomplete="new-password"
                placeholder="Leave blank to keep current password"
            >

            <small class="field-help">
                Leave blank if you do not want to change the password.
            </small>

            @error('password')
                <small class="field-error">{{ $message }}</small>
            @enderror
        </div>

        <div class="teacher-form-field">
            <label for="password_confirmation">
                Confirm New Password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                autocomplete="new-password"
                placeholder="Repeat the new password"
            >
        </div>

    @endif

</div>

{{-- Form Actions --}}
<div class="teacher-form-actions">

    <button type="reset" class="teacher-form-reset">
        Reset
    </button>

    <div class="teacher-form-actions-right">

        <a href="{{ route('admin.teachers.index') }}" class="teacher-form-cancel">
            Cancel
        </a>

        <button type="submit" class="teacher-form-save">
            {{ $editing ? 'Update Teacher' : 'Save Teacher' }}
        </button>

    </div>

</div>

{{-- Form Styling --}}
<style>
.teacher-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 22px 20px;
}

.teacher-form-field {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.teacher-form-field label {
    font-size: 13px;
    font-weight: 600;
    color: #34445d;
    margin-bottom: 8px;
}

.teacher-form-field label span {
    color: #dc2626;
}

.teacher-form-field input,
.teacher-form-field select {
    width: 100%;
    min-height: 43px;
    border: 1px solid #dce3ec;
    border-radius: 7px;
    padding: 10px 12px;
    color: #334155;
    background: #fff;
    outline: none;
    font-size: 13px;
}

.teacher-form-field input:focus,
.teacher-form-field select:focus {
    border-color: #7da7fa;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .08);
}

.teacher-form-field select[multiple] {
    height: auto;
}

.field-error {
    color: #dc2626;
    margin-top: 5px;
    font-size: 12px;
}

.field-help {
    color: #8a96a8;
    font-size: 11px;
    margin-top: 6px;
}

.teacher-form-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 12px;
    margin-top: 30px;
    padding-top: 22px;
    border-top: 1px solid #edf1f6;
}

.teacher-form-actions-right {
    display: flex;
    align-items: center;
    gap: 10px;
}

.teacher-form-reset,
.teacher-form-cancel,
.teacher-form-save {
    padding: 10px 16px;
    border-radius: 7px;
    font-size: 13px;
    font-weight: 600;
    cursor: pointer;
    text-decoration: none;
}

.teacher-form-reset,
.teacher-form-cancel {
    background: #fff;
    color: #475569;
    border: 1px solid #dce3ec;
}

.teacher-form-save {
    background: #2563eb;
    color: #fff;
    border: 1px solid #2563eb;
}

.teacher-form-save:hover {
    background: #1d4ed8;
}

@media (max-width: 650px) {
    .teacher-form-grid {
        grid-template-columns: 1fr;
    }

    .teacher-form-actions {
        align-items: stretch;
        flex-wrap: wrap;
    }

    .teacher-form-actions-right {
        margin-left: auto;
    }
}
</style>
