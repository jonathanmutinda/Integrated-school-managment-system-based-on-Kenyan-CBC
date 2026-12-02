
@extends('layouts.adminlte')

@section('title', 'Edit Class')

@push('styles')
    @vite('resources/css/admin-classes.css')
@endpush

@section('content')
<div class="classes-page">

    <div class="classes-heading">
        <div>
            <div class="classes-eyebrow">SCHOOL ADMINISTRATION</div>
            <h1>Edit Class</h1>
            <p>Update the class details, capacity and assigned teacher.</p>
        </div>

        <a href="{{ route('admin.classes.index') }}"
           class="classes-reset-btn">
            Back to Classes
        </a>
    </div>

    <div class="classes-panel">

        <form action="{{ route('admin.classes.update', $class) }}"
              method="POST">

            @csrf
            @method('PUT')

            <div class="row g-3">

                {{-- Academic Year --}}
                <div class="col-md-6">
                    <label for="academic_year" class="form-label">
                        Academic Year
                    </label>

                    <input
                        id="academic_year"
                        name="academic_year"
                        type="number"
                        class="form-control"
                        min="2020"
                        max="2100"
                        value="{{ old('academic_year', $class->academic_year) }}"
                        required
                    >

                    @error('academic_year')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Grade --}}
                <div class="col-md-6">
                    <label for="grade" class="form-label">Grade</label>

                    <select id="grade" name="grade" class="form-select" required>
                        <option value="">Select Grade</option>

                        @foreach(range(1, 10) as $number)
                            @php($gradeValue = "Grade {$number}")

                            <option
                                value="{{ $gradeValue }}"
                                @selected(old('grade', $class->grade) === $gradeValue)
                            >
                                {{ $gradeValue }}
                            </option>
                        @endforeach
                    </select>

                    @error('grade')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Stream --}}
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
                            @selected(old('stream', $class->stream) === 'East')
                        >
                            East
                        </option>

                        <option
                            value="West"
                            @selected(old('stream', $class->stream) === 'West')
                        >
                            West
                        </option>
                    </select>

                    @error('stream')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Class Teacher --}}
                <div class="col-md-6">
                    <label for="class_teacher_id" class="form-label">
                        Class Teacher
                    </label>

                    <select
                        id="class_teacher_id"
                        name="class_teacher_id"
                        class="form-select"
                    >
                        <option value="">Unassigned</option>

                        @foreach($teachers as $teacher)
                            <option
                                value="{{ $teacher->id }}"
                                @selected(
                                    (string) old('class_teacher_id', $class->class_teacher_id)
                                    === (string) $teacher->id
                                )
                            >
                                {{ $teacher->user?->name ?? 'Teacher #' . $teacher->id }}
                            </option>
                        @endforeach
                    </select>

                    @error('class_teacher_id')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Capacity --}}
                <div class="col-md-6">
                    <label for="capacity" class="form-label">
                        Class Capacity
                    </label>

                    <input
                        id="capacity"
                        name="capacity"
                        type="number"
                        min="1"
                        max="500"
                        class="form-control"
                        value="{{ old('capacity', $class->capacity) }}"
                        required
                    >

                    @error('capacity')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Status --}}
                <div class="col-md-6">
                    <label for="is_active" class="form-label">Status</label>

                    <select
                        id="is_active"
                        name="is_active"
                        class="form-select"
                        required
                    >
                        <option
                            value="1"
                            @selected((string) old('is_active', (int) $class->is_active) === '1')
                        >
                            Active
                        </option>

                        <option
                            value="0"
                            @selected((string) old('is_active', (int) $class->is_active) === '0')
                        >
                            Inactive
                        </option>
                    </select>

                    @error('is_active')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- Form Actions --}}
            <div class="d-flex justify-content-between flex-wrap gap-2 mt-4 pt-3"
                 style="border-top: 1px solid #e5eaf0;">

                <button type="reset" class="classes-reset-btn">
                    Reset
                </button>

                <div class="d-flex gap-2">
                    <a href="{{ route('admin.classes.index') }}"
                       class="classes-reset-btn">
                        Cancel
                    </a>

                    <button type="submit" class="classes-add-btn">
                        Update Class
                    </button>
                </div>

            </div>

        </form>
    </div>
</div>
@endsection
