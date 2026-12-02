@extends('layouts.adminlte')

@section('content')
<div class="container-fluid student-create-page">
    <div class="mb-4">
        <h1>Register New Student</h1>
        <p class="student-page-description">
    Add student, academic and guardian information.
</p>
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

    <form action="{{ route('admin.students.store') }}" method="POST">
        @csrf

       
{{-- Personal Information --}}
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Personal Information</h5>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label">First Name *</label>
                <input type="text" name="first_name"
                       value="{{ old('first_name') }}"
                       class="form-control" required>
            </div>

            <div class="col-md-4">
                <label class="form-label">Middle Name</label>
                <input type="text" name="middle_name"
                       value="{{ old('middle_name') }}"
                       class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label">Last Name *</label>
                <input type="text" name="last_name"
                       value="{{ old('last_name') }}"
                       class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Date of Birth *</label>
                <input type="date" name="date_of_birth"
                       value="{{ old('date_of_birth') }}"
                       class="form-control" required>
            </div>

            <div class="col-md-6">
                <label class="form-label">Gender *</label>
                <select name="gender" class="form-select" required>
                    <option value="">Select gender</option>
                    <option value="Male" @selected(old('gender') === 'Male')>Male</option>
                    <option value="Female" @selected(old('gender') === 'Female')>Female</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label">Student Status *</label>
                <select name="is_active" class="form-select" required>
                    <option value="1" @selected(old('is_active', '1') == '1')>Active</option>
                    <option value="0" @selected(old('is_active') == '0')>Inactive</option>
                </select>
            </div>

        </div>
    </div>  
</div>



       {{-- Academic Information --}}
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Academic Information</h5>
    </div>

    <div class="card-body">
        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label">Grade *</label>

                <select name="grade" id="grade" class="form-select" required>
                    <option value="">Select grade</option>

                    @foreach (range(1, 10) as $grade)
                        <option value="{{ $grade }}"
                            @selected((string) old('grade') === (string) $grade)>
                            Grade {{ $grade }}
                        </option>
                    @endforeach
                </select>

                @error('grade')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-4">
                <label for="stream" class="form-label">Stream / Class</label>

                <select name="stream" id="stream" class="form-select">
                    <option value="">Choose stream</option>
                    <option value="East" @selected(old('stream') === 'East')>East</option>
                    <option value="West" @selected(old('stream') === 'West')>West</option>
                </select>

                @error('stream')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Admission Date *</label>

                <input
                    type="date"
                    name="admission_date"
                    value="{{ old('admission_date', now()->toDateString()) }}"
                    class="form-control"
                    required
                >

                @error('admission_date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

        </div>
    </div>
</div>

{{-- Fee Information --}}
<div class="card mb-4">
    <div class="card-header">
        <h5 class="mb-0">Fee Information</h5>
    </div>

    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-12">
                <label class="form-label">
                    Select Fee Structure <span class="text-danger">*</span>
                </label>

                <select name="fee_structure_id"
                        id="fee_structure_id"
                        class="form-select"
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
                    <small class="text-danger">{{ $message }}</small>
                @enderror

                <small class="text-muted">
                    Only published fee structures for your school will be available.
                </small>
            </div>

            <div class="col-md-12" id="fee_structure_summary" style="display: none;">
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
        </div>
    </div>
</div>


        {{-- Guardian Information --}}
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="mb-0">Guardian Information</h5>
            </div>

            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label">Guardian Name *</label>
                        <input type="text" name="guardian_name"
                               value="{{ old('guardian_name') }}"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Guardian Phone *</label>
                        <input type="tel" name="guardian_phone"
                               value="{{ old('guardian_phone') }}"
                               class="form-control" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Guardian Email</label>
                        <input type="email" name="guardian_email"
                               value="{{ old('guardian_email') }}"
                               class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Home Address</label>
                        <textarea name="home_address" rows="3"
                                  class="form-control">{{ old('home_address') }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        {{-- Form Actions --}}
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 form-actions mb-4">
            <button type="reset" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-counterclockwise me-1"></i>
                Reset
            </button>

            <div class="d-flex gap-2">
                <a href="{{ route('admin.students.index') }}"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-outline-secondary">
                    <i class="bi bi-check-lg me-1"></i>
                         Save Student
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('styles')
<style>
.student-create-page {
    color: #1f2937;
    padding-bottom: 24px;
}

.student-create-page .page-heading {
    margin-bottom: 24px;
}

.student-create-page .card {
    border: 1px solid #e5e7eb;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, 0.04);
    overflow: hidden;
}

.student-create-page .card-header {
    background: #fff;
    border-bottom: 1px solid #e5e7eb;
    padding: 18px 22px;
}

.student-create-page .card-header h5 {
    font-size: 16px;
    font-weight: 600;
    margin: 0;
}

.student-create-page .card-body {
    padding: 24px;
}

.student-create-page .form-label {
    font-size: 13px;
    font-weight: 600;
    color: #374151;
    margin-bottom: 8px;
}

.student-create-page .form-control,
.student-create-page .form-select {
    min-height: 44px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    padding: 10px 12px;
    font-size: 14px;
    color: #1f2937;
    background-color: #fff;
    box-shadow: none;
}

.student-create-page textarea.form-control {
    min-height: 100px;
}

.student-create-page .form-control:focus,
.student-create-page .form-select:focus {
    border-color: #6b7280;
    box-shadow: 0 0 0 3px rgba(107, 114, 128, 0.12);
}

.student-create-page .btn {
    min-height: 42px;
    padding: 10px 20px;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
}
.student-create-page .student-page-description {
    color: #64748b !important;
    font-size: 15px;
    font-weight: 500;
    line-height: 1.6;
    margin-top: 8px;
    margin-bottom: 24px;
    opacity: 1 !important;
    display: block;
}
/* Add more space between student form fields */
.student-create-page .row.g-3,
.student-create-page .row.g-4 {
    --bs-gutter-x: 24px;
    --bs-gutter-y: 24px;
}

/* Separate each field from neighboring fields */
.student-create-page .form-label {
    display: block;
    margin-bottom: 10px;
}

.student-create-page .form-control,
.student-create-page .form-select {
    width: 100%;
    min-height: 46px;
    padding: 12px 16px;
    margin-bottom: 4px;
    border-radius: 8px;
    box-sizing: border-box;
}

/* Give each form section more internal space */
.student-create-page .card-body {
    padding: 28px;
}

/* Space between the information cards */
.student-create-page .card {
    margin-bottom: 28px;
}

.student-create-page .btn-dark {
    background: #111827;
    border-color: #111827;
}

.student-create-page .btn-dark:hover {
    background: #374151;
    border-color: #374151;
}

.student-create-page .form-actions {
    margin-top: 24px;
}

.student-create-page .text-danger {
    font-size: 12px;
}
.student-create-page,
.student-create-page .card,
.student-create-page .card-header,
.student-create-page .card-body,
.student-create-page .form-actions {
    background-color: #fff !important;
    color: #1f2937;
}
.student-create-page .form-control,
.student-create-page .form-select {
    width: 100%;
    min-height: 46px;
    padding: 12px 16px;
    margin-top: 4px;
    margin-bottom: 6px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    background-color: #fff;
    color: #1f2937;
    font-size: 14px;
    line-height: 1.5;
    box-shadow: none;
}

.student-create-page .form-control::placeholder {
    color: #9ca3af;
    opacity: 1;
}

.student-create-page .form-label {
    display: block;
    margin-bottom: 8px;
    font-size: 13px;
    font-weight: 600;
    color: #374151;
}

.student-create-page .form-control:focus,
.student-create-page .form-select:focus {
    border-color: #9ca3af;
    box-shadow: 0 0 0 3px rgba(107, 114, 128, 0.12);
    outline: none;
}

@media (max-width: 576px) {
    .student-create-page .card-body {
        padding: 16px;
    }

    .student-create-page .form-actions {
        align-items: stretch;
    }

    .student-create-page .form-actions .btn {
        padding-left: 12px;
        padding-right: 12px;
    }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const gradeInput = document.getElementById('grade');
    const streamInput = document.getElementById('stream');
    const feeSelect = document.getElementById('fee_structure_id');

    const summary = document.getElementById('fee_structure_summary');
    const yearDisplay = document.getElementById('fee_year');
    const termDisplay = document.getElementById('fee_term');
    const totalDisplay = document.getElementById('fee_total');

    if (!gradeInput || !streamInput || !feeSelect) {
        return;
    }

    const options = Array.from(feeSelect.options).slice(1);

    function updateFeeStructures() {
        const grade = gradeInput.value;
        const stream = streamInput.value.trim().toLowerCase();
        const previousValue = feeSelect.value;

        options.forEach(option => {
            const optionGrade = option.dataset.grade;
            const optionStream = (option.dataset.stream || '').trim().toLowerCase();

            const normalizeGrade = value => String(value || '')
    .trim()
    .toLowerCase()
    .replace(/^grade\s*/, '');

const gradeMatches = !grade ||
    normalizeGrade(optionGrade) === normalizeGrade(grade);
            const streamMatches = !stream || !optionStream || optionStream === stream;

            option.hidden = !(gradeMatches && streamMatches);
            option.disabled = !(gradeMatches && streamMatches);
        });

        const selectedOption = options.find(option =>
            option.value === previousValue &&
            !option.disabled
        );

        if (!selectedOption) {
            feeSelect.value = '';
        }

        updateSummary();
    }

    function updateSummary() {
        const selected = feeSelect.options[feeSelect.selectedIndex];

        if (!selected || !selected.value) {
            summary.style.display = 'none';
            return;
        }

        yearDisplay.textContent = selected.dataset.year || '—';
        termDisplay.textContent = selected.dataset.term || '—';

        const amount = Number(selected.dataset.total || 0);

        totalDisplay.textContent = 'KSh ' + amount.toLocaleString('en-KE', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });

        summary.style.display = 'block';
    }

    gradeInput.addEventListener('change', updateFeeStructures);
    streamInput.addEventListener('change', updateFeeStructures);
    feeSelect.addEventListener('change', updateSummary);

  updateFeeStructures();
});
</script>
@endpush