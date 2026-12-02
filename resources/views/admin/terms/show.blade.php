
@extends('layouts.adminlte')

@section('title', 'Term Details')

@push('styles')
    @vite('resources/css/admin-terms.css')
@endpush

@section('content')
<div class="terms-page">
    <div class="terms-heading">
        <div>
            <div class="terms-breadcrumb">DASHBOARD / ACADEMICS / TERMS / DETAILS</div>
            <h1>{{ $term->name }}</h1>
            <p>Academic term information and dates.</p>
        </div>

        <a href="{{ route('admin.terms.edit', $term->id) }}"
           class="terms-add-btn">
            <i class="bi bi-pencil"></i> Edit Term
        </a>
    </div>

    <div class="terms-form-card">
        <div class="terms-detail-grid">
            <div>
                <span>Academic Year</span>
                <strong>{{ $term->academicYear->year }}</strong>
            </div>
            <div>
                <span>Term Number</span>
                <strong>Term {{ $term->term_number }}</strong>
            </div>
            <div>
                <span>Start Date</span>
                <strong>{{ $term->start_date->format('d F Y') }}</strong>
            </div>
            <div>
                <span>End Date</span>
                <strong>{{ $term->end_date->format('d F Y') }}</strong>
            </div>
            <div>
                <span>Status</span>
                <strong>
                    <span class="term-status {{ $term->status }}">
                        {{ ucfirst($term->status) }}
                    </span>
                </strong>
            </div>
            <div>
                <span>Mid-term Break</span>
                <strong>
                    @if($term->mid_term_start && $term->mid_term_end)
                        {{ $term->mid_term_start->format('d M Y') }}
                        –
                        {{ $term->mid_term_end->format('d M Y') }}
                    @else
                        Not specified
                    @endif
                </strong>
            </div>
        </div>

        <div class="mt-4">
            <span class="text-muted">Description</span>
            <p>{{ $term->description ?: 'No description provided.' }}</p>
        </div>
    </div>

    <a href="{{ route('admin.terms.index') }}" class="terms-cancel-btn mt-3">
        Back to Terms
    </a>
</div>
@endsection
