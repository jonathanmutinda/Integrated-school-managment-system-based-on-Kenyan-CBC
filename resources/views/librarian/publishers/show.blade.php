
@extends('layouts.adminlte')

@section('title', 'Publisher Details')
@section('page_title', 'Publisher Details')
@section('page_subtitle', 'View publisher information and associated books.')

@section('content')

<div class="container-fluid librarian-publisher-show">

    <style>
        .librarian-publisher-show {
            color: #334155;
            font-size: 14px;
        }

        .librarian-publisher-show .detail-card,
        .librarian-publisher-show .books-card {
            background: #fff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
            overflow: hidden;
        }

        .librarian-publisher-show .card-heading {
            padding: 17px 20px;
            border-bottom: 1px solid #e2e8f0;
        }

        .librarian-publisher-show .card-body {
            padding: 22px;
        }

        .librarian-publisher-show .detail-label {
            display: block;
            color: #64748b;
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .librarian-publisher-show .detail-value {
            color: #1e293b;
            font-weight: 600;
        }

        .librarian-publisher-show .table th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            white-space: nowrap;
        }

        .librarian-publisher-show .table td {
            color: #475569;
            font-size: 13px;
            vertical-align: middle;
        }

        .librarian-publisher-show .btn-primary {
            background: #2563eb !important;
            border-color: #2563eb !important;
            color: #fff !important;
        }

        .librarian-publisher-show .empty-state {
            padding: 24px 10px;
            color: #64748b;
            text-align: center;
        }
    </style>

    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">{{ $publisher->name }}</h4>
            <p class="text-muted small mb-0">
                Publisher information and books published.
            </p>
        </div>

        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('librarian.publishers.index') }}"
               class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-1"></i> Back
            </a>

            <a href="{{ route('librarian.publishers.edit', $publisher) }}"
               class="btn btn-primary">
                <i class="bi bi-pencil me-1"></i> Edit Publisher
            </a>
        </div>
    </div>

    <div class="detail-card mb-4">
        <div class="card-heading">
            <h6 class="fw-bold mb-0">Publisher Information</h6>
        </div>

        <div class="card-body">
            <div class="row g-4">

                <div class="col-md-4">
                    <span class="detail-label">Publisher Name</span>
                    <div class="detail-value">{{ $publisher->name }}</div>
                </div>

                <div class="col-md-4">
                    <span class="detail-label">Date of Publication</span>
                    <div class="detail-value">
                        {{ $publisher->publication_date?->format('d M Y') ?? '—' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <span class="detail-label">Status</span>

                    @if($publisher->is_active)
                        <span class="badge bg-success">Active</span>
                    @else
                        <span class="badge bg-secondary">Inactive</span>
                    @endif
                </div>

                <div class="col-md-4">
                    <span class="detail-label">Books Published</span>
                    <div class="detail-value">
                        {{ $publisher->books->count() }}
                    </div>
                </div>

                <div class="col-md-4">
                    <span class="detail-label">Date Added</span>
                    <div class="detail-value">
                        {{ $publisher->created_at?->format('d M Y') ?? '—' }}
                    </div>
                </div>

                <div class="col-md-4">
                    <span class="detail-label">Last Updated</span>
                    <div class="detail-value">
                        {{ $publisher->updated_at?->format('d M Y') ?? '—' }}
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="books-card">
        <div class="card-heading d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h6 class="fw-bold mb-1">Books by this Publisher</h6>
                <small class="text-muted">
                    Books associated with {{ $publisher->name }}.
                </small>
            </div>

            <span class="badge bg-primary">
                {{ $publisher->books->count() }} Books
            </span>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th class="ps-3">S/No.</th>
                        <th>Book Title</th>
                        <th>ISBN</th>
                        <th>Edition</th>
                        <th>Publication Year</th>
                        <th>Total Copies</th>
                        <th>Available</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($publisher->books as $book)
                        <tr>
                            <td class="ps-3">{{ $loop->iteration }}</td>
                            <td class="fw-semibold">{{ $book->title }}</td>
                            <td>{{ $book->isbn ?: '—' }}</td>
                            <td>{{ $book->edition ?: '—' }}</td>
                            <td>{{ $book->publication_year ?: '—' }}</td>
                            <td>{{ $book->total_copies }}</td>
                            <td>{{ $book->available_copies }}</td>
                            <td>
                                @if($book->is_active)
                                    <span class="badge bg-success">Active</span>
                                @else
                                    <span class="badge bg-secondary">Inactive</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="bi bi-book fs-4 d-block mb-2"></i>
                                    No books are currently linked to this publisher.
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
