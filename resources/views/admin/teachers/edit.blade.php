
@extends('layouts.adminlte')

@section('content')
<div class="teachers-page">
    <div class="teacher-breadcrumb">
        <a href="{{ route('admin.dashboard') }}">Dashboard</a>
        <span>›</span>
        <a href="{{ route('admin.teachers.index') }}">Teachers</a>
        <span>›</span>
        <span>Edit Teacher</span>
    </div>

    <div class="teacher-heading">
        <div>
            <div class="teacher-eyebrow">SCHOOL ADMINISTRATION</div>
            <h1>Edit Teacher</h1>
            <p>Update the teacher's profile and assigned subjects.</p>
        </div>
    </div>

    <div class="teacher-form-card">
        <form action="{{ route('admin.teachers.update', $teacher) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.teachers.partials.form')
        </form>
    </div>
</div>

<style>
.teacher-form-card {
    background:#fff; border:1px solid #e5eaf1; border-radius:10px;
    padding:26px; box-shadow:0 2px 5px rgba(20,35,60,.025);
}
</style>
@endsection
