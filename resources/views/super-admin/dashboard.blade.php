@extends('layouts.adminlte')

@section('title', 'Super Admin Dashboard')

@section('content')

<div class="container-fluid">

    <h1 class="mb-4">Super Admin Dashboard</h1>

    <div class="row">

        <div class="col-lg-3 col-md-6">

            <div class="small-box text-bg-primary">

                <div class="inner">

                    <h3>0</h3>

                    <p>Schools</p>

                </div>

                <div class="icon">
                    <i class="bi bi-buildings"></i>
                </div>

            </div>

        </div>


        <div class="col-lg-3 col-md-6">

            <div class="small-box text-bg-success">

                <div class="inner">

                    <h3>0</h3>

                    <p>Users</p>

                </div>

                <div class="icon">
                    <i class="bi bi-people"></i>
                </div>

            </div>

        </div>

    </div>

</div>

@endsection