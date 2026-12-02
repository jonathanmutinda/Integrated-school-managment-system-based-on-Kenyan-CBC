@extends('reception.layouts.app')
@section('title', $title)

@section('content')
    <div class="page-header mb-4">
        <span class="eyebrow">{{ $section }}</span>
        <h1>{{ $title }}</h1>
    </div>
    <div class="card reception-card">
        <div class="card-body text-center py-5">
            <i class="bi bi-tools fs-1 text-secondary"></i>
            <h2 class="h5 mt-3">Coming soon</h2>
            <p class="text-secondary mb-3">This section hasn't been built yet.</p>
            <a href="{{ route('reception.dashboard') }}" class="btn btn-primary">Back to dashboard</a>
        </div>
    </div>
@endsection
