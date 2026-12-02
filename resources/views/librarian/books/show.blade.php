
@extends('layouts.adminlte')

@section('title', 'Book Issue Details')
@section('page_title', 'Book Issue Details')
@section('page_subtitle', 'View the complete library book issue record.')

@section('content')

<div class="container-fluid librarian-issue-show">

    <style>
        .librarian-issue-show .detail-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 11px;
            box-shadow: 0 2px 7px rgba(15, 23, 42, .04);
        }

        .librarian-issue-show .section-heading {
            color: #101828;
            font-size: 15px;
            font-weight: 700;
            padding-bottom: 13px;
            border-bottom: 1px solid #eaecf0;
            margin-bottom: 20px;
        }

        .librarian-issue-show .detail-label {
            color: #667085;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .librarian-issue-show .detail-value {
            color: #344054;
            font-size: 14px;
            font-weight: 600;
            overflow-wrap: anywhere;
        }

        .librarian-issue-show .detail-item {
            margin-bottom: 22px;
        }

        .librarian-issue-show .status-badge {
            display: inline-block;
            padding: 6px 11px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
        }

        .librarian-issue-show .status-issued {
            color: #175cd3;
            background: #eff8ff;
        }

        .librarian-issue-show .status-returned {
            color: #067647;
            background: #ecfdf3;
        }

        .librarian-issue-show .status-overdue {
            color: #b42318;
            background: #fef3f2;
        }

        .librarian-issue-show .btn {
            min-height: 39px;
            border-radius: 7px;
            font-weight: 600;
            padding: 8px 16px;
        }
    </style>

    @php
        $borrowerName = $issue->student
            ? ($issue->student->full_name ?? '—')
            : ($issue->teacher->user->name ?? '—');

        $phone = $issue->student
            ? $issue->student->guardian_phone
            : ($issue->teacher->phone ?? null);

        $email = $issue->student
            ? $issue->student->guardian_email
            : ($issue->teacher->user->email ?? null);

        $isOverdue = $issue->status === 'issued'
            && $issue->due_date
            && $issue->due_date->lt(today());

        $displayStatus = $isOverdue ? 'Overdue' : ucfirst($issue->status);

        $statusClass = $isOverdue
            ? 'status-overdue'
            : ($issue->status === 'returned' ? 'status-returned' : 'status-issued');
    @endphp

    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">

        <div>
            <h4 class="fw-bold mb-1">Issue Record</h4>
            <p class="text-muted mb-0">
                Details of the book issued to {{ $borrowerName }}.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">

            @if ($issue->status === 'issued')
                <a href="{{ route('librarian.books.edit', $issue) }}" class="btn btn-primary">
                    <i class="bi bi-pencil me-1"></i> Edit Issue
                </a>
            @endif

            <a href="{{ route('librarian.books.index') }}" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

        </div>

    </div>

    {{-- Status summary --}}
    <div class="detail-card p-3 mb-4">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">

            <div>
                <div class="detail-label mb-1">Issue Status</div>

                <span class="status-badge {{ $statusClass }}">
                    {{ $displayStatus }}
                </span>
            </div>

            <div class="text-md-end">
                <div class="detail-label mb-1">Issue Reference</div>
                <div class="detail-value">
                    ISS-{{ str_pad($issue->id, 5, '0', STR_PAD_LEFT) }}
                </div>
            </div>

        </div>

    </div>

    <div class="row g-4">

        {{-- Borrower information --}}
        <div class="col-12 col-lg-6">

            <div class="detail-card p-4 h-100">

                <h6 class="section-heading">
                    <i class="bi bi-person me-2 text-primary"></i>
                    Borrower Information
                </h6>

                <div class="detail-item">
                    <div class="detail-label">Full Name</div>
                    <div class="detail-value">{{ $borrowerName }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Borrower Type</div>
                    <div class="detail-value">
                        {{ $issue->student ? 'Student' : 'Teacher' }}
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">
                        {{ $issue->student ? 'Admission Number' : 'Employee Number' }}
                    </div>

                    <div class="detail-value">
                        {{ $issue->student
                            ? ($issue->student->admission_number ?? '—')
                            : ($issue->teacher->employee_number ?? '—') }}
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Phone Number</div>
                    <div class="detail-value">{{ $phone ?: '—' }}</div>
                </div>

                <div class="detail-item mb-0">
                    <div class="detail-label">Email Address</div>
                    <div class="detail-value">{{ $email ?: '—' }}</div>
                </div>

            </div>

        </div>

        {{-- Book information --}}
        <div class="col-12 col-lg-6">

            <div class="detail-card p-4 h-100">

                <h6 class="section-heading">
                    <i class="bi bi-book me-2 text-primary"></i>
                    Book Information
                </h6>

                <div class="detail-item">
                    <div class="detail-label">Book Title</div>
                    <div class="detail-value">{{ $issue->book->title ?? '—' }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Author</div>
                    <div class="detail-value">{{ $issue->book->author->name ?? '—' }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Category</div>
                    <div class="detail-value">{{ $issue->book->category->name ?? '—' }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">ISBN</div>
                    <div class="detail-value">{{ $issue->book->isbn ?: '—' }}</div>
                </div>

                <div class="detail-item mb-0">
                    <div class="detail-label">Shelf Location</div>
                    <div class="detail-value">{{ $issue->book->shelf_location ?: '—' }}</div>
                </div>

            </div>

        </div>

        {{-- Issue dates --}}
        <div class="col-12">

            <div class="detail-card p-4">

                <h6 class="section-heading">
                    <i class="bi bi-calendar-event me-2 text-primary"></i>
                    Issue and Return Dates
                </h6>

                <div class="row g-3">

                    <div class="col-12 col-md-4">
                        <div class="detail-label">Issued Date</div>
                        <div class="detail-value">
                            {{ $issue->issued_at?->format('d M Y') ?? '—' }}
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="detail-label">Expected Return Date</div>
                        <div class="detail-value">
                            {{ $issue->due_date?->format('d M Y') ?? '—' }}
                        </div>
                    </div>

                    <div class="col-12 col-md-4">
                        <div class="detail-label">Actual Return Date</div>
                        <div class="detail-value">
                            {{ $issue->returned_at?->format('d M Y') ?? 'Not yet returned' }}
                        </div>
                    </div>

                </div>

            </div>

        </div>

        {{-- Additional information --}}
        <div class="col-12">

            <div class="detail-card p-4">

                <h6 class="section-heading">
                    <i class="bi bi-card-text me-2 text-primary"></i>
                    Additional Information
                </h6>

                <div class="row g-3">

                    <div class="col-12 col-md-6">
                        <div class="detail-label">Issued By</div>
                        <div class="detail-value">
                            {{ $issue->issuedBy->name ?? '—' }}
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="detail-label">Notes</div>
                        <div class="detail-value">
                            {{ $issue->notes ?: 'No additional notes.' }}
                        </div>
                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection
