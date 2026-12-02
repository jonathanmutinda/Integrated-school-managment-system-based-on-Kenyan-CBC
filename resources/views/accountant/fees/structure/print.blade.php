
@php
    $allItems = $structure->items;

    $terms = ['Term 1', 'Term 2', 'Term 3'];

    $annualCompulsoryTotal = $allItems
        ->filter(fn ($item) => !(bool) $item->is_optional)
        ->sum('amount');

    $annualOptionalTotal = $allItems
        ->filter(fn ($item) => (bool) $item->is_optional)
        ->sum('amount');

    $termTotals = [];

    foreach ($terms as $term) {
        $termItems = $allItems->where('term', $term);

        $termTotals[$term] = [
            'compulsory' => $termItems
                ->filter(fn ($item) => !(bool) $item->is_optional)
                ->sum('amount'),

            'optional' => $termItems
                ->filter(fn ($item) => (bool) $item->is_optional)
                ->sum('amount'),
        ];
    }
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $structure->name }} - Fee Structure</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 35px;
            font-size: 13px;
            line-height: 1.5;
        }

        .actions {
            margin-bottom: 25px;
            display: flex;
            gap: 10px;
        }

        .print-btn {
            background: #0d6efd;
            color: #fff;
            border: none;
            padding: 11px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 13px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #222;
        }

        .header h1 {
            margin: 0 0 5px;
            font-size: 24px;
            text-transform: uppercase;
        }

        .header h2 {
            margin: 12px 0 5px;
            font-size: 17px;
        }

        .header p {
            margin: 5px 0;
            color: #555;
        }

        .details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px 25px;
            margin-bottom: 25px;
            padding: 15px;
            background: #f7f8fa;
            border: 1px solid #ddd;
        }

        .detail-item strong {
            display: inline-block;
            min-width: 115px;
        }

        h3 {
            font-size: 16px;
            margin: 25px 0 12px;
        }

        .section-description {
            color: #666;
            font-size: 12px;
            margin-top: -7px;
            margin-bottom: 12px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 22px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
        }

        th {
            background: #f1f4f8;
            text-align: left;
        }

        .amount {
            text-align: right;
            white-space: nowrap;
        }

        .compulsory {
            color: #198754;
            font-weight: bold;
        }

        .optional {
            color: #087990;
            font-weight: bold;
        }

        .term-heading {
            background: #f1f4f8;
            font-weight: bold;
            padding: 10px;
            margin-top: 20px;
            border: 1px solid #ddd;
        }

        .term-summary {
            display: flex;
            justify-content: space-between;
            gap: 15px;
            padding: 10px;
            border: 1px solid #ddd;
            border-top: none;
            margin-bottom: 0;
        }

        .summary-box {
            border: 1px solid #ddd;
            padding: 15px;
            margin-top: 20px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 7px 0;
            gap: 15px;
        }

        .summary-row.total {
            border-top: 1px solid #ddd;
            margin-top: 8px;
            padding-top: 12px;
            font-size: 16px;
            font-weight: bold;
        }

        .footer {
            margin-top: 40px;
            padding-top: 15px;
            border-top: 1px solid #ddd;
            font-size: 11px;
            color: #666;
            text-align: center;
        }

        .empty {
            text-align: center;
            color: #777;
            padding: 15px;
        }

        @media print {
            body {
                margin: 10mm;
                font-size: 11px;
            }

            .actions {
                display: none;
            }

            .header,
            .term-heading,
            th {
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            table {
                page-break-inside: avoid;
            }

            .summary-box {
                page-break-inside: avoid;
            }
        }

        @media screen and (max-width: 600px) {
            body {
                margin: 15px;
            }

            .details {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

    {{-- PRINT ACTION --}}
    <div class="actions">
        <button class="print-btn" onclick="window.print()">
            Print / Save as PDF
        </button>
    </div>


    {{-- SCHOOL HEADER --}}
    <div class="header">

        <h1>
            {{ $school['name'] ?? config('app.name') }}
        </h1>

        <h2>OFFICIAL FEE STRUCTURE</h2>

        <p>{{ $structure->name }}</p>

        <p>
            Academic Year {{ $structure->academic_year }}
        </p>

    </div>


    {{-- STRUCTURE DETAILS --}}
    <div class="details">

        <div class="detail-item">
            <strong>Academic Year:</strong>
            {{ $structure->academic_year }}
        </div>

        <div class="detail-item">
            <strong>Grade:</strong>
            {{ $structure->grade }}
        </div>

        <div class="detail-item">
            <strong>Stream:</strong>
            {{ $structure->stream ?: 'All streams' }}
        </div>

        <div class="detail-item">
            <strong>Category:</strong>
            {{ ucfirst($structure->student_category) }}
        </div>

        <div class="detail-item">
            <strong>Status:</strong>
            {{ ucfirst($structure->status) }}
        </div>

    </div>


    {{-- ANNUAL FEE SUMMARY --}}
    <h3>Annual Fee Summary</h3>

    <p class="section-description">
        Compulsory charges are separated from optional services.
    </p>

    <table>

        <thead>
            <tr>
                <th>Academic Term</th>
                <th class="amount">Compulsory Fees (KSh)</th>
                <th class="amount">Optional Fees (KSh)</th>
            </tr>
        </thead>

        <tbody>

            @foreach($terms as $term)

                <tr>
                    <td>{{ $term }}</td>

                    <td class="amount compulsory">
                        {{ number_format((float) $termTotals[$term]['compulsory'], 2) }}
                    </td>

                    <td class="amount optional">
                        {{ number_format((float) $termTotals[$term]['optional'], 2) }}
                    </td>
                </tr>

            @endforeach

        </tbody>

    </table>


    {{-- DETAILED FEE BREAKDOWN --}}
    <h3>Detailed Fee Breakdown</h3>

    @foreach($terms as $term)

        @php
            $termItems = $allItems->where('term', $term);
        @endphp

        <div class="term-heading">
            {{ $term }}
        </div>

        <table>

            <thead>
                <tr>
                    <th>Fee Description</th>
                    <th>Classification</th>
                    <th class="amount">Amount (KSh)</th>
                </tr>
            </thead>

            <tbody>

                @forelse($termItems as $item)

                    <tr>
                        <td>{{ $item->name }}</td>

                        <td>
                            @if($item->is_optional)
                                <span class="optional">Optional</span>
                            @else
                                <span class="compulsory">Compulsory</span>
                            @endif
                        </td>

                        <td class="amount">
                            {{ number_format((float) $item->amount, 2) }}
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="3" class="empty">
                            No fee items registered for {{ $term }}.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

        <div class="term-summary">

            <span class="compulsory">
                Compulsory: KSh
                {{ number_format((float) $termTotals[$term]['compulsory'], 2) }}
            </span>

            <span class="optional">
                Optional: KSh
                {{ number_format((float) $termTotals[$term]['optional'], 2) }}
            </span>

        </div>

    @endforeach


    {{-- ANNUAL TOTALS --}}
    <div class="summary-box">

        <h3 style="margin-top: 0;">
            Annual Totals
        </h3>

        <div class="summary-row">
            <span>Annual Compulsory Fees</span>

            <strong class="compulsory">
                KSh {{ number_format((float) $annualCompulsoryTotal, 2) }}
            </strong>
        </div>

        <div class="summary-row">
            <span>Annual Optional Fees</span>

            <strong class="optional">
                KSh {{ number_format((float) $annualOptionalTotal, 2) }}
            </strong>
        </div>

        <div class="summary-row total">
            <span>Compulsory Amount Payable</span>

            <span>
                KSh {{ number_format((float) $annualCompulsoryTotal, 2) }}
            </span>
        </div>

        <p class="section-description" style="margin: 8px 0 0;">
            Optional services are not included in the compulsory amount payable.
            They apply only to learners who use or select those services.
        </p>

    </div>


    {{-- PAYMENT SCHEDULE --}}
    @if($structure->schedules->isNotEmpty())

        <h3>Payment Schedule</h3>

        <table>

            <thead>
                <tr>
                    <th>Term</th>
                    <th>Instalment</th>
                    <th class="amount">Percentage</th>
                    <th>Due Date</th>
                </tr>
            </thead>

            <tbody>

                @foreach($terms as $term)

                    @foreach($structure->schedules->where('term', $term) as $schedule)

                        <tr>
                            <td>{{ $term }}</td>

                            <td>{{ $schedule->name }}</td>

                            <td class="amount">
                                {{ number_format((float) $schedule->percentage, 2) }}%
                            </td>

                            <td>
                                {{ $schedule->due_date?->format('d M Y') ?? 'Not specified' }}
                            </td>
                        </tr>

                    @endforeach

                @endforeach

            </tbody>

        </table>

    @endif


    {{-- FOOTER --}}
    <div class="footer">

        Generated on {{ now()->format('d M Y H:i') }}.

        <br>

        Please retain this fee structure for your records.

    </div>

</body>
</html>
