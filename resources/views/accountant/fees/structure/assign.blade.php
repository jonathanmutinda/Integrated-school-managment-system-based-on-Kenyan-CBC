@extends('accountant.layouts.app')

@section('title', 'Assign Fees')
@section('breadcrumb', 'Assign Fees')

@section('content')
<div class="container-fluid py-3">

    {{-- Page heading --}}
    <div class="mb-4">
        <a href="{{ route('accountant.fees.structure.show', $feeStructure->id) }}"
           class="text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Back to Fee Structure
        </a>

        <h1 class="h3 fw-bold mt-2 mb-1">Assign Fees to Learners</h1>
        <p class="text-muted mb-0">
    Assign this fee structure to active learners in its designated grade.
</p>
    </div>

    {{-- Feedback --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Fee structure details --}}
    <div class="card border-0 shadow-sm rounded-3 mb-4">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between gap-3 mb-4">
                <div>
                    <h5 class="fw-bold mb-1">{{ $feeStructure->name }}</h5>
                    <p class="text-muted small mb-0">
                        Fee structure details
                    </p>
                </div>

                <span class="badge bg-primary-subtle text-primary align-self-start px-3 py-2">
                    {{ ucfirst($feeStructure->status) }}
                </span>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="small text-muted mb-1">Academic Year</div>
                        <div class="fw-semibold">{{ $feeStructure->academic_year }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="small text-muted mb-1">Original Grade</div>
                        <div class="fw-semibold">{{ $feeStructure->grade }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 bg-light rounded-3 h-100">
                        <div class="small text-muted mb-1">Original Stream</div>
                        <div class="fw-semibold">{{ $feeStructure->stream ?: 'All streams' }}</div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="p-3 bg-primary bg-opacity-10 rounded-3 h-100">
                        <div class="small text-primary mb-1">Annual Compulsory Total</div>
                        <div class="fw-bold fs-5 text-primary">
                            KSh {{ number_format($feeStructure->total_amount, 2) }}
                        </div>
                    </div>
                </div>
            </div>

            <h6 class="fw-bold mb-3">Compulsory fees by term</h6>

            <div class="row g-3">
                @foreach(['Term 1', 'Term 2', 'Term 3'] as $term)
                    @php
                        $termTotal = (float) ($termTotals[$term] ?? 0);
                        $optionalTotal = (float) ($optionalTermTotals[$term] ?? 0);
                    @endphp

                    <div class="col-md-4">
                        <div class="border rounded-3 p-3 h-100">
                            <div class="fw-semibold mb-2">{{ $term }}</div>

                            <div class="small text-muted">Compulsory</div>
                            <div class="fs-5 fw-bold">
                                KSh {{ number_format($termTotal, 2) }}
                            </div>

                            <div class="small text-muted mt-2">Optional (separate)</div>
                            <div class="fw-semibold text-info">
                                KSh {{ number_format($optionalTotal, 2) }}
                            </div>

                            @if($termTotal > 0)
                                <span class="badge bg-success-subtle text-success mt-2">
                                    Applicable
                                </span>
                            @else
                                <span class="badge bg-light text-muted mt-2">
                                    No compulsory fee
                                </span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @if(empty($applicableTerms))
        <div class="alert alert-warning">
            This fee structure has no compulsory fees in any term.
            Add compulsory fee items before assigning it to learners.
        </div>
    @endif

    {{-- Grade selector --}}
    {{-- Fixed eligible grade --}}
<div class="card border-0 shadow-sm rounded-3 mb-4">
    <div class="card-body p-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h5 class="fw-bold mb-1">Eligible Learner Grade</h5>
                <p class="text-muted small mb-0">
                    Learners are automatically restricted to the grade assigned to this fee structure.
                </p>
            </div>

            <span class="badge bg-primary-subtle text-primary px-4 py-3 fs-6">
                {{ $feeStructure->grade }}
            </span>
        </div>
    </div>
</div>

    {{-- Learners --}}
   {{ $feeStructure->grade }}

        <form action="{{ route('accountant.fees.structure.assign.store', $feeStructure->id) }}"
              method="POST"
              id="assignmentForm">

            @csrf

            

            <div class="card border-0 shadow-sm rounded-3">

                <div class="card-header bg-white border-bottom py-3">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <h5 class="fw-bold mb-1">
    Eligible Learners — {{ $feeStructure->grade }}
</h5>
                            <p class="text-muted small mb-0">
                                Select learners who should receive this fee structure.
                            </p>
                        </div>

                        <span class="badge bg-primary-subtle text-primary px-3 py-2">
                            {{ $students->total() }} learners
                        </span>
                    </div>
                </div>

                <div class="card-body">

                    @if($students->isNotEmpty())

                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                            <div class="form-check">
                                <input type="checkbox"
                                       class="form-check-input"
                                       id="selectAll">

                                <label for="selectAll" class="form-check-label fw-semibold">
                                    Select all eligible learners on this page
                                </label>
                            </div>

                            <div class="small text-muted">
                                <strong id="selectedCount">0</strong> learner(s) selected
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width:55px">Select</th>
                                        <th>Admission Number</th>
                                        <th>Learner Name</th>
                                        <th>Grade</th>
                                        <th>Stream</th>
                                        <th>Term 1</th>
                                        <th>Term 2</th>
                                        <th>Term 3</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($students as $student)
                                        @php
                                            $studentAssignedTerms = $assignedTerms[$student->id] ?? [];

                                            $allTermsAssigned = !empty($applicableTerms)
                                                && collect($applicableTerms)->every(
                                                    fn($term) => in_array($term, $studentAssignedTerms)
                                                );
                                        @endphp

                                        <tr>
                                            <td>
                                                <input type="checkbox"
                                                       class="form-check-input student-check"
                                                       name="student_ids[]"
                                                       value="{{ $student->id }}"
                                                       @checked(
                                                           !$allTermsAssigned &&
                                                           in_array($student->id, old('student_ids', []))
                                                       )
                                                       @disabled($allTermsAssigned || empty($applicableTerms))>
                                            </td>

                                            <td class="fw-semibold">
                                                {{ $student->admission_number }}
                                            </td>

                                            <td>{{ $student->full_name }}</td>
                                            <td>{{ $student->grade }}</td>
                                            <td>{{ $student->stream ?: '—' }}</td>

                                            @foreach(['Term 1', 'Term 2', 'Term 3'] as $term)
                                                <td>
                                                    @if(!in_array($term, $applicableTerms))
                                                        <span class="badge bg-light text-muted">N/A</span>
                                                    @elseif(in_array($term, $studentAssignedTerms))
                                                        <span class="badge bg-success-subtle text-success">
                                                            Assigned
                                                        </span>
                                                    @else
                                                        <span class="badge bg-warning-subtle text-warning">
                                                            Pending
                                                        </span>
                                                    @endif
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-3">
                            {{ $students->links() }}
                        </div>

                    @else
                        <div class="text-center py-5">
                            <i class="bi bi-people fs-1 text-muted"></i>
                            <h6 class="fw-bold mt-3">No learners found</h6>
                            <p class="text-muted mb-0">
                                There are no active learners recorded under {{ $feeStructure->grade }}.
                            </p>
                        </div>
                    @endif

                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 border-top pt-3 mt-3">
                        <div class="small text-muted">
                            Selected learners: <strong id="selectedCountBottom">0</strong>
                        </div>

                        <button type="submit"
                                class="btn btn-primary px-4"
                                id="assignButton"
                                @disabled($students->isEmpty() || empty($applicableTerms))>
                            <i class="bi bi-check-circle me-1"></i>
                            Assign Fees
                        </button>
                    </div>

                </div>
            </div>
        </form>

    
       
    

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const selectAll = document.getElementById('selectAll');
    const checkboxes = Array.from(document.querySelectorAll('.student-check'));
    const selectedCount = document.getElementById('selectedCount');
    const selectedCountBottom = document.getElementById('selectedCountBottom');
    const assignButton = document.getElementById('assignButton');

    function updateSelection() {
        const selected = checkboxes.filter(box => box.checked && !box.disabled).length;

        if (selectedCount) selectedCount.textContent = selected;
        if (selectedCountBottom) selectedCountBottom.textContent = selected;

        if (assignButton) {
            assignButton.disabled = selected === 0;
        }

        if (selectAll) {
            const enabled = checkboxes.filter(box => !box.disabled);

            selectAll.checked = enabled.length > 0 &&
                enabled.every(box => box.checked);

            selectAll.indeterminate = enabled.some(box => box.checked) &&
                !selectAll.checked;
        }
    }

    if (selectAll) {
        selectAll.addEventListener('change', function () {
            checkboxes.forEach(box => {
                if (!box.disabled) {
                    box.checked = selectAll.checked;
                }
            });

            updateSelection();
        });
    }

    checkboxes.forEach(box => {
        box.addEventListener('change', updateSelection);
    });

    updateSelection();
});
</script>
@endsection
