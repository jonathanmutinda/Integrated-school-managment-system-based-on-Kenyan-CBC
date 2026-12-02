
@extends('layouts.adminlte')

@section('title', 'Roles & Permissions')

@section('content')

<style>
    .roles-page {
        padding-bottom: 25px;
    }

    .roles-page .role-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: none !important;
        margin-bottom: 0;
        height: 100%;
        transition: border-color 0.2s ease;
    }

    .roles-page .role-card:hover {
        border-color: #93c5fd;
        box-shadow: none !important;
    }

    .roles-page .role-card .card-body {
        padding: 24px;
    }

    .roles-page .role-card h5 {
        color: #1f2937;
        font-weight: 600;
        margin-bottom: 12px;
    }

    .roles-page .role-description {
        color: #6b7280;
        line-height: 1.6;
        margin-bottom: 0;
    }

    .roles-page .role-badge {
        display: inline-block;
        background: #eff6ff;
        color: #2563eb;
        padding: 5px 11px;
        border-radius: 20px;
        font-size: 12px;
        margin-bottom: 15px;
    }

    .roles-page .roles-grid {
        row-gap: 24px;
    }
</style>

<div class="container-fluid roles-page">

    <div class="mb-4">
        <h3 class="fw-bold">Roles & Permissions</h3>
        <p class="text-muted">
            Manage the roles available within your school.
        </p>
    </div>

    <div class="row roles-grid">

        @foreach($roles as $role)
            <div class="col-md-6 col-xl-4">
                <div class="card role-card">
                    <div class="card-body">

                        <h5>{{ $role['name'] }}</h5>

                        <span class="role-badge">
                            {{ $role['slug'] }}
                        </span>

                        <p class="role-description">
                            {{ $role['description'] }}
                        </p>

                    </div>
                </div>
            </div>
        @endforeach

    </div>

</div>

@endsection
