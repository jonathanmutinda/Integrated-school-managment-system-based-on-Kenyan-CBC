
@extends('accountant.layouts.app')

@section('title', 'Fee Collection Reports')
@section('page-title', 'Fee Collection Reports')

@section('content')

<style>
    .fee-report-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 22px;
        margin-bottom: 22px;
    }

    .fee-report-heading {
        color: #1f2937;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .fee-report-muted {
        color: #64748b;
        font-size: 13px;
    }

    .fee-stat {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 20px;
        height: 100%;
    }

    .fee-stat-label {
        color: #64748b;
        font-size: 13px;
        font-weight: 600;
    }

    .fee-stat-value {
        font-size: 24px;
        font-weight: 800;
        margin-top: 9px;
    }

    .fee-report-table th {
        background: #f8fafc;
        color: #475569;
        font-size: 12px;
        text-transform: uppercase;
        white-space: nowrap;
        padding: 13px;
    }

    .fee-report-table td {
        padding: 13px;
        vertical-align: middle;
    }

    .fee-total-row td {
        background: #f8fafc;
        font-weight: 800;
    }

    .fee-empty {
        text-align: center;
        color: #64748b;
        padding: 30px !important;
    }

    .fee-progress {
        height: 9px;
        background: #e5e7eb;
        border-radius: 20px;
        overflow: hidden;
    }

    .fee-progress-bar {
        height: 100%;
        background: #16a34a;
        border-radius: 20px;
    }

    @media print {
        .no-print {
            display: none !important;
        }

        .fee-report-card,
        .fee-stat {
            box-shadow: none !important;
        }
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="fee-report-heading mb-1">
            Fee Collection Reports
        </h4>

        <div class="fee-report-muted">
            Student billing, fee collections and outstanding balances
        </div>
    </div>

    <button type="button"
            onclick="window.print()"
            class="btn btn-primary no-print">
        <i class="bi bi-printer me-1"></i>
        Print Report
    </button>
</div>

{{-- Filters --}}
<div class="fee-report-card no-print">

    <form method="GET"
          action="{{ route('accountant.reports.fee-collection') }}">

        <div class="row align-items-end g-3">

            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Academic Year
                </label>

                <select name="academic_year" class="form-select">
                    <option value="">All Academic Years</option>

                    @foreach($academicYears as $year)
                        <option value="{{ $year }}"
                            @selected($academicYear == $year)>
                            {{ $year }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4">
                <label class="form-label fw-semibold">
                    Term
                </label>

                <select name="term" class="form-select">
                    <option value="">All Terms</option>

                    @foreach($terms as $termOption)
                        <option value="{{ $termOption }}"
                            @selected($term == $termOption)>
                            {{ $termOption }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    <i class="bi bi-filter me-1"></i>
                    Apply Filter
                </button>

                <a href="{{ route('accountant.reports.fee-collection') }}"
                   class="btn btn-outline-secondary">
                    Reset
                </a>
            </div>

        </div>
    </form>

</div>

{{-- Summary cards --}}
<div class="row g-3 mb-4">

    <div class="col-md-3">
        <div class="fee-stat">
            <div class="fee-stat-label">Total Billed</div>

            <div class="fee-stat-value text-primary">
                KES {{ number_format($totalBilled, 2) }}
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="fee-stat">
            <div class="fee-stat-label">Total Collected</div>

            <div class="fee-stat-value text-success">
                KES {{ number_format($totalCollected, 2) }}
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="fee-stat">
            <div class="fee-stat-label">Outstanding Balance</div>

            <div class="fee-stat-value text-danger">
                KES {{ number_format($totalOutstanding, 2) }}
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="fee-stat">
            <div class="fee-stat-label">Students Billed</div>

            <div class="fee-stat-value text-dark">
                {{ number_format($studentCount) }}
            </div>
        </div>
    </div>

</div>

{{-- Collection rate --}}
<div class="fee-report-card">

    <div class="d-flex justify-content-between align-items-center mb-2">
        <div>
            <h6 class="fee-report-heading mb-1">
                Fee Collection Performance
            </h6>

            <div class="fee-report-muted">
                Percentage of billed fees collected
            </div>
        </div>

        <strong class="text-success fs-5">
            {{ number_format($collectionRate, 2) }}%
        </strong>
    </div>

    <div class="fee-progress">
        <div class="fee-progress-bar"
             style="width: {{ min(max($collectionRate, 0), 100) }}%">
        </div>
    </div>

</div>

{{-- Breakdown table --}}
<div class="fee-report-card">

    <div class="mb-3">
        <h5 class="fee-report-heading">
            Fee Collection Breakdown
        </h5>

        <div class="fee-report-muted">
            Grouped by academic year, term, grade and stream
        </div>
    </div>

    <div class="table-responsive">

        <table class="table table-hover fee-report-table mb-0">

            <thead>
                <tr>
                    <th>Academic Year</th>
                    <th>Term</th>
                    <th>Grade</th>
                    <th>Stream</th>
                    <th class="text-end">Students</th>
                    <th class="text-end">Billed (KES)</th>
                    <th class="text-end">Collected (KES)</th>
                    <th class="text-end">Outstanding (KES)</th>
                </tr>
            </thead>

            <tbody>

                @forelse($collections as $collection)

                    <tr>
                        <td>{{ $collection->academic_year }}</td>

                        <td>{{ $collection->term }}</td>

                        <td>{{ $collection->grade }}</td>

                        <td>{{ $collection->stream }}</td>

                        <td class="text-end">
                            {{ number_format($collection->student_count) }}
                        </td>

                        <td class="text-end">
                            {{ number_format($collection->total_billed, 2) }}
                        </td>

                        <td class="text-end text-success fw-semibold">
                            {{ number_format($collection->total_collected, 2) }}
                        </td>

                        <td class="text-end text-danger fw-semibold">
                            {{ number_format($collection->total_outstanding, 2) }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="8" class="fee-empty">
                            <i class="bi bi-info-circle me-1"></i>
                            No fee collection records found for the selected filters.
                        </td>
                    </tr>

                @endforelse

                <tr class="fee-total-row">
                    <td colspan="4">Grand Total</td>

                    <td class="text-end">
                        {{ number_format($studentCount) }}
                    </td>

                    <td class="text-end">
                        {{ number_format($totalBilled, 2) }}
                    </td>

                    <td class="text-end text-success">
                        {{ number_format($totalCollected, 2) }}
                    </td>

                    <td class="text-end text-danger">
                        {{ number_format($totalOutstanding, 2) }}
                    </td>
                </tr>

            </tbody>

        </table>

    </div>

</div>

@endsection
