
@extends('layouts.adminlte')

@section('title', 'Edit School User')

@section('content')

@push('styles')
    @vite('resources/css/admin-academic-years.css')
@endpush

<div class="create-user-page">

    <style>
        .create-user-page {
            padding: 20px 10px;
            background: #ffffff !important;
            color: #263445;
        }

        .create-user-page .page-heading {
            margin-bottom: 28px;
        }
        

    /* Main page */
    .school-users-page {
        padding: 20px 0;
        background: #ffffff;
        color: #263445;
    }

    /* Page heading */
    .school-users-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 28px;
    }

    .school-users-breadcrumb {
        font-size: 13px;
        color: #84909c;
        margin-bottom: 12px;
    }

    .school-users-eyebrow {
        display: inline-block;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.2px;
        color: #0d6efd;
        margin-bottom: 8px;
    }

    .school-users-heading h1 {
        font-size: 27px;
        font-weight: 700;
        color: #263445;
        margin: 0 0 8px;
    }

    .school-users-heading p {
        font-size: 14px;
        color: #6c757d;
        margin: 0;
    }

    /* Form panel */
    .school-users-panel {
        background: #ffffff !important;
        border: 1px solid #e5e9ef;
        border-radius: 9px;
        padding: 26px;
        box-shadow: none !important;
    }

    .school-users-form-heading {
        margin-bottom: 25px;
        padding-bottom: 18px;
        border-bottom: 1px solid #e9ecef;
    }

    .school-users-form-heading h5 {
        font-size: 17px;
        font-weight: 700;
        color: #263445;
        margin-bottom: 6px;
    }

    .school-users-form-heading p {
        font-size: 13px;
        color: #6c757d;
        margin: 0;
    }

    /* Form fields */
    .school-users-panel .row {
        row-gap: 20px;
    }

    .school-users-panel .form-label {
        display: block;
        font-size: 14px;
        font-weight: 600;
        color: #344054;
        margin-bottom: 9px;
    }

    .school-users-panel .form-control,
    .school-users-panel .form-select {
        width: 100%;
        min-height: 45px;
        padding: 10px 13px;
        background: #ffffff !important;
        color: #344054 !important;
        border: 1px solid #d5dce5 !important;
        border-radius: 6px;
        box-shadow: none !important;
    }

    .school-users-panel .form-control:focus,
    .school-users-panel .form-select:focus {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.10) !important;
    }

    /* Action buttons */
    .school-users-panel .form-actions {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-top: 30px;
        padding-top: 22px;
        border-top: 1px solid #e9ecef;
    }

    .school-users-panel .btn-create {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 43px;
        padding: 10px 23px;
        background: #0d6efd !important;
        color: #ffffff !important;
        border: 1px solid #0d6efd !important;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .school-users-panel .btn-create:hover {
        background: #0b5ed7 !important;
        color: #ffffff !important;
    }

    .school-users-panel .btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 43px;
        padding: 10px 23px;
        background: #ffffff !important;
        color: #495057 !important;
        border: 1px solid #ced4da !important;
        border-radius: 6px;
        font-size: 14px;
        font-weight: 600;
        text-decoration: none;
    }

    .school-users-panel .btn-cancel:hover {
        background: #f8f9fa !important;
    }

    @media (max-width: 576px) {
        .school-users-panel {
            padding: 18px;
        }

        .school-users-heading h1 {
            font-size: 23px;
        }

        .school-users-panel .form-actions {
            flex-wrap: wrap;
        }
    }



        .create-user-page .back-link {
            display: inline-block;
            margin-bottom: 16px;
            color: #0d6efd;
            text-decoration: none;
            font-weight: 600;
        }

        .create-user-page .back-link:hover {
            color: #0a58ca;
        }

        .create-user-page .breadcrumb-text {
            font-size: 13px;
            color: #6c757d;
            margin-bottom: 12px;
        }

        .create-user-page h2 {
            font-size: 26px;
            font-weight: 700;
            color: #263445;
            margin-bottom: 8px;
        }

        .create-user-page .page-description {
            color: #6c757d;
            margin-bottom: 0;
        }

        .create-user-page .user-card {
            background: #ffffff !important;
            border: 1px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: none !important;
            overflow: hidden;
        }

        .create-user-page .user-card-header {
            padding: 20px 24px;
            background: #ffffff !important;
            border-bottom: 1px solid #e9ecef;
        }

        .create-user-page .user-card-header h5 {
            margin: 0;
            font-size: 17px;
            font-weight: 700;
            color: #263445;
        }

        .create-user-page .user-card-body {
            padding: 28px 24px;
            background: #ffffff !important;
        }

        @media (max-width: 576px) {
            .create-user-page .user-card-body {
                padding: 20px 15px;
            }
        }
    </style>

    <div class="page-heading">

        <a href="{{ route('admin.users.index') }}" class="back-link">
            <i class="bi bi-arrow-left"></i>
            Back to School Users
        </a>

        <div class="breadcrumb-text">
            Dashboard / Users / School Users / Edit
        </div>

        <h2>Edit User</h2>

        <p class="page-description">
            Update staff account information and access.
        </p>

    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            Please correct the errors below.
        </div>
    @endif

    <div class="user-card">

        <div class="user-card-header">
            <h5>Editing: {{ $user->name }}</h5>
        </div>

        <div class="user-card-body">

            <form method="POST"
                  action="{{ route('admin.users.update', $user) }}">

                @method('PUT')

                @include('admin.users._form', [
                    'user' => $user,
                    'buttonText' => 'Update User'
                ])

            </form>

        </div>

    </div>

</div>

@endsection
