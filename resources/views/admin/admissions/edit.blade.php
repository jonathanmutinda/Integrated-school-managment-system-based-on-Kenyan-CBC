@extends('layouts.adminlte')

@section('title', 'Edit Admission')

@push('styles')
    @vite('resources/css/admin-admissions.css')
@endpush

@section('content')
<div class="admissions-page">
    <div class="admissions-breadcrumb">DASHBOARD / STUDENTS / ADMISSIONS / EDIT</div>
    <div class="admissions-page-heading">
        <div>
            <h1>Edit Admission</h1>
            <p>Update application {{ $admission->application_number }}.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.admissions.update', $admission) }}" class="admission-form-card">
        @csrf
        @method('PUT')
        @include('admin.admissions._form', ['admission' => $admission, 'buttonText' => 'Update Application'])
    </form>
</div>
@endsection
