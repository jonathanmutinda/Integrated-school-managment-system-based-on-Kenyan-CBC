@extends('layouts.adminlte')

@section('title', 'Edit Student')

@section('content')
<div class="container-fluid py-3">
    <h1 class="h3 mb-1">Edit Student</h1>
    <p class="text-secondary mb-4">
        Update {{ $student->full_name }}'s information.
    </p>

    <div class="card shadow-sm border-0">
        <div class="card-body">
            <form method="POST"
                  action="{{ route('admin.students.update', $student) }}">
                @csrf
                @method('PUT')

                @include('admin.students.partials.form', [
                    'student' => $student,
                    'submitLabel' => 'Save Changes',
                ])
            </form>
        </div>
    </div>
</div>
@endsection