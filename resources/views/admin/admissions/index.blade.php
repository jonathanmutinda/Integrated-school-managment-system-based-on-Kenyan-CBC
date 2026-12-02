@extends('layouts.adminlte')

@section('title', 'Admissions')

@push('styles')
    @vite('resources/css/admin-admissions.css')
@endpush

@section('content')
<div class="admissions-page">
    <div class="admissions-breadcrumb">DASHBOARD / STUDENTS / ADMISSIONS</div>

    @if (session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
    @if (session('error')) <div class="alert alert-danger">{{ session('error') }}</div> @endif

    <div class="admissions-page-heading">
        <div>
            <h1>Admissions</h1>
            <p>Manage learner applications and enrollment.</p>
        </div>
        <a href="{{ route('admin.admissions.create') }}" class="btn btn-primary">＋ New Admission</a>
    </div>

    <div class="admission-stat-grid">
        <div class="admission-stat-card"><span>Total Applications</span><strong>{{ number_format($stats['total']) }}</strong></div>
        <div class="admission-stat-card"><span>Pending Review</span><strong>{{ number_format($stats['pending']) }}</strong></div>
        <div class="admission-stat-card"><span>Approved</span><strong>{{ number_format($stats['approved']) }}</strong></div>
        <div class="admission-stat-card"><span>Enrolled</span><strong>{{ number_format($stats['enrolled']) }}</strong></div>
    </div>

    <div class="admission-chart-grid">
        <section class="admission-panel">
            <div class="admission-panel-heading">
                <div><h2>Admission Progress</h2><p>Applications received over time</p></div>
                <select id="admissionPeriod" aria-label="Admission chart period">
                    <option value="weekly">Weekly</option>
                    <option value="monthly" selected>Monthly</option>
                    <option value="termly">Termly</option>
                    <option value="yearly">Yearly</option>
                </select>
            </div>
            <div class="admission-chart-wrap"><canvas id="admissionProgressChart"></canvas></div>
        </section>

        <section class="admission-panel">
            <div class="admission-panel-heading">
                <div><h2>Application Status</h2><p>Current application distribution</p></div>
            </div>
            <div class="admission-chart-wrap admission-doughnut-wrap"><canvas id="admissionStatusChart"></canvas></div>
            <div class="admission-status-legend">
                <span>Pending {{ $stats['pending'] }}</span>
                <span>Approved {{ $stats['approved'] }}</span>
                <span>Enrolled {{ $stats['enrolled'] }}</span>
            </div>
        </section>
    </div>

    <section class="admission-panel admission-table-panel">
        <div class="admission-panel-heading">
            <div><h2>Recent Applications</h2><p>Search and filter learner applications.</p></div>
        </div>

        <form method="GET" action="{{ route('admin.admissions.index') }}" class="admission-filter-bar">
            <input type="search" name="search" value="{{ request('search') }}" placeholder="Search applicant or application number">
            <select name="grade">
                <option value="">All grades</option>
                @foreach ($grades as $grade)
                    <option value="{{ $grade }}" @selected(request('grade') === $grade)>{{ $grade }}</option>
                @endforeach
            </select>
            <select name="status">
                <option value="">All statuses</option>
                @foreach (['pending', 'approved', 'rejected', 'waitlisted', 'enrolled'] as $status)
                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <button class="btn btn-dark">Filter</button>
            <a href="{{ route('admin.admissions.index') }}" class="btn btn-light">Reset</a>
        </form>

        <div class="table-responsive">
            <table class="table admission-table align-middle">
                <thead>
                    <tr>
                        <th>Application No.</th>
                        <th>Applicant</th>
                        <th>Grade</th>
                        <th>Application Date</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($admissions as $admission)
                        <tr>
                            <td><strong>{{ $admission->application_number }}</strong></td>
                            <td>{{ $admission->applicant_name }}</td>
                            <td>{{ $admission->grade }}</td>
                            <td>{{ $admission->application_date?->format('d M Y') }}</td>
                            <td><span class="admission-status status-{{ $admission->status }}">{{ ucfirst($admission->status) }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('admin.admissions.show', $admission) }}" class="btn btn-sm btn-outline-primary">View</a>
                                @if ($admission->status !== 'enrolled')
                                    <a href="{{ route('admin.admissions.edit', $admission) }}" class="btn btn-sm btn-light">Edit</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5">No admission applications found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="admission-pagination">{{ $admissions->links() }}</div>
    </section>
</div>
@endsection

@push('scripts')
    
@push('scripts')
    @vite('resources/js/admin-admissions.js')

    <script>
        window.admissionDashboard = {
            chartUrl: "{{ route('admin.admissions.chart-data') }}",
            statusCounts: {
                Pending: {{ \App\Models\Admission::where('school_id', auth()->user()->school_id)->where('status', 'pending')->count() }},
                Approved: {{ \App\Models\Admission::where('school_id', auth()->user()->school_id)->where('status', 'approved')->count() }},
                Rejected: {{ \App\Models\Admission::where('school_id', auth()->user()->school_id)->where('status', 'rejected')->count() }},
                Waitlisted: {{ \App\Models\Admission::where('school_id', auth()->user()->school_id)->where('status', 'waitlisted')->count() }},
                Enrolled: {{ \App\Models\Admission::where('school_id', auth()->user()->school_id)->where('status', 'enrolled')->count() }}
            }
        };
    </script>
@endpush


