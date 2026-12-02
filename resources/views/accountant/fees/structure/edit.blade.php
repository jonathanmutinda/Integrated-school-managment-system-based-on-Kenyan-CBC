@extends('accountant.layouts.app')

@section('title', 'Edit Fee Structure')
@section('breadcrumb', 'Edit Fee Structure')

@section('content')
<div class="container-fluid py-3">
    <div class="mb-4">
        <a href="{{ route('accountant.fees.structure.show', $structure->id) }}"
           class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Back to Fee Structure
        </a>
        <h2 class="fw-bold mt-3">Edit Fee Structure</h2>
        <p class="text-muted">Only unpublished structures can be edited.</p>
    </div>

    @include('accountant.fees.structure.partials.form')
</div>
@endsection