
@extends('layouts.adminlte')

@section('title', 'Edit Academic Term')

@push('styles')
    @vite('resources/css/admin-terms.css')
@endpush

@section('content')
<div class="terms-page">
    <div class="terms-heading">
        <div>
            <div class="terms-breadcrumb">DASHBOARD / ACADEMICS / TERMS / EDIT</div>
            <h1>Edit {{ $term->name }}</h1>
            <p>Update term dates and academic information.</p>
        </div>
    </div>

    <form action="{{ route('admin.terms.update', $term->id) }}" method="POST">
        @csrf
        @method('PUT')
        @include('admin.terms._form')
    </form>
</div>
@endsection
