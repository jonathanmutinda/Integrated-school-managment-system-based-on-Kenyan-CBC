
@extends('layouts.adminlte')

@section('title', 'Academic Terms')

@push('styles')
    @vite('resources/css/admin-terms.css')
@endpush

@section('content')
<div class="terms-page">

    <div class="terms-heading">
        <div>
            <div class="terms-breadcrumb">
                DASHBOARD / ACADEMICS / TERMS
            </div>
            <h1>Terms</h1>
            <p>Manage academic terms, dates and school academic periods.</p>
        </div>

        <a href="{{ route('admin.terms.create') }}" class="terms-add-btn">
            <i class="bi bi-plus-lg"></i>
            Add Term
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="terms-stats">
        <div class="terms-stat-card">
            <span>Total Terms</span>
            <strong>{{ $stats['total'] }}</strong>
            <small>All registered terms</small>
        </div>

        <div class="terms-stat-card">
            <span>Current Term</span>
            <strong>{{ $stats['current'] }}</strong>
            <small>Currently in progress</small>
        </div>

        <div class="terms-stat-card">
            <span>Upcoming Terms</span>
            <strong>{{ $stats['upcoming'] }}</strong>
            <small>Not yet started</small>
        </div>

        <div class="terms-stat-card">
            <span>Completed Terms</span>
            <strong>{{ $stats['completed'] }}</strong>
            <small>Past academic periods</small>
        </div>
    </div>

    <div class="terms-table-card">
        <div class="terms-table-heading">
            <div>
                <h3>Academic Terms</h3>
                <p>View and manage your school's academic periods.</p>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table terms-table align-middle">
                <thead>
                    <tr>
                        <th>TERM</th>
                        <th>ACADEMIC YEAR</th>
                        <th>START DATE</th>
                        <th>END DATE</th>
                        <th>STATUS</th>
                        <th class="text-end">ACTIONS</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($terms as $term)
                        <tr>
                            <td>
                                <strong>{{ $term->name }}</strong>
                                <small class="d-block text-muted">
                                    Term {{ $term->term_number }}
                                </small>
                            </td>

                            <td>
                                {{ $term->academicYear->year ?? '—' }}
                            </td>

                            <td>
                                {{ $term->start_date->format('d M Y') }}
                            </td>

                            <td>
                                {{ $term->end_date->format('d M Y') }}
                            </td>

                            <td>
                                <span class="term-status {{ $term->status }}">
                                    {{ ucfirst($term->status) }}
                                </span>
                            </td>

                            <td>
                                <div class="terms-actions">
                                    <a href="{{ route('admin.terms.show', $term->id) }}"
                                       title="View">
                                        <i class="bi bi-eye"></i>
                                    </a>

                                    <a href="{{ route('admin.terms.edit', $term->id) }}"
                                       title="Edit">
                                        <i class="bi bi-pencil-square"></i>
                                    </a>

                                    <form action="{{ route('admin.terms.destroy', $term->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Delete this term?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" title="Delete">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="terms-empty">
                                <i class="bi bi-calendar3"></i>
                                <h4>No academic terms yet</h4>
                                <p>Create your first academic term to get started.</p>
                                <a href="{{ route('admin.terms.create') }}"
                                   class="terms-add-btn">
                                    Add First Term
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="terms-pagination">
            {{ $terms->links() }}
        </div>
    </div>

</div>
@endsection
