@extends('layouts.adminlte')

@section('title', 'New Admission')

@push('styles')
    @vite('resources/css/admin-admissions.css')
@endpush

@section('content')
<div class="admissions-page">
    <div class="admissions-breadcrumb">DASHBOARD / STUDENTS / ADMISSIONS / NEW</div>
    <div class="admissions-page-heading">
        <div>
            <h1>New Admission</h1>
            <p>Register a learner application.</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.admissions.store') }}" class="admission-form-card">
        @csrf
        @include('admin.admissions._form', ['buttonText' => 'Save Application'])
    </form>
</div>
@endsection
