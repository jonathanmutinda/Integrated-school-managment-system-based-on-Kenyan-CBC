
@extends('layouts.adminlte')

@section('content')
<div class="container-fluid py-3">
    <div class="mb-4">
        <small class="text-uppercase text-muted fw-semibold">School Administration</small>
        <h1 class="h3 mb-1">Edit Fee Payment</h1>
        <p class="text-muted mb-0">
            Update payment record #{{ $feePayment->id }}.
        </p>
    </div>

    @if($errors->any())
        <div class="alert alert-danger">
            Please correct the highlighted fields and try again.
        </div>
    @endif

    <form method="POST"
          action="{{ route('admin.fee-payments.update', $feePayment) }}">
        @csrf
        @method('PUT')

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h2 class="h5 mb-0">Payment Information</h2>
            </div>
            <div class="card-body p-4">
                @include('admin.fees._form')
            </div>
            <div class="card-footer bg-white d-flex flex-wrap justify-content-between gap-2 p-3">
                <a href="{{ route('admin.fee-payments.index') }}"
                   class="btn btn-outline-secondary">Back to Payments</a>
                <button type="submit" class="btn btn-primary">Update Payment</button>
            </div>
        </div>
    </form>
</div>
@endsection
