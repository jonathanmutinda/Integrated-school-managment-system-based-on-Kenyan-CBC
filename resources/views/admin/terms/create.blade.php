
@extends('layouts.adminlte')

@section('title', 'Add Academic Term')

@push('styles')
    @vite('resources/css/admin-terms.css')
@endpush

@section('content')
<div class="terms-page">
    <div class="terms-heading">
        <div>
            <div class="terms-breadcrumb">DASHBOARD / ACADEMICS / TERMS / ADD</div>
            <h1>Add Academic Term</h1>
            <p>Configure a new academic term for your school.</p>
        </div>
    </div>

    @if($academicYears->isEmpty())
        <div class="alert alert-warning">
            You must create an academic year before adding a term.
            <a href="{{ route('admin.academic-years.create') }}">Create Academic Year</a>
        </div>
    @else
        <form action="{{ route('admin.terms.store') }}" method="POST">
            @csrf
            @include('admin.terms._form')
        </form>
    @endif
</div>
@endsection
