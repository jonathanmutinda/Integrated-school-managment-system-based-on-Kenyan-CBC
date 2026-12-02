
<style>
    .school-user-form .form-label {
        display: block;
        margin-bottom: 10px;
        font-weight: 700;
        color: #263445;
    }

    .school-user-form .form-control,
    .school-user-form .form-select {
        width: 100%;
        min-height: 48px;
        padding: 11px 14px;
        border: 1px solid #ced4da;
        border-radius: 7px;
        background-color: #fff;
        color: #263445;
        box-shadow: none;
    }

    .school-user-form .form-control:focus,
    .school-user-form .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .12);
    }

    .school-user-form .row {
        row-gap: 24px;
    }

    .school-user-form .form-actions {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-top: 32px;
        padding-top: 22px;
        border-top: 1px solid #e9ecef;
    }

    .school-user-form .btn-create,
    .school-user-form .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 46px;
        padding: 11px 26px;
        border-radius: 7px;
        font-weight: 600;
        text-decoration: none;
        opacity: 1 !important;
    }

    .school-user-form .btn-create {
        background-color: #0d6efd !important;
        color: #fff !important;
        border: 1px solid #0d6efd !important;
    }

    .school-user-form .btn-create:hover {
        background-color: #0b5ed7 !important;
        color: #fff !important;
    }

    .school-user-form .btn-cancel {
        background-color: #fff !important;
        color: #495057 !important;
        border: 1px solid #adb5bd !important;
    }

    .school-user-form .btn-cancel:hover {
        background-color: #f1f3f5 !important;
        color: #212529 !important;
    }

    .school-user-form .invalid-feedback {
        display: block;
    }
</style>

@csrf

<div class="school-user-form">
    <div class="row g-3">

        <div class="col-md-6">
            <label class="form-label">Full Name *</label>
            <input type="text"
                   name="name"
                   class="form-control @error('name') is-invalid @enderror"
                   value="{{ old('name', $user->name ?? '') }}"
                   placeholder="Enter full name"
                   required>

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Email Address *</label>
            <input type="email"
                   name="email"
                   class="form-control @error('email') is-invalid @enderror"
                   value="{{ old('email', $user->email ?? '') }}"
                   placeholder="Enter email address"
                   required>

            @error('email')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Staff Role *</label>
            <select name="role" class="form-select" required>
                <option value="">Select Role</option>

                @foreach($roles as $role)
                    <option value="{{ $role }}"
                        @selected(old('role', $user->role ?? '') === $role)>
                        {{ ucfirst($role) }}
                    </option>
                @endforeach
            </select>

            @error('role')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Account Status *</label>
            <select name="is_active" class="form-select" required>
                <option value="1"
                    @selected((string) old('is_active', isset($user) ? (int) $user->is_active : 1) === '1')>
                    Active
                </option>

                <option value="0"
                    @selected((string) old('is_active', isset($user) ? (int) $user->is_active : 1) === '0')>
                    Inactive
                </option>
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">
                Password
                @if(!isset($user))
                    *
                @else
                    <span class="text-muted small">
                        (Leave blank to keep current password)
                    </span>
                @endif
            </label>

            <input type="password"
                   name="password"
                   class="form-control @error('password') is-invalid @enderror"
                   placeholder="Enter password"
                   autocomplete="new-password"
                   @if(!isset($user)) required @endif>

            @error('password')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-6">
            <label class="form-label">Confirm Password</label>
            <input type="password"
                   name="password_confirmation"
                   class="form-control"
                   placeholder="Confirm password"
                   autocomplete="new-password">
        </div>

    </div>

    <div class="form-actions">
        <button type="submit" class="btn-create">
            {{ $buttonText ?? 'Save User' }}
        </button>

        <a href="{{ route('admin.users.index') }}" class="btn-cancel">
            Cancel
        </a>
    </div>
</div>
