
@extends('layouts.adminlte')

@section('title', 'Add Class')

@push('styles')
    @vite('resources/css/admin-classes.css')
@endpush

@section('content')
<div class="classes-page">
    <div class="classes-heading">
        <div>
            <div class="classes-eyebrow">SCHOOL ADMINISTRATION</div>
            <h1>Add Class</h1>
            <p>Create a CBC class and assign its class teacher.</p>
        </div>

        <a href="{{ route('admin.classes.index') }}"
           class="classes-reset-btn">
            Back to Classes
        </a>
    </div>

    <div class="classes-panel">
        <form action="{{ route('admin.classes.store') }}" method="POST">
            @csrf

            @include('admin.classes._form', [
                'schoolClass' => null,
                'buttonText' => 'Save Class',
            ])
        </form>
    </div>
</div>
@endsection
