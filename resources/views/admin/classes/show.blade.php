
@extends('layouts.adminlte')

@section('title', 'Class Details')

@section('content')
<div class="classes-page">
    <div class="classes-heading">
        <div>
            <div class="classes-eyebrow">SCHOOL ADMINISTRATION</div>
            <h1>{{ $class->grade }} — {{ $class->stream }}</h1>
            <p>Class details for academic year {{ $class->academic_year }}.</p>
        </div>
        <a href="{{ route('admin.classes.edit', $class) }}"
           class="classes-add-btn">Edit Class</a>
    </div>

    <div class="classes-panel" style="padding:24px">
        <dl class="row g-3 mb-0">
            <dt class="col-sm-4">Academic year</dt>
            <dd class="col-sm-8">{{ $class->academic_year }}</dd>

            <dt class="col-sm-4">Grade</dt>
            <dd class="col-sm-8">{{ $class->grade }}</dd>

            <dt class="col-sm-4">Stream</dt>
            <dd class="col-sm-8">{{ $class->stream }}</dd>

            <dt class="col-sm-4">Class teacher</dt>
            <dd class="col-sm-8">
                {{ $class->classTeacher
                    ? $class->classTeacher->first_name . ' ' . $class->classTeacher->last_name
                    : 'Unassigned' }}
            </dd>

            <dt class="col-sm-4">Capacity</dt>
            <dd class="col-sm-8">{{ $class->capacity }} students</dd>

            <dt class="col-sm-4">Status</dt>
            <dd class="col-sm-8">
                {{ $class->is_active ? 'Active' : 'Inactive' }}
            </dd>
        </dl>

        <a href="{{ route('admin.classes.index') }}"
           class="classes-reset-btn mt-3">Back to Classes</a>
    </div>
</div>
@endsection
