
@extends('layouts.adminlte')

@section('title', 'Classes & Streams')

@push('styles')
    @vite('resources/css/admin-classes.css')
@endpush

@section('content')
<div class="classes-page">

    <div class="classes-heading">
        <div>
            <div class="classes-eyebrow">SCHOOL ADMINISTRATION</div>
            <h1>Classes &amp; Streams</h1>
            <p>Configure CBC grade levels, streams, capacity and class teachers.</p>
        </div>

        <a href="{{ route('admin.classes.create') }}"
                class="btn btn-add-class">
                  Add Class
                   </a>
    </div>

    @if(session('success'))
        <div class="classes-alert" role="status">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="classes-alert classes-alert-error" role="alert">
            Please check the form for validation errors.
        </div>
    @endif

    <div class="classes-stats">
        <div class="classes-stat-card">
            <div class="classes-stat-label">Total records</div>
            <div class="classes-stat-value">{{ $totalRecords }}</div>
            <div class="classes-stat-caption">All registered classes</div>
        </div>

        <div class="classes-stat-card">
            <div class="classes-stat-label">Active / current</div>
            <div class="classes-stat-value">{{ $activeRecords }}</div>
            <div class="classes-stat-caption">Currently active classes</div>
        </div>

        <div class="classes-stat-card">
            <div class="classes-stat-label">Visible results</div>
            <div class="classes-stat-value">{{ $classes->total() }}</div>
            <div class="classes-stat-caption">Matching your filters</div>
        </div>
    </div>

    <div class="classes-panel">

        <form action="{{ route('admin.classes.index') }}"
              method="GET"
              class="classes-toolbar">

            <div class="classes-search">
                <span class="classes-search-icon" aria-hidden="true">
                    &#8981;
                </span>
                <input type="search"
                       name="search"
                       value="{{ request('search') }}"
                       placeholder="Search class..."
                       aria-label="Search classes">
            </div>

            <select name="status"
                    class="classes-status-select"
                    aria-label="Filter by status">
                <option value="">All</option>
                <option value="active"
                    @selected(request('status') === 'active')>
                    Active
                </option>
                <option value="inactive"
                    @selected(request('status') === 'inactive')>
                    Inactive
                </option>
            </select>

            <button type="submit" class="classes-filter-btn">
                Filter
            </button>

            <a href="{{ route('admin.classes.index') }}"
               class="classes-reset-btn">
                Reset
            </a>

            <a href="{{ route('admin.classes.export', request()->query()) }}"
               class="classes-export-btn">
                Export CSV
            </a>

            <button type="button"
                    class="classes-print-btn"
                    onclick="window.print()">
                Print
            </button>
        </form>

        <div class="classes-table-wrap">
            <table class="classes-table">
                <thead>
                    <tr>
                        <th>Academic year</th>
                        <th>Grade</th>
                        <th>Stream</th>
                        <th>Class teacher</th>
                        <th>Capacity</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($classes as $class)
                        <tr>
                            <td>{{ $class->academic_year }}</td>
                            <td>
                                <span class="classes-grade">
                                    {{ $class->grade }}
                                </span>
                            </td>
                            <td>{{ $class->stream }}</td>
                            <td>
                                @if($class->classTeacher)
                                    {{ $class->classTeacher->first_name }}
                                    {{ $class->classTeacher->last_name }}
                                @else
                                    <span class="classes-unassigned">
                                        Unassigned
                                    </span>
                                @endif
                            </td>
                            <td>{{ $class->capacity }} students</td>
                            <td>
                                <span class="classes-status
                                    {{ $class->is_active
                                        ? 'is-active'
                                        : 'is-inactive' }}">
                                    {{ $class->is_active
                                        ? 'Active'
                                        : 'Inactive' }}
                                </span>
                            </td>
                            <td>
                                <div class="classes-actions">
                                    <a href="{{ route('admin.classes.show', $class) }}"
                                       class="classes-action view"
                                       title="View class"
                                       aria-label="View class">
                                        View
                                    </a>

                                    <a href="{{ route('admin.classes.edit', $class) }}"
                                       class="classes-action edit"
                                       title="Edit class"
                                       aria-label="Edit class">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.classes.destroy', $class) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this class?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="classes-action delete">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="classes-empty">
                                <strong>No classes found</strong>
                                <p>Try changing your search or add a new class.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="classes-table-footer">
            <div class="classes-pagination-info">
                Showing
                <strong>{{ $classes->firstItem() ?? 0 }}</strong>
                –
                <strong>{{ $classes->lastItem() ?? 0 }}</strong>
                of
                <strong>{{ $classes->total() }}</strong>
                Rows

                <form action="{{ route('admin.classes.index') }}"
                      method="GET"
                      class="classes-per-page">
                    @foreach(request()->except('per_page', 'page') as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach

                    <select name="per_page"
                            aria-label="Rows per page"
                            onchange="this.form.submit()">
                        @foreach([5, 10, 20] as $size)
                            <option value="{{ $size }}"
                                @selected((int)request('per_page', 10) === $size)>
                                {{ $size }}
                            </option>
                        @endforeach
                    </select>
                </form>
            </div>

            <div class="classes-pagination">
                @if($classes->onFirstPage())
                    <span class="pagination-disabled">Previous</span>
                @else
                    <a href="{{ $classes->previousPageUrl() }}">Previous</a>
                @endif

                <span class="pagination-current">
                    Page {{ $classes->currentPage() }}
                    of {{ max(1, $classes->lastPage()) }}
                </span>

                @if($classes->hasMorePages())
                    <a href="{{ $classes->nextPageUrl() }}">Next</a>
                @else
                    <span class="pagination-disabled">Next</span>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
