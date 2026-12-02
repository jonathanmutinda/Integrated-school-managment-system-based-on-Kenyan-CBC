@extends('layouts.adminlte')

@section('title', 'Edit Book Category')
@section('page_title', 'Edit Book Category')
@section('page_subtitle', 'Update the details of an existing library category.')

@push('styles')
<style>
    .librarian-category-edit {
        color: #263449;
    }

    .librarian-category-edit .form-card {
        background: #fff !important;
        border: 1px solid #e5eaf1 !important;
        border-radius: 12px;
    }

    .librarian-category-edit .form-card .card-body {
        padding: 28px;
    }

    .librarian-category-edit .form-label {
        color: #334155;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .librarian-category-edit .form-control,
    .librarian-category-edit .form-select {
        min-height: 44px;
        border: 1px solid #dbe3ed;
        border-radius: 7px;
        color: #334155;
    }

    .librarian-category-edit textarea.form-control {
        min-height: 120px;
    }

    .librarian-category-edit .form-control:focus,
    .librarian-category-edit .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .12);
    }

    @media (max-width: 767px) {
        .librarian-category-edit .form-card .card-body {
            padding: 18px;
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid librarian-category-edit">

    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">

            <div class="card form-card shadow-sm border-0">

                <div class="card-body">

                    <div class="mb-4">
                        <h5 class="fw-bold mb-1">Edit Category Information</h5>
                        <p class="text-muted mb-0">
                            Update the category name, description or status.
                        </p>
                    </div>

                    <form action="{{ route('librarian.categories.update', $category) }}"
                          method="POST">

                        @method('PUT')

                        @include('librarian.categories._form', [
                            'category' => $category,
                            'submitLabel' => 'Update Category'
                        ])

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>

@endsection
