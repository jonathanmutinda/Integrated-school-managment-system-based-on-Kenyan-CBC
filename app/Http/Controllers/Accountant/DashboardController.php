<?php

namespace App\Http\Controllers\Accountant;

use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends AccountantController
{
    /**
     * Accountant dashboard.
     *
     * All figures below are SAMPLE DATA that mirror the Figma design. Each
     * block is shaped like the data you would return from an Eloquent/DB
     * query, so swapping in real queries should not require view changes.
     * Money values are plain integers in KSh (format them in the view).
     */
    public function index(Request $request): View
    {
        $year = (int) $request->query('year', 2025);

        // Fee collection and expenditure: Jan–Jun (year to date)
        $collection = [1180000, 1720000, 1310000, 1640000, 1380000, 1394700];
        $expenditure = [980000, 1050000, 1120000, 1008400, 1060000, 1000000];

        $totalCollected = array_sum($collection);        // 8,624,700
        $totalExpenditure = array_sum($expenditure);     // 6,218,400

        // Collection by payment method
        $methods = collect([
            ['label' => 'M-Pesa',        'amount' => 4226103, 'colour' => '#244fb8'],
            ['label' => 'Bank Transfer', 'amount' => 2674657, 'colour' => '#5a82de'],
            ['label' => 'Cash',          'amount' => 948717,  'colour' => '#28a278'],
            ['label' => 'Cheque',        'amount' => 603729,  'colour' => '#ef9a4b'],
            ['label' => 'Other',         'amount' => 171494,  'colour' => '#9f83d5'],
        ])->map(function ($m) use ($totalCollected) {
            $m['percent'] = round($m['amount'] / $totalCollected * 100);
            return $m;
        })->all();

        return $this->render('accountant.index', [
            'isSampleData' => true,
            'year'         => $year,
            'years'        => [2025, 2024],
            'period'       => '01 Jan – 18 Jun 2025',

            // Six KPI cards -------------------------------------------------
            'kpis' => [
                [
                    'title' => 'Total Fee Collection', 'value' => $totalCollected,
                    'icon' => 'bi-graph-up-arrow', 'tone' => 'navy',
                    'detail' => 'Jan – Jun 2025', 'change' => '+12.6%', 'positive' => true,
                    'spark' => [20, 28, 24, 42, 50, 66, 62, 78],
                ],
                [
                    'title' => 'Outstanding Fees', 'value' => 1476850,
                    'icon' => 'bi-clock', 'tone' => 'red',
                    'detail' => '184 learners · KSh 628K overdue', 'change' => '8.4%', 'positive' => false,
                    'spark' => [70, 65, 60, 64, 49, 45, 39, 34],
                ],
                [
                    'title' => 'Total Expenditure', 'value' => $totalExpenditure,
                    'icon' => 'bi-bar-chart', 'tone' => 'purple',
                    'detail' => 'Jan – Jun 2025', 'change' => '+4.2%', 'positive' => false,
                    'spark' => [30, 48, 36, 58, 45, 70, 62, 68],
                ],
                [
                    'title' => 'Net Income', 'value' => $totalCollected - $totalExpenditure,
                    'icon' => 'bi-graph-up', 'tone' => 'green',
                    'detail' => 'Operating surplus', 'change' => '+28.3%', 'positive' => true,
                    'spark' => [20, 22, 36, 34, 48, 56, 63, 76],
                ],
                [
                    'title' => 'Pending Payments', 'value' => 384500,
                    'icon' => 'bi-credit-card-2-front', 'tone' => 'orange',
                    'detail' => '8 payments to verify', 'change' => 'Review', 'positive' => false,
                    'spark' => [20, 38, 26, 46, 68, 44, 55, 48],
                ],
                [
                    'title' => 'Bank / Cash Balance', 'value' => 3842500,
                    'icon' => 'bi-bank', 'tone' => 'blue',
                    'detail' => 'Across 4 active accounts', 'change' => 'Current', 'positive' => false,
                    'spark' => [38, 35, 48, 42, 62, 58, 72, 78],
                ],
            ],

            // Charts (consumed as JSON by Chart.js) ---------------------------
            'collectionChart' => [
                'labels'   => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                // Current year stops at the last month with data (null = no line)
                'current'  => array_pad($collection, 12, null),
                'previous' => [1010000, 1490000, 1120000, 1380000, 1210000, 1260000, 940000, 1330000, 1180000, 1250000, 1090000, 870000],
                'ytd'      => $totalCollected,
            ],
            'incomeExpenseChart' => [
                'labels'      => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
                'income'      => $collection,
                'expenditure' => $expenditure,
                'surplus'     => $totalCollected - $totalExpenditure,
            ],

            'paymentMethods'  => $methods,
            'totalCollected'  => $totalCollected,

            // Financial alerts ------------------------------------------------
            'alerts' => [
                ['tone' => 'orange', 'icon' => 'bi-check-circle', 'title' => '8 payments awaiting verification',
                    'text' => 'KSh 384,500 received but not verified', 'route' => 'accountant.payments.verification'],
                ['tone' => 'red', 'icon' => 'bi-clock', 'title' => '24 high outstanding balances',
                    'text' => 'Balances over KSh 60,000 need follow-up', 'route' => 'accountant.fees.outstanding'],
                ['tone' => 'purple', 'icon' => 'bi-receipt', 'title' => '3 expenses awaiting approval',
                    'text' => 'Submitted in the last 48 hours', 'route' => 'accountant.expenses.history'],
                ['tone' => 'blue', 'icon' => 'bi-bank', 'title' => 'Bank difference detected',
                    'text' => 'KSh 12,400 difference in KCB account', 'route' => 'accountant.accounting.reconciliation'],
            ],

            // Recent fee payments -----------------------------------------------
            'payments' => [
                ['receipt' => 'RCT-20481', 'student' => 'Amara Wanjiku', 'admission' => 'ELS/2024/084', 'class' => 'Grade 8 Blue',
                    'method' => 'M-Pesa', 'amount' => 48500, 'date' => Carbon::create(2025, 6, 18), 'status' => 'Verified'],
                ['receipt' => 'RCT-20480', 'student' => 'Brian Otieno', 'admission' => 'ELS/2023/142', 'class' => 'Grade 10 East',
                    'method' => 'Bank Transfer', 'amount' => 72000, 'date' => Carbon::create(2025, 6, 18), 'status' => 'Pending'],
                ['receipt' => 'RCT-20479', 'student' => 'Nia Kamau', 'admission' => 'ELS/2025/031', 'class' => 'Grade 5 Green',
                    'method' => 'M-Pesa', 'amount' => 36250, 'date' => Carbon::create(2025, 6, 17), 'status' => 'Verified'],
                ['receipt' => 'RCT-20478', 'student' => 'Victor Kiptoo', 'admission' => 'ELS/2022/098', 'class' => 'Grade 11 West',
                    'method' => 'Cheque', 'amount' => 64000, 'date' => Carbon::create(2025, 6, 17), 'status' => 'Rejected'],
                ['receipt' => 'RCT-20477', 'student' => 'Zuri Achieng', 'admission' => 'ELS/2024/115', 'class' => 'Grade 7 Red',
                    'method' => 'Cash', 'amount' => 42700, 'date' => Carbon::create(2025, 6, 16), 'status' => 'Verified'],
                ['receipt' => 'RCT-20476', 'student' => 'Ibrahim Noor', 'admission' => 'ELS/2023/067', 'class' => 'Grade 9 North',
                    'method' => 'M-Pesa', 'amount' => 55000, 'date' => Carbon::create(2025, 6, 16), 'status' => 'Pending'],
            ],
            'paymentsTotal' => 48,
        ]);
    }
}
