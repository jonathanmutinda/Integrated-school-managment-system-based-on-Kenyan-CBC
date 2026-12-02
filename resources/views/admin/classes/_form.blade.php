
<div class="row g-3">
    <div class="col-md-6">
        <label for="academic_year" class="form-label">
            Academic year
        </label>
        <input
            id="academic_year"
            name="academic_year"
            type="number"
            class="form-control"
            min="2020"
            max="2100"
            value="{{ old('academic_year', $schoolClass?->academic_year ?? now()->year) }}"
            required
        >
        @error('academic_year')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="grade" class="form-label">Grade</label>
        <select id="grade" name="grade" class="form-select" required>
            <option value="">Select grade</option>
            @foreach(range(1, 10) as $number)
                @php($gradeValue = "Grade {$number}")
                <option
                    value="{{ $gradeValue }}"
                    @selected(old('grade', $schoolClass?->grade) === $gradeValue)
                >
                    {{ $gradeValue }}
                </option>
            @endforeach
        </select>
        @error('grade')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

   <div class="col-md-6">
    <label for="stream" class="form-label">Stream</label>

    <select
        id="stream"
        name="stream"
        class="form-select"
        required
    >
        <option value="">Select Stream</option>

        <option
            value="East"
            @selected(old('stream', $schoolClass?->stream) === 'East')
        >
            East
        </option>

        <option
            value="West"
            @selected(old('stream', $schoolClass?->stream) === 'West')
        >
            West
        </option>
    </select>

    @error('stream')
        <div class="text-danger small mt-1">{{ $message }}</div>
    @enderror
</div>

    <div class="col-md-6">
        <label for="class_teacher_id" class="form-label">
            Class teacher
        </label>
        <select id="class_teacher_id" name="class_teacher_id" class="form-select">
            <<option value="">Select Class Teacher</option>
      @foreach ($teachers as $teacher)
          <option
          value="{{ $teacher->id }}"
          @selected(old('class_teacher_id', $schoolClass?->class_teacher_id ?? '') == $teacher->id)
             >
          {{ $teacher->user?->name ?? 'Teacher #' . $teacher->id }}
         </option>
       @endforeach
        </select>
        @error('class_teacher_id')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="capacity" class="form-label">Class capacity</label>
        <input
            id="capacity"
            name="capacity"
            type="number"
            class="form-control"
            min="1"
            max="500"
            value="{{ old('capacity', $schoolClass?->capacity ?? 40) }}"
            required
        >
        @error('capacity')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6">
        <label for="is_active" class="form-label">Status</label>
        <select id="is_active" name="is_active" class="form-select" required>
            <option
                value="1"
                @selected((string) old('is_active', (string) ($schoolClass?->is_active ?? 1)) === '1')
            >
                Active
            </option>
            <option
                value="0"
                @selected((string) old('is_active', (string) ($schoolClass?->is_active ?? 1)) === '0')
            >
                Inactive
            </option>
        </select>
        @error('is_active')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>
</div>

<div class="d-flex justify-content-between flex-wrap gap-2 mt-4 pt-3"
     style="border-top:1px solid #e5eaf0">

    <button type="reset" class="classes-reset-btn">
        Reset
    </button>

    <div class="d-flex gap-2">
        <a href="{{ route('admin.classes.index') }}"
           class="classes-reset-btn">
            Cancel
        </a>

        <button type="submit" class="classes-add-btn">
            {{ $buttonText ?? 'Save Class' }}
        </button>
    </div>
</div>
