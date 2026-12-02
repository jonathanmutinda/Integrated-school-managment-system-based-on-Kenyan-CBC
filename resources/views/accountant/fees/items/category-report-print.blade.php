
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $categoryLabel }} Outstanding Report</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            color: #222;
            background: #fff;
            margin: 0;
            padding: 25px;
            font-size: 13px;
        }

        .report-container {
            max-width: 1100px;
            margin: auto;
        }

        .school-header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }

        .school-header h2 {
            margin: 0 0 6px;
            font-size: 23px;
            text-transform: uppercase;
        }

        .school-header p {
            margin: 3px 0;
            color: #555;
        }

        .report-title {
            text-align: center;
            margin: 20px 0;
        }

        .report-title h3 {
            margin: 0 0 6px;
            font-size: 19px;
        }

        .report-title p {
            margin: 4px 0;
            color: #555;
        }

        .filter-summary {
            margin-bottom: 20px;
            padding: 12px;
            background: #f5f5f5;
            border: 1px solid #ddd;
        }

        .summary-cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 20px;
        }

        .summary-card {
            border: 1px solid #ddd;
            padding: 15px;
            border-radius: 5px;
        }

        .summary-card span {
            display: block;
            color: #555;
            margin-bottom: 8px;
        }

        .summary-card strong {
            font-size: 17px;
        }

        .paid {
            color: #198754;
        }

        .balance {
            color: #dc3545;
        }

        .table-wrapper {
            width: 100%;
            overflow: visible;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 9px 8px;
            text-align: left;
        }

        th {
            background: #eee;
            font-weight: bold;
        }

        .text-end {
            text-align: right;
        }

        tfoot {
            font-weight: bold;
            background: #eee;
        }

        .no-data {
            text-align: center;
            padding: 25px;
        }

        .report-footer {
            margin-top: 25px;
            padding-top: 10px;
            border-top: 1px solid #ccc;
            text-align: center;
            color: #666;
            font-size: 11px;
        }

        .print-actions {
            text-align: center;
            margin: 20px 0;
        }

        .print-button {
            background: #2563eb;
            color: white;
            border: 0;
            padding: 11px 25px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        @media print {
            body {
                padding: 0;
                font-size: 11px;
            }

            .report-container {
                max-width: 100%;
            }

            .print-actions {
                display: none !important;
            }

            th {
                background: #eee !important;
                print-color-adjust: exact;
                -webkit-print-color-adjust: exact;
            }

            tr {
                page-break-inside: avoid;
            }
        }

        @media screen and (max-width: 650px) {
            .summary-cards {
                grid-template-columns: 1fr;
            }

            body {
                padding: 12px;
            }
        }
    </style>
</head>

<body>

@php
    $school = auth()->user()->school;
@endphp

<div class="report-container">

    <div class="school-header">
        <h2>{{ $school->name ?? config('app.name', 'School Management System') }}</h2>

        @if(!empty($school?->address))
            <p>{{ $school->address }}</p>
        @endif

        @if(!empty($school?->phone))
            <p>Tel: {{ $school->phone }}</p>
        @endif
    </div>

    <div class="report-title">
        <h3>{{ $categoryLabel }} Outstanding Report</h3>
        <p>Student Allocations, Payments and Outstanding Balances</p>
        <p><strong>Grade:</strong> {{ $selectedGrade ?: 'All Grades' }}</p>
    </div>

    <div class="filter-summary">
        <strong>Report Filters:</strong>
        Academic Year: {{ $filters['academic_year'] ?? 'All' }} |
        Term: {{ $filters['term'] ?? 'All' }} |
        Stream: {{ $filters['stream'] ?? 'All' }}
        @if(!empty($filters['search']))
            | Search: {{ $filters['search'] }}
        @endif
        <br>
        <strong>Generated:</strong> {{ now()->format('d M Y, h:i A') }}
    </div>

    @if($selectedGrade)

        <div class="summary-cards">

            <div class="summary-card">
                <span>Total Allocated</span>
                <strong>KSh {{ number_format($totals['charged'], 2) }}</strong>
            </div>

            <div class="summary-card">
                <span>Total Paid</span>
                <strong class="paid">
                    KSh {{ number_format($totals['paid'], 2) }}
                </strong>
            </div>

            <div class="summary-card">
                <span>Outstanding Balance</span>
                <strong class="balance">
                    KSh {{ number_format($totals['balance'], 2) }}
                </strong>
            </div>

        </div>

        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>S/No.</th>
                        <th>Admin No.</th>
                        <th>Student Name</th>
                        <th class="text-end">Total Allocated</th>
                        <th class="text-end">Amount Paid</th>
                        <th class="text-end">Balance</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($learners as $index => $learner)

                        @php
                            $charged = (float) ($learner->amount_charged ?? 0);
                            $paid = (float) ($learner->amount_paid ?? 0);
                            $balance = (float) ($learner->balance_amount ?? 0);
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $learner->student->admission_number ?? '—' }}
                            </td>

                            <td>
                                {{ $learner->student->full_name
                                    ?? $learner->student->first_name
                                    ?? 'Unknown Student' }}
                            </td>

                            <td class="text-end">
                                {{ $charged > 0 ? 'KSh '.number_format($charged, 2) : '—' }}
                            </td>

                            <td class="text-end">
                                {{ $paid > 0 ? 'KSh '.number_format($paid, 2) : '—' }}
                            </td>

                            <td class="text-end">
                                {{ $charged > 0 ? 'KSh '.number_format($balance, 2) : '—' }}
                            </td>
                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="no-data">
                                No students found matching the selected filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>

                @if($learners->count())
                    <tfoot>
                        <tr>
                            <td colspan="3">TOTAL</td>
                            <td class="text-end">
                                KSh {{ number_format($totals['charged'], 2) }}
                            </td>
                            <td class="text-end">
                                KSh {{ number_format($totals['paid'], 2) }}
                            </td>
                            <td class="text-end">
                                KSh {{ number_format($totals['balance'], 2) }}
                            </td>
                        </tr>
                    </tfoot>
                @endif
            </table>
        </div>

    @else

        <p class="no-data">No grade was selected for this report.</p>

    @endif

    <div class="report-footer">
        This is a system-generated fee category report.
    </div>

    <div class="print-actions">
        <button class="print-button" onclick="window.print()">
            Print Report
        </button>
    </div>

</div>

<script>
    window.addEventListener('load', function () {
        window.print();
    });
</script>

</body>
</html>
