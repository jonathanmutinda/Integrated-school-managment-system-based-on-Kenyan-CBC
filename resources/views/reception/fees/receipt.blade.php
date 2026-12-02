
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Receipt - {{ $payment->receipt_number }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f3f4f6;
            color: #222;
            margin: 0;
            padding: 30px;
            font-size: 14px;
        }

        .receipt {
            max-width: 760px;
            margin: 0 auto;
            background: #fff;
            padding: 40px;
            border: 1px solid #e5e7eb;
        }

        .header {
            text-align: center;
            border-bottom: 2px solid #222;
            padding-bottom: 20px;
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0 0 8px;
        }

        .header p {
            margin: 4px 0;
            color: #555;
        }

        .receipt-title {
            margin-top: 20px;
            font-size: 20px;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .receipt-number {
            text-align: center;
            margin-bottom: 25px;
            color: #555;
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
            border-collapse: collapse;
        }

        .details td {
            padding: 9px 6px;
            width: 50%;
            vertical-align: top;
        }

        .label {
            color: #666;
            font-size: 12px;
            display: block;
            margin-bottom: 4px;
        }

        .value {
            font-weight: 600;
        }

        .items-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        .items-table th,
        .items-table td {
            border: 1px solid #ddd;
            padding: 11px 10px;
        }

        .items-table th {
            background: #f1f5f9;
            text-align: left;
            font-size: 12px;
        }

        .items-table .amount {
            text-align: right;
            white-space: nowrap;
        }

        .items-table tfoot td {
            font-weight: bold;
            background: #f8fafc;
        }

        .amount-box {
            background: #f8fafc;
            border: 1px solid #ddd;
            padding: 20px;
            text-align: center;
            margin-top: 20px;
        }

        .amount-box span {
            display: block;
            color: #666;
            margin-bottom: 8px;
        }

        .amount-box strong {
            font-size: 26px;
        }

        .footer {
            margin-top: 40px;
            text-align: center;
            color: #777;
            font-size: 12px;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }

        .actions {
            max-width: 760px;
            margin: 0 auto 15px;
            text-align: right;
        }

        .actions button,
        .actions a {
            display: inline-block;
            padding: 10px 16px;
            border: 0;
            border-radius: 5px;
            background: #2563eb;
            color: #fff;
            text-decoration: none;
            cursor: pointer;
            font-size: 13px;
        }

        .actions a {
            background: #64748b;
        }

        @media print {
            body {
                background: #fff;
                padding: 0;
            }

            .receipt {
                border: none;
                padding: 15mm;
            }

            .no-print {
                display: none !important;
            }
        }
    </style>
</head>

<body>

    @php
        $student = $payment->student;
        $school = $payment->school;

        $method = match (strtolower($payment->payment_method ?? '')) {
            'mpesa' => 'M-Pesa',
            'bank' => 'Bank Transfer',
            'cash' => 'Cash',
            'cheque' => 'Cheque',
            default => ucfirst($payment->payment_method ?? 'Other'),
        };

        $allocations = $payment->itemAllocations ?? collect();

        $totalAllocated = $allocations->sum(function ($allocation) {
            return (float) $allocation->amount_allocated;
        });
    @endphp

    <div class="actions no-print">
        <a href="{{ route($historyRoute ?? 'reception.fees.history') }}">
            Back to history
        </a>

        <button onclick="window.print()">
            Print Receipt
        </button>
    </div>

    <div class="receipt">

        <!-- SCHOOL HEADER -->

        <div class="header">
            <h2>{{ $school->name ?? 'School' }}</h2>

            <p>{{ $school->address ?? '' }}</p>
            <p>{{ $school->phone ?? '' }}</p>

            <div class="receipt-title">
                OFFICIAL PAYMENT RECEIPT
            </div>
        </div>

        <!-- RECEIPT NUMBER -->

        <div class="receipt-number">
            Receipt Number:
            <strong>{{ $payment->receipt_number }}</strong>
        </div>

        <!-- STUDENT INFORMATION -->

        <div class="section">
            <h3>Student Information</h3>

            <table class="details">
                <tr>
                    <td>
                        <span class="label">Student Name</span>
                        <span class="value">
                            {{ $student?->full_name ?? 'Unknown Student' }}
                        </span>
                    </td>

                    <td>
                        <span class="label">Admission Number</span>
                        <span class="value">
                            {{ $student?->admission_number ?? '—' }}
                        </span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <span class="label">Grade</span>
                        <span class="value">
                            {{ $student?->grade ?? '—' }}
                        </span>
                    </td>

                    <td>
                        <span class="label">Stream</span>
                        <span class="value">
                            {{ $student?->stream ?? '—' }}
                        </span>
                    </td>
                </tr>
            </table>
        </div>

        <!-- PAYMENT INFORMATION -->

        <div class="section">
            <h3>Payment Information</h3>

            <table class="details">
                <tr>
                    <td>
                        <span class="label">Payment Date</span>
                        <span class="value">
                            {{ $payment->payment_date?->format('d M Y') ?? '—' }}
                        </span>
                    </td>

                    <td>
                        <span class="label">Payment Method</span>
                        <span class="value">{{ $method }}</span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <span class="label">Transaction Reference</span>
                        <span class="value">
                            {{ $payment->transaction_reference ?? '—' }}
                        </span>
                    </td>

                    <td>
                        <span class="label">Payment Description</span>
                        <span class="value">
                            School Fees
                        </span>
                    </td>
                </tr>
            </table>
        </div>

        <!-- ACTUAL FEE ITEMS PAID -->

        <div class="section">
            <h3>Fee Items Paid</h3>

            <table class="items-table">
                <thead>
                    <tr>
                        <th style="width: 10%;">No.</th>
                        <th>Fee Item</th>
                        <th class="amount">Amount Paid</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($allocations as $index => $allocation)

                        @php
                            $feeItemName = $allocation
                                ->studentFeeItemAssignment
                                ?->feeItem
                                ?->name ?? 'Fee item';
                        @endphp

                        <tr>
                            <td>{{ $index + 1 }}</td>

                            <td>
                                {{ $feeItemName }}
                            </td>

                            <td class="amount">
                                KES {{ number_format(
                                    (float) $allocation->amount_allocated,
                                    2
                                ) }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="3" style="text-align:center;">
                                No individual fee item allocations found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

                <tfoot>
                    <tr>
                        <td colspan="2" class="amount">
                            Total Allocated
                        </td>

                        <td class="amount">
                            KES {{ number_format($totalAllocated, 2) }}
                        </td>
                    </tr>
                </tfoot>
            </table>

            <!-- TOTAL PAYMENT -->

            <div class="amount-box">
                <span>Amount Received</span>

                <strong>
                    KSh {{ number_format(
                        (float) $payment->amount_paid,
                        2
                    ) }}
                </strong>
            </div>
        </div>

        <!-- FOOTER -->

        <div class="footer">
            <p>
                <strong>Thank you for your payment.</strong>
            </p>

            <p>
                This is a computer-generated receipt.
                Please retain it for your records.
            </p>

            <p>
                Issued on {{ now()->format('d M Y, h:i A') }}
            </p>
        </div>

    </div>

    @if($autoPrint)
        <script>
            window.addEventListener('load', function () {
                window.print();
            });
        </script>
    @endif

</body>
</html>
