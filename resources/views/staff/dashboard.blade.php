<<<<<<< HEAD
@extends('layouts.adminlte')

@section('title', 'Staff Dashboard')

@section('content')

<div class="container-fluid">

    <h1 class="mb-4">Staff Dashboard</h1>

    <div class="row">

        <div class="col-lg-3 col-md-6">

            <div class="small-box text-bg-info">

                <div class="inner">

                    <h3>Staff</h3>

                    <p>Staff Dashboard</p>

                </div>

                <div class="icon">
                    <i class="bi bi-person"></i>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection
=======
<x-app-layout>
<div class="p-6">

    <h1 class="text-2xl font-bold">
        Staff Dashboard
    </h1>

    <p>
        Welcome, {{ auth()->user()->name }}
    </p>

</div>

</x-app-layout>
>>>>>>> origin/main
