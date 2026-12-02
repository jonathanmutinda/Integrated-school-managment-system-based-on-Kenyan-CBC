@extends('accountant.layouts.app')

@section('title', 'Add Supplier')
@section('page-title', 'Add Supplier')

@section('content')

<style>
    .supplier-form-page {
        color: #334155;
    }

    .supplier-form-card {
        background: #ffffff;
        border: 1px solid #e5eaf1;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .04);
    }

    .supplier-form-heading {
        font-size: 18px;
        font-weight: 700;
        color: #1e293b;
    }

    .supplier-form-label {
        display: block;
        color: #475569;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 7px;
    }

    .supplier-form-control {
        min-height: 43px;
        border: 1px solid #dbe2ea;
        border-radius: 8px;
        font-size: 14px;
    }

    .supplier-form-control:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .12);
    }

    textarea.supplier-form-control {
        min-height: 100px;
    }

    .supplier-form-section {
        color: #1e293b;
        font-size: 14px;
        font-weight: 700;
        padding-bottom: 10px;
        margin-bottom: 18px;
        border-bottom: 1px solid #e5eaf1;
    }

    .supplier-form-btn {
        border-radius: 8px;
        padding: 10px 18px;
        font-size: 13px;
        font-weight: 600;
    }

    .supplier-required {
        color: #dc2626;
    }
</style>

<div class="supplier-form-page">

    <div class="mb-3">
        <a href="{{ route('accountant.suppliers.index') }}"
           class="text-decoration-none text-muted small">
            <i class="bi bi-arrow-left me-1"></i>
            Back to Suppliers
        </a>
    </div>

    <div class="supplier-form-card">

        <div class="p-3 p-md-4 border-bottom">
            <h5 class="supplier-form-heading mb-1">
                <i class="bi bi-building-add text-primary me-2"></i>
                Register New Supplier
            </h5>

            <p class="text-muted small mb-0">
                Enter the supplier's business and contact information.
            </p>
        </div>

        <form method="POST" action="{{ route('accountant.suppliers.store') }}">
            @csrf

            <div class="p-3 p-md-4">

                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Please correct the following errors:</strong>
                        <ul class="mb-0 mt-2">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- BUSINESS INFORMATION --}}
                <div class="supplier-form-section">
                    <i class="bi bi-building me-2 text-primary"></i>
                    Business Information
                </div>

                <div class="row g-3 mb-4">

                    <div class="col-md-4">
                        <label class="supplier-form-label">
                            Supplier Code <span class="supplier-required">*</span>
                        </label>

                        <input type="text"
                               name="supplier_code"
                               class="form-control supplier-form-control @error('supplier_code') is-invalid @enderror"
                               value="{{ old('supplier_code') }}"
                               placeholder="e.g. SUP001"
                               required>

                        @error('supplier_code')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label class="supplier-form-label">
                            Supplier / Business Name <span class="supplier-required">*</span>
                        </label>

                        <input type="text"
                               name="name"
                               class="form-control supplier-form-control @error('name') is-invalid @enderror"
                               value="{{ old('name') }}"
                               placeholder="Enter registered business name"
                               required>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="supplier-form-label">Tax PIN</label>

                        <input type="text"
                               name="tax_pin"
                               class="form-control supplier-form-control @error('tax_pin') is-invalid @enderror"
                               value="{{ old('tax_pin') }}"
                               placeholder="Enter KRA PIN">

                        @error('tax_pin')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="supplier-form-label">Business Address</label>

                        <input type="text"
                               name="address"
                               class="form-control supplier-form-control @error('address') is-invalid @enderror"
                               value="{{ old('address') }}"
                               placeholder="Enter physical or postal address">

                        @error('address')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- CONTACT INFORMATION --}}
                <div class="supplier-form-section">
                    <i class="bi bi-person-lines-fill me-2 text-primary"></i>
                    Contact Information
                </div>

                <div class="row g-3 mb-4">

                    <div class="col-md-6">
                        <label class="supplier-form-label">Contact Person</label>

                        <input type="text"
                               name="contact_person"
                               class="form-control supplier-form-control @error('contact_person') is-invalid @enderror"
                               value="{{ old('contact_person') }}"
                               placeholder="Name of contact person">

                        @error('contact_person')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="supplier-form-label">Phone Number</label>

                        <input type="text"
                               name="phone"
                               class="form-control supplier-form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone') }}"
                               placeholder="e.g. 0712345678">

                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="supplier-form-label">Email Address</label>

                        <input type="email"
                               name="email"
                               class="form-control supplier-form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               placeholder="supplier@example.com">

                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>

                {{-- NOTES --}}
                <div class="supplier-form-section">
                    <i class="bi bi-card-text me-2 text-primary"></i>
                    Additional Information
                </div>

                <div class="mb-3">
                    <label class="supplier-form-label">Notes</label>

                    <textarea name="notes"
                              class="form-control supplier-form-control @error('notes') is-invalid @enderror"
                              rows="4"
                              placeholder="Additional supplier information...">{{ old('notes') }}</textarea>

                    @error('notes')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

            </div>

            {{-- FORM ACTIONS --}}
            <div class="p-3 p-md-4 border-top bg-light rounded-bottom d-flex flex-wrap justify-content-end gap-2">

                <a href="{{ route('accountant.suppliers.index') }}"
                   class="btn btn-light border supplier-form-btn">
                    <i class="bi bi-x-circle me-1"></i>
                    Cancel
                </a>

                <button type="submit"
                        class="btn btn-primary supplier-form-btn">
                    <i class="bi bi-check-circle me-1"></i>
                    Save Supplier
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
