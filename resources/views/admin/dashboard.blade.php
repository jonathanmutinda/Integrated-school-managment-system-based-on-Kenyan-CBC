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
