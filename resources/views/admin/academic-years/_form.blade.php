
@php
    $isEdit = $academicYear->exists;
@endphp

<form
    method="POST"
    action="{{ $isEdit
        ? route('admin.academic-years.update', $academicYear)
        : route('admin.academic-years.store') }}"
>
    @csrf

    @if($isEdit)
        @method('PUT')
    @endif

    <div class="academic-form-section">
        <h5>
            <i class="bi bi-calendar3"></i>
            Academic Year Information
        </h5>

        <p>Enter the academic year and its official school calendar dates.</p>

        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label">Academic Year *</label>

                <input
                    type="number"
                    name="year"
                    min="2000"
                    max="2100"
                    value="{{ old('year', $academicYear->year ?? date('Y')) }}"
                    class="form-control @error('year') is-invalid @enderror"
                    placeholder="e.g. 2026"
                    required
                >

                @error('year')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">Start Date *</label>

                <input
                    type="date"
                    name="start_date"
                    value="{{ old('start_date', $academicYear->start_date?->format('Y-m-d')) }}"
                    class="form-control @error('start_date') is-invalid @enderror"
                    required
                >

                @error('start_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-4">
                <label class="form-label">End Date *</label>

                <input
                    type="date"
                    name="end_date"
                    value="{{ old('end_date', $academicYear->end_date?->format('Y-m-d')) }}"
                    class="form-control @error('end_date') is-invalid @enderror"
                    required
                >

                @error('end_date')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label class="form-label">Description / Notes</label>

                <textarea
                    name="description"
                    rows="4"
                    class="form-control"
                    placeholder="Optional academic year notes..."
                >{{ old('description', $academicYear->description) }}</textarea>

                @error('description')
                    <div class="text-danger small">{{ $message }}</div>
                @enderror
            </div>

        </div>
    </div>

    <div class="academic-form-actions">
        <a href="{{ route('admin.academic-years.index') }}"
           class="btn btn-light">
            Cancel
        </a>

        <button type="submit" class="btn btn-primary">
            <i class="bi bi-check-lg me-1"></i>
            {{ $isEdit ? 'Update Academic Year' : 'Save Academic Year' }}
        </button>
    </div>
</form>
