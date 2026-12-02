@extends('layouts.adminlte')

@section('title', 'Add Book Category')
@section('page_title', 'Add Book Category')
@section('page_subtitle', 'Create a new category for your school library.')

@push('styles')
<style>
    .librarian-category-create {
        color: #263449;
    }

    .librarian-category-create .form-card {
        background: #fff !important;
        border: 1px solid #e5eaf1 !important;
        border-radius: 12px;
    }

    .librarian-category-create .form-card .card-body {
        padding: 28px;
    }

    .librarian-category-create .form-label {
        color: #334155;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .librarian-category-create .form-control,
    .librarian-category-create .form-select {
        min-height: 44px;
        border: 1px solid #dbe3ed;
        border-radius: 7px;
        color: #334155;
    }

    .librarian-category-create textarea.form-control {
        min-height: 120px;
    }

    .librarian-category-create .form-control:focus,
    .librarian-category-create .form-select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .2rem rgba(13, 110, 253, .12);
    }

    @media (max-width: 767px) {
        .librarian-category-create .form-card .card-body {
            padding: 18px;
        }
    }
    .librarian-categories-page textarea.form-control {
    background-color: #ffffff !important;
    color: #212529 !important;
    border: 1px solid #ced4da !important;
    box-shadow: none !important;
}

.librarian-categories-page textarea.form-control:focus {
    background-color: #ffffff !important;
    color: #212529 !important;
    border-color: #86b7fe !important;
    box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15) !important;
}
</style>
@endpush

@section('content')

<div class="container-fluid librarian-category-create">

    <div class="row justify-content-center">
        <div class="col-lg-9 col-xl-8">

            <div class="card form-card shadow-sm border-0">

                <div class="card-body">

                    <div class="mb-4">
                        <h5 class="fw-bold mb-1">Category Information</h5>
                        <p class="text-muted mb-0">
                            Enter the details of the new book category.
                        </p>
                    </div>

                    <form action="{{ route('librarian.categories.store') }}"
                          method="POST">

                        @include('librarian.categories._form', [
                            'submitLabel' => 'Create Category'
                        ])

                    </form>

                </div>

            </div>

        </div>
    </div>

</div>

@endsection
