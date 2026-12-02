
@php
    $editing = isset($term);
@endphp

@push('styles')
    @vite('resources/css/admin-terms.css')
@endpush

<div class="terms-form-card">

    <div class="terms-form-section">
        <h3>Term Information</h3>
        <p>Choose the academic year and define the term.</p>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Academic Year *</label>
                <select name="academic_year_id" class="form-select" required>
                    <option value="">Select academic year</option>

                    @foreach($academicYears as $year)
                        <option value="{{ $year->id }}"
                            @selected(old('academic_year_id', $term->academic_year_id ?? '') == $year->id)>
                            {{ $year->year }}
                        </option>
                    @endforeach
                </select>
                @error('academic_year_id')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Term Name *</label>
                <input type="text"
                       name="name"
                       class="form-control"
                       placeholder="e.g. Term 1"
                       value="{{ old('name', $term->name ?? '') }}"
                       required>
                @error('name')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Term Number *</label>
                <select name="term_number" class="form-select" required>
                    <option value="">Select term number</option>

                    @foreach([1, 2, 3] as $number)
                        <option value="{{ $number }}"
                            @selected(old('term_number', $term->term_number ?? '') == $number)>
                            Term {{ $number }}
                        </option>
                    @endforeach
                </select>
                @error('term_number')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>

    <div class="terms-form-section">
        <h3>Term Dates</h3>
        <p>Set the official opening and closing dates.</p>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Start Date *</label>
                <input type="date"
                       name="start_date"
                       class="form-control"
                       value="{{ old('start_date', isset($term) ? $term->start_date->format('Y-m-d') : '') }}"
                       required>
                @error('start_date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">End Date *</label>
                <input type="date"
                       name="end_date"
                       class="form-control"
                       value="{{ old('end_date', isset($term) ? $term->end_date->format('Y-m-d') : '') }}"
                       required>
                @error('end_date')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>

    <div class="terms-form-section">
        <h3>Mid-term Break <span class="text-muted">(Optional)</span></h3>
        <p>Record the mid-term break dates if applicable.</p>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Mid-term Start</label>
                <input type="date"
                       name="mid_term_start"
                       class="form-control"
                       value="{{ old('mid_term_start', isset($term) && $term->mid_term_start ? $term->mid_term_start->format('Y-m-d') : '') }}">
                @error('mid_term_start')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            <div class="col-md-6">
                <label class="form-label">Mid-term End</label>
                <input type="date"
                       name="mid_term_end"
                       class="form-control"
                       value="{{ old('mid_term_end', isset($term) && $term->mid_term_end ? $term->mid_term_end->format('Y-m-d') : '') }}">
                @error('mid_term_end')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>
        </div>
    </div>

    <div class="terms-form-section">
        <label class="form-label">Description / Notes</label>
        <textarea name="description"
                  rows="3"
                  class="form-control"
                  placeholder="Optional notes about this term">{{ old('description', $term->description ?? '') }}</textarea>
        @error('description')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>

</div>

<div class="terms-form-actions">
    <a href="{{ route('admin.terms.index') }}" class="terms-cancel-btn">
        Cancel
    </a>

    <button type="reset" class="terms-reset-btn">
        Reset
    </button>

    <button type="submit" class="terms-add-btn">
        <i class="bi bi-check-lg"></i>
        {{ $editing ? 'Update Term' : 'Save Term' }}
    </button>
</div>
