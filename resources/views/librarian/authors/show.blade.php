@extends('layouts.adminlte')

@section('title', 'Author Details')
@section('page_title', 'Author Details')
@section('page_subtitle', 'View author information and associated books.')

@section('content')

<div class="container-fluid librarian-author-show">

    <style>
        .librarian-author-show {
            color: #334155;
        }

        .librarian-author-show .detail-card,
        .librarian-author-show .books-card {
            background: #fff;
            border: 1px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
            overflow: hidden;
        }

        .librarian-author-show .card-header {
            padding: 18px 22px;
            background: #fff;
            border-bottom: 1px solid #e5e7eb;
        }

        .librarian-author-show .card-body {
            padding: 24px;
        }

        .librarian-author-show .author-avatar {
            width: 65px;
            height: 65px;
            border-radius: 50%;
            background: #eff6ff;
            color: #2563eb;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .librarian-author-show .detail-label {
            color: #64748b;
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .librarian-author-show .detail-value {
            color: #1e293b;
            font-size: 14px;
            font-weight: 600;
        }

        .librarian-author-show .status-badge {
            display: inline-block;
            padding: 5px 11px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
        }

        .librarian-author-show .status-active {
            background: #dcfce7;
            color: #166534;
        }

        .librarian-author-show .status-inactive {
            background: #fee2e2;
            color: #991b1b;
        }

        .librarian-author-show table {
            min-width: 600px;
            margin-bottom: 0;
        }

        .librarian-author-show thead th {
            background: #f8fafc;
            color: #475569;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 14px 16px;
            white-space: nowrap;
        }

        .librarian-author-show tbody td {
            padding: 14px 16px;
            font-size: 13px;
            vertical-align: middle;
        }

        .librarian-author-show .empty-state {
            padding: 35px 15px;
            text-align: center;
            color: #64748b;
        }
    </style>

    {{-- Actions --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">

        <a href="{{ route('librarian.authors.index') }}"
           class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Back to Authors
        </a>

        <a href="{{ route('librarian.authors.edit', $author) }}"
           class="btn btn-primary btn-sm px-3">
            <i class="bi bi-pencil me-1"></i> Edit Author
        </a>

    </div>

    {{-- Author Information --}}
    <div class="detail-card mb-4">

        <div class="card-header">
            <h5 class="fw-bold mb-0">Author Information</h5>
        </div>

        <div class="card-body">

            <div class="d-flex align-items-center gap-3 mb-4">
                <div class="author-avatar">
                    {{ strtoupper(substr($author->name, 0, 1)) }}
                </div>

                <div>
                    <h4 class="fw-bold mb-1">{{ $author->name }}</h4>

                    @if($author->is_active)
                        <span class="status-badge status-active">Active</span>
                    @else
                        <span class="status-badge status-inactive">Inactive</span>
                    @endif
                </div>
            </div>

            <div class="row g-4">

                <div class="col-md-4">
                    <div class="detail-label">Author Name</div>
                    <div class="detail-value">{{ $author->name }}</div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Books Written</div>
                    <div class="detail-value">{{ $author->books->count() }}</div>
                </div>

                <div class="col-md-4">
                    <div class="detail-label">Status</div>
                    <div class="detail-value">
                        {{ $author->is_active ? 'Active' : 'Inactive' }}
                    </div>
                </div>

                <div class="col-12">
                    <div class="detail-label">Biography</div>

                    <div class="detail-value fw-normal"
                         style="line-height:1.7; white-space:pre-line;">
                        {{ $author->biography ?: 'No biography has been provided.' }}
                    </div>
                </div>

            </div>

        </div>

    </div>

    {{-- Associated Books --}}
    <div class="books-card">

        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h5 class="fw-bold mb-1">Books by {{ $author->name }}</h5>
                <small class="text-muted">
                    {{ $author->books->count() }} associated book(s)
                </small>
            </div>
        </div>

        <div class="table-responsive">

            <table class="table table-hover align-middle">

                <thead>
                    <tr>
                        <th style="width:65px;">S/No.</th>
                        <th>Book Title</th>
                        <th>Category</th>
                        <th>ISBN</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($author->books as $book)
                        <tr>
                            <td>{{ $loop->iteration }}</td>

                            <td class="fw-semibold text-dark">
                                {{ $book->title }}
                            </td>

                            <td>
                                {{ $book->category?->name ?? '—' }}
                            </td>

                            <td>
                                {{ $book->isbn ?? '—' }}
                            </td>

                            <td>
                                @if($book->is_active)
                                    <span class="status-badge status-active">
                                        Active
                                    </span>
                                @else
                                    <span class="status-badge status-inactive">
                                        Inactive
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="empty-state">
                                    <i class="bi bi-book fs-2 d-block mb-2"></i>
                                    <h6 class="fw-bold text-dark">No Books Linked</h6>
                                    <p class="small mb-0">
                                        No books have been assigned to this author yet.
                                    </p>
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
