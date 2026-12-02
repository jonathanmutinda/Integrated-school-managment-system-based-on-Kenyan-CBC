
@extends('layouts.adminlte')

@section('title', 'Add Academic Year')

@section('content')
@push('styles')
    @vite('resources/css/admin-academic-years.css')
@endpush
<div class="academic-years-page">

    <div class="academic-years-heading">
        <div>
            <div class="academic-years-breadcrumb">
                Dashboard / Academics / Academic Years / Add
            </div>

            <span class="academic-years-eyebrow">ACADEMIC MANAGEMENT</span>

            <h1>Add Academic Year</h1>

            <p>Create a new academic year for your school.</p>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            Please correct the errors below.
        </div>
    @endif

    <div class="academic-years-panel">
        @include('admin.academic-years._form')
    </div>

</div>
@endsection
