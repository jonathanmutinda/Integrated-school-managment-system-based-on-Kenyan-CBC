
@php
    $currentSubject = $subject ?? null;

    $selectedGrades = old(
        'grades',
        $currentSubject?->grades ?? []
    );

    $selectedGrades = is_array($selectedGrades)
        ? array_map('intval', $selectedGrades)
        : [];

    $grades = $grades ?? range(1, 10);
@endphp

<div class="subject-form-body">

    {{-- SECTION HEADING --}}
    <div class="subject-form-section mb-4">
        <h2>Subject Information</h2>
        <p>
            Enter the subject details and select all grades where this subject is taught.
        </p>
    </div>

    <div class="row g-4">

        {{-- SUBJECT CODE --}}
        <div class="col-md-6">
            <label for="code" class="form-label fw-semibold">
                Subject Code <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                id="code"
                name="code"
                value="{{ old('code', $currentSubject?->code) }}"
                class="form-control @error('code') is-invalid @enderror"
                placeholder="e.g. MAT001"
                maxlength="50"
                required
            >

            @error('code')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- SUBJECT NAME --}}
        <div class="col-md-6">
            <label for="name" class="form-label fw-semibold">
                Subject Name <span class="text-danger">*</span>
            </label>

            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $currentSubject?->name) }}"
                class="form-control @error('name') is-invalid @enderror"
                placeholder="e.g. Mathematics"
                required
            >

            @error('name')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- SUBJECT CATEGORY --}}
        <div class="col-md-6">
            <label for="category" class="form-label fw-semibold">
                Subject Category <span class="text-danger">*</span>
            </label>

            <select
                id="category"
                name="category"
                class="form-select @error('category') is-invalid @enderror"
                required
            >
                <option value="">Select category</option>

                <option
                    value="core"
                    @selected(old('category', $currentSubject?->category) === 'core')
                >
                    Core
                </option>

                <option
                    value="optional"
                    @selected(old('category', $currentSubject?->category) === 'optional')
                >
                    Optional
                </option>

                <option
                    value="pre-tech training"
                    @selected(old('category', $currentSubject?->category) === 'pre-tech training')
                >
                    Pre-tech Training
                </option>
            </select>

            @error('category')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- SUBJECT STATUS --}}
        <div class="col-md-6">
            <label for="is_active" class="form-label fw-semibold">
                Subject Status
            </label>

            <select
                id="is_active"
                name="is_active"
                class="form-select @error('is_active') is-invalid @enderror"
                required
            >
                <option
                    value="1"
                    @selected((string) old('is_active', $currentSubject?->is_active ?? 1) === '1')
                >
                    Active
                </option>

                <option
                    value="0"
                    @selected((string) old('is_active', $currentSubject?->is_active ?? 1) === '0')
                >
                    Inactive
                </option>
            </select>

            @error('is_active')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        {{-- APPLICABLE GRADES --}}
        <div class="col-12">

            <label class="form-label fw-semibold">
                Applicable Grades <span class="text-danger">*</span>
            </label>

            <p class="subject-help text-muted mb-3">
                Select all grades where this subject is taught.
                You can select multiple grades for one subject.
            </p>

            <div class="subject-grade-grid">

                @foreach($grades as $grade)
                    <label
                        class="subject-grade-option"
                        for="grade_{{ $grade }}"
                    >
                        <input
                            type="checkbox"
                            id="grade_{{ $grade }}"
                            name="grades[]"
                            value="{{ $grade }}"
                            @checked(in_array((int) $grade, $selectedGrades, true))
                        >

                        <span>Grade {{ $grade }}</span>
                    </label>
                @endforeach

            </div>

            @error('grades')
                <div class="text-danger small mt-2">
                    {{ $message }}
                </div>
            @enderror

            @error('grades.*')
                <div class="text-danger small mt-2">
                    {{ $message }}
                </div>
            @enderror

        </div>

    </div>
</div>


{{-- FORM FOOTER --}}
<div class="subject-form-footer mt-4 pt-3 border-top">

    <button
        type="reset"
        class="btn btn-outline-secondary px-4 py-2"
    >
        Reset
    </button>

    <div class="subject-form-actions d-flex gap-2">

        <a
            href="{{ route('admin.subjects.index') }}"
            class="btn btn-outline-secondary px-4 py-2"
        >
            Cancel
        </a>

        <button
            type="submit"
            class="btn btn-primary px-4 py-2 fw-semibold"
            style="background-color: #0d6efd; color: #ffffff; border: 1px solid #0d6efd; min-width: 150px;"
        >
            <i class="bi bi-check-circle me-1"></i>
            {{ $buttonText ?? 'Save Subject' }}
        </button>

    </div>
</div>
