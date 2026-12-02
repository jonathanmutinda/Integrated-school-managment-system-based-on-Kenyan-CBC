@php
    $editing = isset($admission);
    $value = fn ($field, $default = '') => old($field, $editing ? ($admission->{$field} ?? $default) : $default);
@endphp

<div class="admission-form-grid">
    <div class="admission-section-heading">Learner information</div>

    <div class="admission-field">
        <label for="first_name">First name <span>*</span></label>
        <input id="first_name" name="first_name" value="{{ $value('first_name') }}" required>
        @error('first_name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-field">
        <label for="middle_name">Middle name</label>
        <input id="middle_name" name="middle_name" value="{{ $value('middle_name') }}">
        @error('middle_name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-field">
        <label for="last_name">Last name <span>*</span></label>
        <input id="last_name" name="last_name" value="{{ $value('last_name') }}" required>
        @error('last_name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-field">
        <label for="date_of_birth">Date of birth</label>
        <input type="date" id="date_of_birth" name="date_of_birth" value="{{ $value('date_of_birth', '') }}">
        @error('date_of_birth') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-field">
        <label for="gender">Gender</label>
        <select id="gender" name="gender">
            <option value="">Select gender</option>
            @foreach (['Male', 'Female', 'Other'] as $gender)
                <option value="{{ $gender }}" @selected($value('gender') === $gender)>{{ $gender }}</option>
            @endforeach
        </select>
        @error('gender') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-section-heading">Application details</div>

    <div class="admission-field">
        <label for="grade">Applying grade <span>*</span></label>
        <select id="grade" name="grade" required>
            <option value="">Select grade</option>
            @foreach (range(1, 10) as $grade)
                <option value="Grade {{ $grade }}" @selected($value('grade') === "Grade {$grade}")>Grade {{ $grade }}</option>
            @endforeach
        </select>
        @error('grade') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-field">
        <label for="stream">Preferred stream</label>
        <input id="stream" name="stream" value="{{ $value('stream') }}" placeholder="e.g. East, West">
        @error('stream') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-field">
        <label for="application_date">Application date <span>*</span></label>
        <input type="date" id="application_date" name="application_date"
               value="{{ $value('application_date', now()->toDateString()) }}" required>
        @error('application_date') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-section-heading">Parent / guardian information</div>

    <div class="admission-field">
        <label for="guardian_name">Guardian full name <span>*</span></label>
        <input id="guardian_name" name="guardian_name" value="{{ $value('guardian_name') }}" required>
        @error('guardian_name') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-field">
        <label for="guardian_phone">Guardian phone <span>*</span></label>
        <input id="guardian_phone" name="guardian_phone" value="{{ $value('guardian_phone') }}" required>
        @error('guardian_phone') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-field">
        <label for="guardian_email">Guardian email</label>
        <input type="email" id="guardian_email" name="guardian_email" value="{{ $value('guardian_email') }}">
        @error('guardian_email') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-field">
        <label for="previous_school">Previous school</label>
        <input id="previous_school" name="previous_school" value="{{ $value('previous_school') }}">
        @error('previous_school') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-field admission-field-full">
        <label for="guardian_address">Guardian address</label>
        <textarea id="guardian_address" name="guardian_address" rows="3">{{ $value('guardian_address') }}</textarea>
        @error('guardian_address') <small class="text-danger">{{ $message }}</small> @enderror
    </div>

    <div class="admission-field admission-field-full">
        <label for="remarks">Additional notes</label>
        <textarea id="remarks" name="remarks" rows="3">{{ $value('remarks') }}</textarea>
        @error('remarks') <small class="text-danger">{{ $message }}</small> @enderror
    </div>
</div>

<div class="admission-form-actions">
    <button type="reset" class="btn btn-light">Reset</button>
    <div>
        <a href="{{ route('admin.admissions.index') }}" class="btn btn-outline-secondary">Cancel</a>
        <button type="submit" class="btn btn-primary">{{ $buttonText ?? 'Save Application' }}</button>
    </div>
</div>
