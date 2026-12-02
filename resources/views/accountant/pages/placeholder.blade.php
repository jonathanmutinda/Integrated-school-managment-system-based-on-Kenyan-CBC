@extends('accountant.layouts.app')

@section('title', $pageTitle)
@section('breadcrumb', $pageTitle)

@section('content')
    <div class="page-intro">
        <div>
            <div class="eyebrow">FINANCE MODULE</div>
            <h1>{{ $pageTitle }}</h1>
            <p>{{ $pageDescription }}</p>
        </div>
    </div>

    <div class="card panel">
        <div class="card-body empty-state">
            <div class="empty-icon"><i class="bi {{ $pageIcon ?? 'bi-journal-text' }} fs-4"></i></div>
            <h3>{{ $pageTitle }} is coming soon</h3>
            <p>This screen hasn't been built yet. The route, controller method and sidebar link are wired up, so you only need to replace this view.</p>
            <a href="{{ route('accountant.dashboard') }}" class="btn btn-navy btn-sm">
                <i class="bi bi-grid-1x2 me-1"></i> Back to dashboard
            </a>
        </div>
    </div>
@endsection
