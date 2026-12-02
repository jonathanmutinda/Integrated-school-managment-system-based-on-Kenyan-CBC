
@extends('layouts.adminlte')

@section('title', 'Academic Years')

@push('styles')
    @vite('resources/css/admin-academic-years.css')
@endpush

@section('content')
<div class="academic-years-page">

    {{-- Page heading --}}
    <div class="academic-years-heading">
        <div>
            <div class="academic-years-breadcrumb">
                Dashboard / Academics / Academic Years
            </div>

            <span class="academic-years-eyebrow">ACADEMIC MANAGEMENT</span>

            <h1>Academic Years</h1>

            <p>Configure school years, dates and academic periods.</p>
        </div>

        <a href="{{ route('admin.academic-years.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-lg me-1"></i>
            Add Academic Year
        </a>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-6 col-xl-3">
            <div class="academic-stat-card">
                <div class="academic-stat-icon academic-icon-blue">
                    <i class="bi bi-calendar3"></i>
                </div>
                <div class="academic-stat-label">Total Academic Years</div>
                <div class="academic-stat-value">
                    {{ number_format($totalYears) }}
                </div>
                <div class="academic-stat-foot">All registered years</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="academic-stat-card">
                <div class="academic-stat-icon academic-icon-green">
                    <i class="bi bi-calendar-check"></i>
                </div>
                <div class="academic-stat-label">Current Year</div>
                <div class="academic-stat-value">
                    {{ number_format($currentYears) }}
                </div>
                <div class="academic-stat-foot">Active today</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="academic-stat-card">
                <div class="academic-stat-icon academic-icon-purple">
                    <i class="bi bi-calendar-plus"></i>
                </div>
                <div class="academic-stat-label">Upcoming Years</div>
                <div class="academic-stat-value">
                    {{ number_format($upcomingYears) }}
                </div>
                <div class="academic-stat-foot">Not yet started</div>
            </div>
        </div>

        <div class="col-6 col-xl-3">
            <div class="academic-stat-card">
                <div class="academic-stat-icon academic-icon-orange">
                    <i class="bi bi-calendar2-check"></i>
                </div>
                <div class="academic-stat-label">Completed Years</div>
                <div class="academic-stat-value">
                    {{ number_format($completedYears) }}
                </div>
                <div class="academic-stat-foot">Finished years</div>
            </div>
        </div>

    </div>

    {{-- Academic year register --}}
    <div class="academic-years-panel">

        <div class="academic-years-table-heading">
            <div>
                <h5>Academic Year Register</h5>
                <p>View and manage your school's academic calendar.</p>
            </div>
        </div>

        {{-- Search and filters --}}
        <form method="GET"
              action="{{ route('admin.academic-years.index') }}"
              class="academic-years-filters">

            <div class="academic-filter-search">
                <label for="search">Search Academic Years</label>

                <div class="academic-search-input">
                    <i class="bi bi-search"></i>

                    <input
                        type="text"
                        id="search"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Search by year, e.g. 2026"
                    >
                </div>
            </div>

            <div class="academic-filter-status">
                <label for="status">Status</label>

                <select name="status" id="status">
                    <option value="">All Statuses</option>
                    <option value="current" @selected($status === 'current')>
                        Current
                    </option>
                    <option value="upcoming" @selected($status === 'upcoming')>
                        Upcoming
                    </option>
                    <option value="completed" @selected($status === 'completed')>
                        Completed
                    </option>
                </select>
            </div>

            <div class="academic-filter-actions">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-funnel me-1"></i>
                    Apply Filters
                </button>

                <a href="{{ route('admin.academic-years.index') }}"
                   class="btn btn-light">
                    <i class="bi bi-arrow-counterclockwise me-1"></i>
                    Reset
                </a>
            </div>

        </form>

        {{-- Results information --}}
        <div class="academic-results-info">
            <span>
                Showing {{ $academicYears->firstItem() ?? 0 }}
                to {{ $academicYears->lastItem() ?? 0 }}
                of {{ $academicYears->total() }} academic years
            </span>

            @if($search || $status)
                <span class="academic-filter-active">
                    Filters applied
                </span>
            @endif
        </div>

        {{-- Table --}}
        <div class="table-responsive">
            <table class="table academic-years-table align-middle">
                <thead>
                    <tr>
                        <th>Year</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($academicYears as $academicYear)
                        <tr>
                            <td>
                                <span class="academic-year-number">
                                    {{ $academicYear->year }}
                                </span>
                            </td>

                            <td>
                                {{ $academicYear->start_date->format('d M, Y') }}
                            </td>

                            <td>
                                {{ $academicYear->end_date->format('d M, Y') }}
                            </td>

                            <td>
                                <span class="academic-status status-{{ $academicYear->status }}">
                                    <span></span>
                                    {{ ucfirst($academicYear->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="d-flex justify-content-end gap-1">

                                    <a href="{{ route('admin.academic-years.show', $academicYear) }}"
                                       class="btn btn-sm btn-light"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.academic-years.edit', $academicYear) }}"
                                       class="btn btn-sm btn-light"
                                       title="Edit">
                                        <i class="bi bi-pencil"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('admin.academic-years.destroy', $academicYear) }}"
                                          onsubmit="return confirm('Are you sure you want to delete this academic year?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="btn btn-sm btn-light text-danger"
                                                title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="academic-empty-state">
                                    <i class="bi bi-calendar-x"></i>

                                    <h6>No academic years found</h6>

                                    <p>
                                        @if($search || $status)
                                            Try changing your search or filters.
                                        @else
                                            Create your first academic year to get started.
                                        @endif
                                    </p>

                                    @if(!$search && !$status)
                                        <a href="{{ route('admin.academic-years.create') }}"
                                           class="btn btn-primary btn-sm">
                                            <i class="bi bi-plus-lg me-1"></i>
                                            Add Academic Year
                                        </a>
                                    @else
                                        <a href="{{ route('admin.academic-years.index') }}"
                                           class="btn btn-light btn-sm">
                                            Clear Filters
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        <div class="academic-years-pagination">
            {{ $academicYears->links() }}
        </div>

    </div>
</div>
@endsection
