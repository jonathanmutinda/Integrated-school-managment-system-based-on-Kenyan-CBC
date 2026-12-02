@extends('layouts.adminlte')

@section('title', 'Add School User')

@section('content')

<style>
    .create-user-page {
        padding: 24px 0;
        background: transparent !important;
    }

    .create-user-page .page-title {
        color: #1f2937;
        font-size: 25px;
        font-weight: 700;
    }

    .create-user-page .page-subtitle {
        color: #6b7280;
        font-size: 14px;
    }

    .create-user-page .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #2563eb;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .create-user-page .back-link:hover {
        color: #1d4ed8;
    }

    .create-user-page .form-card {
        background: #fff !important;
        border: 1px solid #e5e7eb !important;
        border-radius: 12px;
        box-shadow: none !important;
        overflow: hidden;
    }

    .create-user-page .form-card .card-header {
        background: #fff !important;
        border-bottom: 1px solid #e5e7eb;
        padding: 20px 24px;
    }

    .create-user-page .form-card .card-header h5 {
        color: #1f2937;
        font-size: 16px;
        font-weight: 700;
        margin: 0;
    }

    .create-user-page .form-card .card-body {
        background: #fff !important;
        padding: 28px 24px;
    }

    .create-user-page .form-label {
        color: #374151 !important;
        font-size: 14px;
        font-weight: 700;
        margin-bottom: 9px;
    }

    .create-user-page .form-control,
    .create-user-page .form-select {
        min-height: 45px;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        background: #fff !important;
        color: #374151;
        box-shadow: none !important;
        font-size: 14px;
    }

    .create-user-page .form-control:focus,
    .create-user-page .form-select:focus {
        border-color: #3b82f6;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12) !important;
    }

    .create-user-page .form-text {
        color: #6b7280;
        font-size: 12px;
    }

    .create-user-page .btn-create {
        background: #2563eb;
        color: #fff;
        border: 1px solid #2563eb;
        border-radius: 8px;
        padding: 11px 22px;
        font-weight: 600;
    }

    .create-user-page .btn-create:hover {
        background: #1d4ed8;
        color: #fff;
    }

    .create-user-page .btn-cancel {
        background: #fff;
        color: #4b5563;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 11px 22px;
        font-weight: 600;
        text-decoration: none;
    }

    .create-user-page .btn-cancel:hover {
        background: #f3f4f6;
        color: #1f2937;
    }

    .create-user-page .card,
    .create-user-page .card-header,
    .create-user-page .card-body,
    .create-user-page .card-footer {
        box-shadow: none !important;
    }

    @media(max-width: 767px) {
        .create-user-page .form-card .card-body {
            padding: 20px 16px;
        }
    }
</style>

<div class="container-fluid create-user-page">

    {{-- Page heading --}}
    <div class="mb-4">

        <a href="{{ route('admin.users.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Back to School Users
        </a>

        <h2 class="page-title mt-3 mb-1">
            Add New User
        </h2>

        <p class="page-subtitle mb-0">
            Create a staff account and assign dashboard access.
        </p>

    </div>

    {{-- User form --}}
    <div class="card form-card">

        <div class="card-header">
            <h5>
                <i class="bi bi-person-plus me-2 text-primary"></i>
                User Information
            </h5>
        </div>

        <div class="card-body">

            <form method="POST"
                  action="{{ route('admin.users.store') }}">

                @csrf

                @include('admin.users._form', [
                    'buttonText' => 'Create User'
                ])

            </form>

        </div>

    </div>

</div>

@endsection
