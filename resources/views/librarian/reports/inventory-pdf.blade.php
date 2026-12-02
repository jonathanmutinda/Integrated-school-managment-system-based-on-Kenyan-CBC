
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Book Inventory Report</title>

    <style>
        @page {
            margin: 25px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #334155;
        }

        .school-header {
            text-align: center;
            border-bottom: 2px solid #1e40af;
            padding-bottom: 12px;
            margin-bottom: 15px;
        }

        .school-name {
            font-size: 19px;
            font-weight: bold;
            color: #1e3a8a;
            margin-bottom: 5px;
        }

        .school-contact {
            font-size: 9px;
            color: #64748b;
        }

        .report-title {
            font-size: 15px;
            font-weight: bold;
            color: #1e3a8a;
            margin-top: 12px;
        }

        .report-meta {
            margin-top: 8px;
            font-size: 9px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th {
            background-color: #1e3a8a;
            color: #ffffff;
            padding: 8px 5px;
            text-align: left;
            font-size: 8px;
        }

        td {
            border: 1px solid #dbe2ea;
            padding: 7px 5px;
            font-size: 8px;
        }

        tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .number {
            text-align: center;
        }

        .footer {
            margin-top: 20px;
            border-top: 1px solid #cbd5e1;
            padding-top: 8px;
            font-size: 8px;
            color: #64748b;
        }

        .signatures {
            margin-top: 35px;
            width: 100%;
        }

        .signatures td {
            border: none;
            padding: 8px 20px 0 0;
        }
    </style>
</head>

<body>

    <div class="school-header">
        <div class="school-name">
            {{ $school?->name ?? 'School Name' }}
        </div>

        <div class="school-contact">
            {{ $school?->address ?? '' }}

            @if($school?->phone)
                | Phone: {{ $school->phone }}
            @endif

            @if($school?->email)
                | Email: {{ $school->email }}
            @endif
        </div>

        <div class="report-title">
            LIBRARY BOOK INVENTORY REPORT
        </div>

        <div class="report-meta">
            Generated: {{ $generatedAt->format('d M Y, h:i A') }}
            &nbsp; | &nbsp;
            Total Book Titles: {{ $books->count() }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>ISBN</th>
                <th>Book Title</th>
                <th>Category</th>
                <th>Author</th>
                <th>Publisher</th>
                <th class="number">Total</th>
                <th class="number">Available</th>
                <th class="number">Issued</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>
            @forelse($books as $index => $book)
                @php
                    $issued = max(
                        0,
                        (int) $book->total_copies - (int) $book->available_copies
                    );

                    $status = !$book->is_active
                        ? 'Inactive'
                        : ($book->available_copies > 0
                            ? 'Available'
                            : 'Out of Stock');
                @endphp

                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $book->isbn ?: '—' }}</td>
                    <td>{{ $book->title }}</td>
                    <td>{{ $book->category?->name ?? '—' }}</td>
                    <td>{{ $book->author?->name ?? '—' }}</td>
                    <td>{{ $book->publisher?->name ?? '—' }}</td>
                    <td class="number">{{ $book->total_copies }}</td>
                    <td class="number">{{ $book->available_copies }}</td>
                    <td class="number">{{ $issued }}</td>
                    <td>{{ $status }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="number">
                        No inventory records found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <table class="signatures">
        <tr>
            <td>
                Prepared by: __________________________
            </td>
            <td>
                Approved by: __________________________
            </td>
        </tr>
    </table>

    <div class="footer">
        {{ $school?->name ?? 'School Name' }} |
        Library Inventory Report |
        Generated {{ $generatedAt->format('d M Y') }}
    </div>

</body>
</html>
