
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Student Fee Statement</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #222;
            margin: 35px;
            font-size: 13px;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 18px;
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0 0 8px;
        }

        .header p {
            margin: 3px 0;
        }

        .section {
            margin-bottom: 25px;
        }

        .section h3 {
            font-size: 15px;
            border-bottom: 1px solid #ddd;
            padding-bottom: 8px;
        }

        .details {
            width: 100%;
        }

        .details td {
            padding: 7px;
            width: 50%;
        }

        table.data {
            width: 100%;
            border-collapse: collapse;
        }

        table.data th,
        table.data td {
            border: 1px solid #ddd;
            padding: 9px;
            text-align: left;
        }

        table.data th {
            background: #f2f2f2;
        }

        .amount {
            text-align: right !important;
        }

        .summary {
            width: 100%;
            margin-top: 20px;
        }

        .summary td {
            padding: 9px;
            border-bottom: 1px solid #eee;
        }

        .total {
            font-weight: bold;
            font-size: 15px;
        }

        .footer {
            margin-top: 45px;
            text-align: center;
            color: #777;
            font-size: 11px;
        }

        @media print {
            body {
                margin: 15mm;
            }

            .no-print {
                display: none;
            }
        }
    </style>
</head>

<body>

<div class="no-print" style="text-align:right; margin-bottom:20px;">
    <button onclick="window.print()">Print Statement</button>
</div>

<div class="header">
    <h2>{{ $school->name ?? 'School Fee Statement' }}</h2>
    <p>{{ $school->address ?? '' }}</p>
    <p>{{ $school->phone ?? '' }}</p>
    <h3>STUDENT FEE STATEMENT</h3>
</div>

<div class="section">
    <h3>Learner Information</h3>

    <table class="details">
        <tr>
            <td><strong>Name:</strong> {{ $learner->full_name }}</td>
            <td><strong>Admission No:</strong> {{ $learner->admission_number }}</td>
        </tr>
        <tr>
            <td><strong>Grade:</strong> {{ $learner->grade ?? '—' }}</td>
            <td><strong>Stream:</strong> {{ $learner->stream ?? '—' }}</td>
        </tr>
        <tr>
            <td><strong>Academic Year:</strong> {{ request('academic_year', 'All Years') }}</td>
            <td><strong>Term:</strong> {{ request('term', 'All Terms') }}</td>
        </tr>
        <tr>
            <td><strong>Statement Date:</strong> {{ now()->format('d M Y') }}</td>
            <td><strong>School:</strong> {{ $school->name ?? '—' }}</td>
        </tr>
    </table>
</div>

<div class="section">
    <h3>Fee Assignments</h3>

    <table class="data">
        <thead>
            <tr>
                <th>Fee Structure</th>
                <th>Academic Year</th>
                <th>Term</th>
                <th class="amount">Amount</th>
            </tr>
        </thead>

        <tbody>
            @forelse($assignments as $assignment)
                <tr>
                    <td>{{ $assignment->feeStructure?->name ?? 'Fee Structure' }}</td>
                    <td>{{ $assignment->academic_year }}</td>
                    <td>{{ $assignment->term }}</td>
                    <td class="amount">
                        KSh {{ number_format((float) $assignment->total_amount, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">No fee assignments found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="section">
    <h3>Payment History</h3>

    <table class="data">
        <thead>
            <tr>
                <th>Date</th>
                <th>Receipt Number</th>
                <th>Payment Method</th>
                <th>Reference</th>
                <th class="amount">Amount</th>
            </tr>
        </thead>

        <tbody>
            @forelse($payments as $payment)
                <tr>
                    <td>
                        {{ $payment->payment_date
                            ? \Carbon\Carbon::parse($payment->payment_date)->format('d M Y')
                            : '—' }}
                    </td>
                    <td>{{ $payment->receipt_number ?? '—' }}</td>
                    <td>{{ $payment->payment_method ?? '—' }}</td>
                    <td>{{ $payment->transaction_reference ?? '—' }}</td>
                    <td class="amount">
                        KSh {{ number_format((float) $payment->amount_paid, 2) }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No payments recorded.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

<table class="summary">
    <tr>
        <td>Total Fees Charged</td>
        <td class="amount">
            KSh {{ number_format($totalFees, 2) }}
        </td>
    </tr>

    <tr>
        <td>Total Payments</td>
        <td class="amount">
            KSh {{ number_format($totalPaid, 2) }}
        </td>
    </tr>

    <tr class="total">
        <td>Outstanding Balance</td>
        <td class="amount">
            KSh {{ number_format($balance, 2) }}
        </td>
    </tr>
</table>

<div class="footer">
    <p>This is a computer-generated student fee statement.</p>
    <p>For enquiries, please contact the school accounts office.</p>
</div>

</body>
</html>
