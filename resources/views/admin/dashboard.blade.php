<<<<<<< HEAD
@extends('layouts.adminlte')

@section('title', 'Admin Dashboard')

@section('content')
    @include('admin.dashboard.welcome')
    @include('admin.dashboard.stats')
    @include('admin.dashboard.quick-actions')

    <div class="dashboard-grid">
        @include('admin.dashboard.student-overview')
        @include('admin.dashboard.needs-attention')
        @include('admin.dashboard.academic-overview')
        @include('admin.dashboard.attendance')
        @include('admin.dashboard.teacher-overview')
        @include('admin.dashboard.fees')
        @include('admin.dashboard.recent-admissions')
        @include('admin.dashboard.recent-activity')
        @include('admin.dashboard.school-profile')
    </div>
@endsection
=======
<x-app-layout>
<div class="p-6">

    <h1 class="text-2xl font-bold">
        Admin Dashboard
    </h1>

    <p class="mt-2">
        Welcome, {{ auth()->user()->name }}
    </p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mt-6">

        <div class="p-6 bg-white shadow rounded">
            <h2 class="font-bold">Teachers</h2>
            <p>Manage teachers</p>
        </div>

        <div class="p-6 bg-white shadow rounded">
            <h2 class="font-bold">Students</h2>
            <p>Manage students</p>
        </div>

        <div class="p-6 bg-white shadow rounded">
            <h2 class="font-bold">Activities</h2>
            <p>View teacher activities</p>
        </div>

    </div>

</div>

</x-app-layout>
>>>>>>> origin/main
