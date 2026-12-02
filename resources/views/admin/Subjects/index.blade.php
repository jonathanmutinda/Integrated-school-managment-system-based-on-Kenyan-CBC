
@extends('layouts.adminlte')

@section('title', 'Subjects')

@push('styles')
    @vite('resources/css/admin-subjects.css')
@endpush

@section('content')
<div class="subjects-page">

    <div class="subjects-heading">
        <div>
            <div class="subjects-eyebrow">SCHOOL ADMINISTRATION</div>
            <h1>Subjects</h1>
            <p>Manage learning areas and their applicable grades.</p>
        </div>

        <a href="{{ route('admin.subjects.create') }}" class="subject-btn subject-btn-primary">
            <i class="bi bi-plus-lg"></i> Add Subject
        </a>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            Please check the form for errors.
        </div>
    @endif

    <div class="row g-3 subject-stats">

        <div class="col-md-4">
            <div class="subject-stat-card">
                <div class="subject-stat-icon">
                    <i class="bi bi-book"></i>
                </div>
                <div>
                    <span>Total Subjects</span>
                    <h2>{{ $totalSubjects }}</h2>
                    <small>Registered learning areas</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="subject-stat-card">
                <div class="subject-stat-icon">
                    <i class="bi bi-check-circle"></i>
                </div>
                <div>
                    <span>Active Subjects</span>
                    <h2>{{ $activeSubjects }}</h2>
                    <small>Currently active</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="subject-stat-card">
                <div class="subject-stat-icon">
                    <i class="bi bi-person-check"></i>
                </div>
                <div>
                    <span>Lead Teacher Assigned</span>
                    <h2>{{ $allocatedSubjects }}</h2>
                    <small>Subjects with a lead teacher</small>
                </div>
            </div>
        </div>

    </div>

    <div class="subjects-panel subject-list-panel">

        <form method="GET" action="{{ route('admin.subjects.index') }}" class="subject-filter-bar">

            <div class="subject-search">
                <i class="bi bi-search"></i>
                <input
                    type="search"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search subject code or name..."
                    aria-label="Search subjects"
                >
            </div>

            <select name="category" class="form-select subject-filter-select" aria-label="Filter by category">
                <option value="">All Categories</option>
                <option value="core" @selected(request('category') === 'core')>Core</option>
                <option value="optional" @selected(request('category') === 'optional')>Optional</option>
                <option value="pre-tech training" @selected(request('category') === 'pre-tech training')>Pre-tech Training</option>
            </select>

            <select name="status" class="form-select subject-filter-select" aria-label="Filter by status">
                <option value="">All Statuses</option>
                <option value="active" @selected(request('status') === 'active')>Active</option>
                <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
            </select>

            <button type="submit" class="subject-btn subject-btn-primary">Filter</button>

            <a href="{{ route('admin.subjects.index') }}" class="subject-btn subject-btn-light">
                Reset
            </a>

        </form>

        <div class="subject-table-heading">
            <div>
                <h2>All Subjects</h2>
                <p>View and manage your school's learning areas.</p>
            </div>

            <span class="subject-count">{{ $subjects->total() }} subjects</span>
        </div>

        <div class="table-responsive">
            <table class="table subject-table align-middle">

                <thead>
                    <tr>
                        <th>Code</th>
                        <th>Subject</th>
                        <th>Category</th>
                        <th>Grades</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($subjects as $subject)
                        <tr>

                            <td>
                                <span class="subject-code">{{ $subject->code }}</span>
                            </td>

                            <td>
                                <span class="subject-name">{{ $subject->name }}</span>
                            </td>

                            <td>
                                @php
                                    $categoryLabels = [
                                        'core' => 'Core',
                                        'optional' => 'Optional',
                                        'pre-tech training' => 'Pre-tech Training',
                                    ];
                                @endphp

                                <span class="subject-category">
                                    {{ $categoryLabels[$subject->category] ?? $subject->category }}
                                </span>
                            </td>

                            <td>
                                @forelse (($subject->grades ?? []) as $grade)
                                    <span class="subject-grade-badge">{{ $grade }}</span>
                                @empty
                                    <span class="text-muted">Not set</span>
                                @endforelse
                            </td>

                            <td>
                                <span class="subject-status {{ $subject->is_active ? 'is-active' : 'is-inactive' }}">
                                    {{ $subject->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>

                            <td>
                                <div class="subject-actions">

                                    <a
                                        href="{{ route('admin.subjects.show', $subject) }}"
                                        class="subject-action-btn"
                                        title="View"
                                        aria-label="View subject"
                                    >
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a
                                        href="{{ route('admin.subjects.edit', $subject) }}"
                                        class="subject-action-btn"
                                        title="Edit"
                                        aria-label="Edit subject"
                                    >
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form
                                        action="{{ route('admin.subjects.destroy', $subject) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to delete this subject? This will also remove its teacher allocations.');"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="subject-action-btn subject-delete-btn"
                                            title="Delete"
                                            aria-label="Delete subject"
                                        >
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">
                                <div class="subject-empty-state">
                                    <i class="bi bi-journal-bookmark"></i>
                                    <h3>No subjects found</h3>
                                    <p>Add a subject or change your search and filters.</p>

                                    <a href="{{ route('admin.subjects.create') }}" class="subject-btn subject-btn-primary">
                                        Add Subject
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if ($subjects->hasPages())
            <div class="subject-pagination">
                {{ $subjects->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
