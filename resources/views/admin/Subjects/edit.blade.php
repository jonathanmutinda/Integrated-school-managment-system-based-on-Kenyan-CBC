
@extends('layouts.adminlte')

@section('title', 'Edit Subject')

@push('styles')
    @vite('resources/css/admin-subjects.css')
@endpush

@section('content')
<div class="subjects-page">
    <div class="subjects-heading">
        <div>
            <div class="subjects-eyebrow">SCHOOL ADMINISTRATION</div>
            <h1>Edit Subject</h1>
            <p>Update the subject details, applicable grades and lead teacher.</p>
        </div>

        <a href="{{ route('admin.subjects.index') }}" class="subject-btn subject-btn-light">
            Back to Subjects
        </a>
    </div>

    <div class="subjects-panel">
        <form action="{{ route('admin.subjects.update', $subject) }}" method="POST">
            @csrf
            @method('PUT')

            @include('admin.subjects._form', [
                'subject' => $subject,
                'buttonText' => 'Update Subject',
            ])
        </form>
    </div>
</div>
@endsection
