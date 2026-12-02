
{{-- Personal Information --}}

<div class="mb-3">
    <label for="admission_number" class="form-label">Admission Number *</label>
    <input
        type="text"
        id="admission_number"
        name="admission_number"
        class="form-control @error('admission_number') is-invalid @enderror"
        value="{{ old('admission_number', $student->admission_number) }}"
        required
    >
    @error('admission_number')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row">
    <div class="col-md-4 mb-3">
        <label for="first_name" class="form-label">First Name *</label>
        <input type="text" id="first_name" name="first_name"
               class="form-control @error('first_name') is-invalid @enderror"
               value="{{ old('first_name', $student->first_name) }}" required>
        @error('first_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="middle_name" class="form-label">Middle Name</label>
        <input type="text" id="middle_name" name="middle_name"
               class="form-control @error('middle_name') is-invalid @enderror"
               value="{{ old('middle_name', $student->middle_name) }}">
        @error('middle_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-4 mb-3">
        <label for="last_name" class="form-label">Last Name *</label>
        <input type="text" id="last_name" name="last_name"
               class="form-control @error('last_name') is-invalid @enderror"
               value="{{ old('last_name', $student->last_name) }}" required>
        @error('last_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="admission_date" class="form-label">Admission Date *</label>
        <input type="date" id="admission_date" name="admission_date"
               class="form-control @error('admission_date') is-invalid @enderror"
               value="{{ old('admission_date', now()->toDateString()) }}" required>
        @error('admission_date')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="date_of_birth" class="form-label">Date of Birth</label>
        <input type="date" id="date_of_birth" name="date_of_birth"
               max="{{ now()->toDateString() }}"
               class="form-control @error('date_of_birth') is-invalid @enderror"
               value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}">
        @error('date_of_birth')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="gender" class="form-label">Gender</label>
        <select id="gender" name="gender"
                class="form-select @error('gender') is-invalid @enderror">
            <option value="">Select gender</option>
            <option value="Male" @selected(old('gender', $student->gender) === 'Male')>Male</option>
            <option value="Female" @selected(old('gender', $student->gender) === 'Female')>Female</option>
            <option value="Other" @selected(old('gender', $student->gender) === 'Other')>Other</option>
        </select>
        @error('gender')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="is_active" class="form-label">Student Status</label>
        <input type="hidden" name="is_active" value="0">

        <div class="form-check form-switch mt-2">
            <input type="checkbox"
                   class="form-check-input"
                   id="is_active"
                   name="is_active"
                   value="1"
                   @checked((bool) old('is_active', $student->exists ? $student->is_active : true))>
            <label for="is_active" class="form-check-label">
                Active student
            </label>
        </div>
        @error('is_active')
            <div class="text-danger small">{{ $message }}</div>
        @enderror
    </div>
</div>

<hr class="my-4">

{{-- Academic Information --}}

<h5 class="mb-3">Academic Information</h5>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="grade" class="form-label">Grade *</label>
        <select id="grade" name="grade"
                class="form-select @error('grade') is-invalid @enderror" required>
            <option value="">Select grade</option>
            @foreach (range(1, 10) as $grade)
                <option value="{{ $grade }}"
                    @selected((string) old('grade', $student->grade) === (string) $grade)>
                    Grade {{ $grade }}
                </option>
            @endforeach
        </select>
        @error('grade')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="stream" class="form-label">Stream / Class</label>
        <input type="text" id="stream" name="stream"
               class="form-control @error('stream') is-invalid @enderror"
               value="{{ old('stream', $student->stream) }}"
               placeholder="e.g. East, West or A">
        @error('stream')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<hr class="my-4">

{{-- Fee Information --}}

<h5 class="mb-3">Fee Information</h5>

<div class="mb-3">
    <label for="fee_structure_id" class="form-label">
        Select Fee Structure *
    </label>

    <select name="fee_structure_id"
            id="fee_structure_id"
            class="form-select @error('fee_structure_id') is-invalid @enderror"
            required>
        <option value="">Select a published fee structure</option>

        @foreach ($feeStructures as $structure)
            <option value="{{ $structure->id }}"
                    data-grade="{{ $structure->grade }}"
                    data-stream="{{ $structure->stream }}"
                    data-year="{{ $structure->academic_year }}"
                    data-term="{{ $structure->term }}"
                    data-total="{{ $structure->total_amount }}"
                    @selected(old('fee_structure_id') == $structure->id)>
                {{ $structure->name }}
                — Grade {{ $structure->grade }}
                — {{ $structure->academic_year }}
                — {{ $structure->term }}
                — KSh {{ number_format($structure->total_amount, 2) }}
            </option>
        @endforeach
    </select>

    @error('fee_structure_id')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror

    <small class="text-muted">
        Only published fee structures for your school are available.
    </small>
</div>

<div class="mb-3" id="fee_structure_summary" style="display: none;">
    <div class="p-3 border rounded bg-light">
        <h6 class="fw-semibold mb-3">Selected Fee Structure Summary</h6>

        <div class="row g-3">
            <div class="col-md-4">
                <small class="text-muted">Academic Year</small>
                <div id="fee_year" class="fw-semibold">—</div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">Term</small>
                <div id="fee_term" class="fw-semibold">—</div>
            </div>

            <div class="col-md-4">
                <small class="text-muted">Total Fees</small>
                <div id="fee_total" class="fw-bold text-primary">—</div>
            </div>
        </div>
    </div>
</div>

<hr class="my-4">

{{-- Guardian Information --}}

<h5 class="mb-3">Guardian Information</h5>

<div class="row">
    <div class="col-md-6 mb-3">
        <label for="guardian_name" class="form-label">Guardian Name</label>
        <input type="text" id="guardian_name" name="guardian_name"
               class="form-control @error('guardian_name') is-invalid @enderror"
               value="{{ old('guardian_name', $student->guardian_name) }}">
        @error('guardian_name')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="guardian_phone" class="form-label">Guardian Phone</label>
        <input type="tel" id="guardian_phone" name="guardian_phone"
               class="form-control @error('guardian_phone') is-invalid @enderror"
               value="{{ old('guardian_phone', $student->guardian_phone) }}">
        @error('guardian_phone')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="guardian_email" class="form-label">Guardian Email</label>
        <input type="email" id="guardian_email" name="guardian_email"
               class="form-control @error('guardian_email') is-invalid @enderror"
               value="{{ old('guardian_email', $student->guardian_email) }}">
        @error('guardian_email')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-12 mb-3">
        <label for="home_address" class="form-label">Home Address</label>
        <textarea id="home_address" name="home_address" rows="3"
                  class="form-control @error('home_address') is-invalid @enderror">{{ old('home_address', $student->home_address) }}</textarea>
        @error('home_address')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>

<hr class="my-4">

{{-- Form Actions --}}

<div class="d-flex gap-2 flex-wrap">
    <button type="submit" class="btn btn-primary">
        <i class="bi bi-check-lg me-1"></i>
        {{ $submitLabel }}
    </button>

    <a href="{{ route('reception.students.index') }}"
       class="btn btn-outline-secondary">
        Cancel
    </a>
</div>
