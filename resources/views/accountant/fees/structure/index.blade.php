
@extends('accountant.layouts.app')

@section('title', 'Annual Fee Structures')
@section('breadcrumb', 'Annual Fee Structures')

@section('content')

<div class="container-fluid py-3">

    {{-- PAGE HEADER --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <span class="text-primary fw-semibold small">FINANCE MANAGEMENT</span>
            <h2 class="fw-bold mb-1">Annual Fee Structures</h2>
            <p class="text-muted mb-0">
                Manage annual school fees, compulsory charges and optional services.
            </p>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('accountant.fees.structure.export') }}"
               class="btn btn-outline-success">
                <i class="bi bi-file-earmark-excel me-1"></i>
                Export CSV
            </a>

            <a href="{{ route('accountant.fees.structure.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus-lg me-1"></i>
                Create Annual Fee Structure
            </a>
        </div>
    </div>


    {{-- NOTIFICATIONS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- SUMMARY CARDS --}}
    <div class="row g-3 mb-4">

        @foreach([
            ['Total Structures', $stats['total'], 'bi-collection', 'primary'],
            ['Published', $stats['published'], 'bi-check-circle', 'success'],
            ['Drafts', $stats['draft'], 'bi-pencil-square', 'warning'],
            ['Archived', $stats['archived'], 'bi-archive', 'secondary'],
        ] as [$label, $value, $icon, $color])

            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body d-flex align-items-center gap-3">

                        <div class="rounded-3 bg-{{ $color }} bg-opacity-10 p-3">
                            <i class="bi {{ $icon }} text-{{ $color }} fs-4"></i>
                        </div>

                        <div>
                            <div class="text-muted small">{{ $label }}</div>
                            <h3 class="fw-bold mb-0">{{ $value }}</h3>
                        </div>

                    </div>
                </div>
            </div>

        @endforeach

    </div>


    {{-- FILTERS AND TABLE --}}
    <div class="card border-0 shadow-sm">

        <div class="card-body">

            {{-- SEARCH AND FILTERS --}}
            <form method="GET"
                  action="{{ route('accountant.fees.structure') }}"
                  class="row g-3 mb-4">

                <div class="col-lg-4">
                    <label class="form-label fw-semibold">Search</label>

                    <input
                        type="search"
                        name="search"
                        class="form-control"
                        value="{{ request('search') }}"
                        placeholder="Search name, grade or year"
                    >
                </div>

                <div class="col-md-6 col-lg-3">
                    <label class="form-label fw-semibold">Academic Year</label>

                    <input
                        name="academic_year"
                        class="form-control"
                        value="{{ request('academic_year') }}"
                        placeholder="e.g. 2026"
                    >
                </div>

                <div class="col-md-6 col-lg-3">
                    <label class="form-label fw-semibold">Status</label>

                    <select name="status" class="form-select">
                        <option value="">All Statuses</option>

                        @foreach(['draft', 'published', 'archived'] as $status)
                            <option
                                value="{{ $status }}"
                                @selected(request('status') === $status)
                            >
                                {{ ucfirst($status) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6 col-lg-2 d-flex align-items-end gap-2">

                    <button class="btn btn-primary flex-grow-1">
                        <i class="bi bi-search me-1"></i>
                        Filter
                    </button>

                    <a href="{{ route('accountant.fees.structure') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>

                </div>

            </form>


            {{-- FEE CLASSIFICATION LEGEND --}}
            <div class="d-flex flex-wrap gap-3 align-items-center mb-3 small">

                <span class="fw-semibold text-muted">
                    Fee classification:
                </span>

                <span>
                    <span class="badge bg-success-subtle text-success">Compulsory</span>
                    Included in annual compulsory fees
                </span>

                <span>
                    <span class="badge bg-info-subtle text-info">Optional</span>
                    Excluded from compulsory fees
                </span>

            </div>


            {{-- ANNUAL FEE STRUCTURES TABLE --}}
            <div class="table-responsive">

                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Fee Structure</th>
                            <th>Academic Year</th>
                            <th>Grade / Stream</th>
                            <th>Category</th>
                            <th class="text-end">Term 1</th>
                            <th class="text-end">Term 2</th>
                            <th class="text-end">Term 3</th>
                            <th class="text-end">Annual Total</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($structures as $structure)

                            @php
                                $items = $structure->items;

                                $optionalTermOne = $items
                                    ->where('term', 'Term 1')
                                    ->filter(fn ($item) => (bool) $item->is_optional)
                                    ->sum('amount');

                                $optionalTermTwo = $items
                                    ->where('term', 'Term 2')
                                    ->filter(fn ($item) => (bool) $item->is_optional)
                                    ->sum('amount');

                                $optionalTermThree = $items
                                    ->where('term', 'Term 3')
                                    ->filter(fn ($item) => (bool) $item->is_optional)
                                    ->sum('amount');

                                $annualOptionalTotal = $items
                                    ->filter(fn ($item) => (bool) $item->is_optional)
                                    ->sum('amount');

                                $badge = [
                                    'draft' => 'warning',
                                    'published' => 'success',
                                    'archived' => 'secondary',
                                ][$structure->status] ?? 'secondary';
                            @endphp


                            <tr>

                                {{-- STRUCTURE NAME --}}
                                <td>
                                    <a
                                        class="fw-semibold text-decoration-none"
                                        href="{{ route('accountant.fees.structure.show', $structure->id) }}"
                                    >
                                        {{ $structure->name }}
                                    </a>

                                    <div class="small text-muted">
                                        {{ $structure->items_count }} fee items
                                    </div>
                                </td>


                                {{-- ACADEMIC YEAR --}}
                                <td>
                                    {{ $structure->academic_year }}
                                </td>


                                {{-- GRADE AND STREAM --}}
                                <td>
                                    {{ $structure->grade }}

                                    @if($structure->stream)
                                        <div class="small text-muted">
                                            {{ $structure->stream }}
                                        </div>
                                    @endif
                                </td>


                                {{-- STUDENT CATEGORY --}}
                                <td>
                                    {{ ucfirst($structure->student_category) }}
                                </td>


                                {{-- TERM 1 --}}
                                <td class="text-end">
                                    <div class="fw-semibold text-dark">
                                        KSh {{ number_format((float) $structure->termOneTotal(), 2) }}
                                    </div>

                                    <div class="small text-info mt-1">
                                        Optional:
                                        {{ number_format((float) $optionalTermOne, 2) }}
                                    </div>
                                </td>


                                {{-- TERM 2 --}}
                                <td class="text-end">
                                    <div class="fw-semibold text-dark">
                                        KSh {{ number_format((float) $structure->termTwoTotal(), 2) }}
                                    </div>

                                    <div class="small text-info mt-1">
                                        Optional:
                                        {{ number_format((float) $optionalTermTwo, 2) }}
                                    </div>
                                </td>


                                {{-- TERM 3 --}}
                                <td class="text-end">
                                    <div class="fw-semibold text-dark">
                                        KSh {{ number_format((float) $structure->termThreeTotal(), 2) }}
                                    </div>

                                    <div class="small text-info mt-1">
                                        Optional:
                                        {{ number_format((float) $optionalTermThree, 2) }}
                                    </div>
                                </td>


                                {{-- ANNUAL TOTAL --}}
                                <td class="text-end">

                                    <div class="fw-bold text-primary">
                                        KSh {{ number_format((float) $structure->total_amount, 2) }}
                                    </div>

                                    <div class="small text-info mt-1">
                                        Optional:
                                        {{ number_format((float) $annualOptionalTotal, 2) }}
                                    </div>

                                </td>


                                {{-- STATUS --}}
                                <td>
                                    <span class="badge text-bg-{{ $badge }}">
                                        {{ ucfirst($structure->status) }}
                                    </span>
                                </td>


                                {{-- ACTIONS --}}
                                <td class="text-end">

                                    <div class="dropdown">

                                        <button
                                            class="btn btn-sm btn-light border"
                                            data-bs-toggle="dropdown"
                                            type="button"
                                        >
                                            <i class="bi bi-three-dots"></i>
                                        </button>

                                        <ul class="dropdown-menu dropdown-menu-end">

                                            {{-- VIEW --}}
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="{{ route('accountant.fees.structure.show', $structure->id) }}"
                                                >
                                                    <i class="bi bi-eye me-2"></i>
                                                    View
                                                </a>
                                            </li>


                                            {{-- EDIT --}}
                                            @if($structure->status === 'draft')

                                                <li>
                                                    <a
                                                        class="dropdown-item"
                                                        href="{{ route('accountant.fees.structure.edit', $structure->id) }}"
                                                    >
                                                        <i class="bi bi-pencil me-2"></i>
                                                        Edit
                                                    </a>
                                                </li>


                                                {{-- PUBLISH --}}
                                                <li>
                                                    <form
                                                        method="POST"
                                                        action="{{ route('accountant.fees.structure.publish', $structure->id) }}"
                                                    >
                                                        @csrf

                                                        <button class="dropdown-item">
                                                            <i class="bi bi-check-circle me-2"></i>
                                                            Publish
                                                        </button>
                                                    </form>
                                                </li>

                                            @endif


                                            {{-- DUPLICATE --}}
                                            <li>
                                                <form
                                                    method="POST"
                                                    action="{{ route('accountant.fees.structure.duplicate', $structure->id) }}"
                                                >
                                                    @csrf

                                                    <button class="dropdown-item">
                                                        <i class="bi bi-copy me-2"></i>
                                                        Duplicate
                                                    </button>
                                                </form>
                                            </li>


                                            {{-- PRINT --}}
                                            <li>
                                                <a
                                                    class="dropdown-item"
                                                    href="{{ route('accountant.fees.structure.print', $structure->id) }}"
                                                    target="_blank"
                                                >
                                                    <i class="bi bi-printer me-2"></i>
                                                    Print
                                                </a>
                                            </li>


                                            {{-- ASSIGN --}}
                                            @if($structure->status === 'published')

                                                <li>
                                                    <a
                                                        class="dropdown-item"
                                                        href="{{ route('accountant.fees.structure.assign', $structure->id) }}"
                                                    >
                                                        <i class="bi bi-people me-2"></i>
                                                        Assign to learners
                                                    </a>
                                                </li>

                                            @endif


                                            {{-- ARCHIVE --}}
                                            @if($structure->status !== 'archived')

                                                <li>
                                                    <hr class="dropdown-divider">
                                                </li>

                                                <li>
                                                    <form
                                                        method="POST"
                                                        action="{{ route('accountant.fees.structure.archive', $structure->id) }}"
                                                        onsubmit="return confirm('Archive this fee structure?')"
                                                    >
                                                        @csrf

                                                        <button class="dropdown-item text-danger">
                                                            <i class="bi bi-archive me-2"></i>
                                                            Archive
                                                        </button>
                                                    </form>
                                                </li>

                                            @endif

                                        </ul>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="text-center py-5">

                                    <i class="bi bi-receipt fs-1 text-muted"></i>

                                    <h5 class="mt-3">
                                        No fee structures found
                                    </h5>

                                    <p class="text-muted">
                                        Create your first annual fee structure.
                                    </p>

                                    <a
                                        href="{{ route('accountant.fees.structure.create') }}"
                                        class="btn btn-primary"
                                    >
                                        Create Annual Fee Structure
                                    </a>

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>


            {{-- PAGINATION --}}
            <div class="mt-3">
                {{ $structures->links() }}
            </div>

        </div>

    </div>

</div>

@endsection
