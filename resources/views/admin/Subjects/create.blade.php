
@extends('layouts.adminlte')

@section('title', 'Add Subject')

@push('styles')
    @vite('resources/css/admin-subjects.css')
@endpush

@section('content')
<div class="subjects-page">

    {{-- PAGE HEADING --}}
    <div class="subjects-heading">
        <div>
            <div class="subjects-eyebrow">SCHOOL ADMINISTRATION</div>

            <h1>Add Subject</h1>

            <p>
                Create a learning area and select all applicable grades.
            </p>
        </div>

        <a
            href="{{ route('admin.subjects.index') }}"
            class="subject-btn subject-btn-light"
        >
            <i class="bi bi-arrow-left me-1"></i>
            Back to Subjects
        </a>
    </div>

    {{-- CREATE SUBJECT FORM --}}
    <div class="subjects-panel">

        <form
            action="{{ route('admin.subjects.store') }}"
            method="POST"
        >
            @csrf

            @include('admin.subjects._form', [
                'subject' => null,
                'buttonText' => 'Save Subject',
            ])

        </form>

    </div>

</div>
@endsection
