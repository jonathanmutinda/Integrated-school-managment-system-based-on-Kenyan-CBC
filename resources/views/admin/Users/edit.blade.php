
@extends('layouts.adminlte')

@section('title', 'Edit School User')

@section('content')

<div class="edit-user-page">

    <style>
        .edit-user-page {
            padding: 20px 0;
            color: #263445;
        }

        /* Page heading */
        .edit-user-page .page-heading {
            margin-bottom: 28px;
        }

        .edit-user-page .breadcrumb-text {
            font-size: 13px;
            color: #84909c;
            margin-bottom: 12px;
        }

        .edit-user-page .eyebrow {
            display: block;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.2px;
            color: #0d6efd;
            margin-bottom: 8px;
        }

        .edit-user-page h1 {
            font-size: 27px;
            font-weight: 700;
            color: #263445;
            margin: 0 0 8px;
        }

        .edit-user-page .description {
            font-size: 14px;
            color: #6c757d;
            margin: 0;
        }

        .edit-user-page .back-link {
            display: inline-block;
            color: #0d6efd;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 16px;
        }

        .edit-user-page .back-link:hover {
            color: #0a58ca;
        }

        /* White form panel */
        .edit-user-page .edit-user-panel {
            background: #fff;
            border: 1px solid #e5e9ef;
            border-radius: 9px;
            box-shadow: none;
            overflow: hidden;
        }

        .edit-user-page .panel-header {
            padding: 20px 24px;
            background: #fff;
            border-bottom: 1px solid #e9ecef;
        }

        .edit-user-page .panel-header h5 {
            font-size: 17px;
            font-weight: 700;
            color: #263445;
            margin: 0;
        }

        .edit-user-page .panel-body {
            padding: 26px 24px;
            background: #fff;
        }

        /* Form fields */
        .edit-user-page .row {
            row-gap: 20px;
        }

        .edit-user-page .form-label {
            display: block;
            color: #344054;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .edit-user-page .form-control,
        .edit-user-page .form-select {
            width: 100%;
            min-height: 46px;
            padding: 10px 13px;
            color: #344054;
            background-color: #fff;
            border: 1px solid #d5dce5;
            border-radius: 6px;
            box-shadow: none;
        }

        .edit-user-page .form-control:focus,
        .edit-user-page .form-select:focus {
            border-color: #86b7fe;
            box-shadow: 0 0 0 3px rgba(13, 110, 253, .10);
        }

        /* Buttons */
        .edit-user-page .form-actions {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-top: 30px;
            padding-top: 22px;
            border-top: 1px solid #e9ecef;
        }

        .edit-user-page .btn-create {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 10px 24px;
            background: #0d6efd !important;
            color: #fff !important;
            border: 1px solid #0d6efd !important;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
        }

        .edit-user-page .btn-cancel {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-height: 44px;
            padding: 10px 24px;
            background: #fff !important;
            color: #495057 !important;
            border: 1px solid #ced4da !important;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
        }

        .edit-user-page .btn-create:hover {
            background: #0b5ed7 !important;
        }

        .edit-user-page .btn-cancel:hover {
            background: #f8f9fa !important;
        }

        @media (max-width: 576px) {
            .edit-user-page .panel-body {
                padding: 18px;
            }

            .edit-user-page h1 {
                font-size: 23px;
            }

            .edit-user-page .form-actions {
                flex-wrap: wrap;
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

        <span class="eyebrow">USER MANAGEMENT</span>

        <h1>Edit User</h1>

        <p class="description">
            Update staff account information and access.
        </p>

    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            Please correct the errors below.
        </div>
    @endif

    <div class="edit-user-panel">

        <div class="panel-header">
            <h5>Editing: {{ $user->name }}</h5>
        </div>

        <div class="panel-body">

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
