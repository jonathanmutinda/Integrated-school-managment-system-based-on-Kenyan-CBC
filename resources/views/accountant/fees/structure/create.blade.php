@extends('accountant.layouts.app')

@section('title', 'Create Fee Structure')
@section('breadcrumb', 'Create Fee Structure')

@section('content')
<div class="container-fluid py-3">
    <div class="mb-4">
        <a href="{{ route('accountant.fees.structure') }}"
           class="text-decoration-none">
            <i class="bi bi-arrow-left"></i> Back to Fee Structures
        </a>
        <h2 class="fw-bold mt-3">Create Fee Structure</h2>
        <p class="text-muted">
    Define one annual fee structure with separate fee items and payment schedules for each term.
</p>
    </div>

    @include('accountant.fees.structure.partials.form')
</div>
@endsection