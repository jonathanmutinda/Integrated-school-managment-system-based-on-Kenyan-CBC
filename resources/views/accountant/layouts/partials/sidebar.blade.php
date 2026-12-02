@php
    /*
     * Sidebar definition: [label, bootstrap-icon, route name, badge key (optional)].
     * Add or reorder links here. Active state is derived from the route name.
     */
    $navGroups = [
        'MAIN' => [
            ['Dashboard', 'bi-grid-1x2', 'accountant.dashboard'],
        ],
        'FEE MANAGEMENT' => [
            ['Fee Structure',          'bi-journal-text',    'accountant.fees.structure'],
            ['Student Fee Statements', 'bi-people',          'accountant.fees.statements'],
            ['Fee Balances',           'bi-wallet2',         'accountant.fees.balances'],
            ['Outstanding Fees',       'bi-clock',           'accountant.fees.outstanding'],
            ['Payment Plans',          'bi-calendar2-check', 'accountant.fees.plans'],
        ],
        'PAYMENTS' => [
    ['All Payments',          'bi-credit-card-2-front',    'accountant.payments.index'],
    ['Daily Payment Report',  'bi-calendar-date',          'accountant.payments.daily-report'],
    ['Payment Verification',  'bi-check-circle',           'accountant.payments.verification', 'payment_verification'],
    ['Payment Receipts',      'bi-receipt',                'accountant.payments.receipts'],
    ['Refunds & Adjustments', 'bi-arrow-counterclockwise', 'accountant.payments.refunds'],
],
        'EXPENDITURE' => [
            ['Record Expenses',   'bi-plus-circle',  'accountant.expenses.create'],
            ['Expense Categories','bi-tag',          'accountant.expenses.categories'],
            ['Expense History',   'bi-clock-history','accountant.expenses.history'],
        ],
        'FINANCIAL REPORTS' => [
            ['Income Reports', 'bi-file-earmark-bar-graph', 'accountant.statements.income-statement'],
            ['Expenditure Reports',    'bi-bar-chart',              'accountant.reports.expenditure'],
            ['Fee Collection Reports', 'bi-file-earmark-text',      'accountant.reports.fee-collection'],
            ['Financial Summary',      'bi-graph-up',               'accountant.reports.summary'],
        ],
        'ACCOUNTING' => [
            ['Chart of Accounts',  'bi-book',                         'accountant.accounting.chart'],
            ['Journal Entries',    'bi-journal-plus',                 'accountant.accounting.journals'],
            ['General Ledger',     'bi-layout-text-sidebar-reverse',  'accountant.accounting.ledger'],
            ['Bank Reconciliation','bi-bank',                         'accountant.accounting.reconciliation'],
        ],
        'FINANCIAL STATEMENTS' => [
            ['Balance Sheet',       'bi-layout-split',  'accountant.statements.balance-sheet'],
            ['Income Statement',    'bi-graph-up-arrow','accountant.statements.income-statement'],
            ['Cash Flow Statement', 'bi-cash-stack',    'accountant.statements.cash-flow'],
            ['Trial Balance',       'bi-table',         'accountant.statements.trial-balance'],
            ['Accounts Receivable', 'bi-wallet2',       'accountant.statements.receivable'],
            ['Accounts Payable',    'bi-receipt',       'accountant.statements.payable'],
        ],
        'ACCOUNT' => [
            ['My Profile', 'bi-person', 'accountant.profile'],
            ['Settings',   'bi-gear',   'accountant.settings'],
        ],
    ];
@endphp

<aside class="app-sidebar" data-bs-theme="light">

    {{-- Brand --}}
    <div class="sidebar-brand">
        <a href="{{ route('accountant.dashboard') }}" class="brand-link">
            <span class="brand-mark"><span>E</span></span>
            <span class="brand-text">
                <strong>Elimu</strong>
                <small>School Management</small>
            </span>
        </a>
    </div>

    <div class="sidebar-wrapper">
        {{-- School card --}}
        <div class="school-mini">
            <div class="school-logo">{{ $school['initials'] ?? 'EA' }}</div>
            <div class="lh-sm">
                <b class="d-block">{{ $school['name'] ?? config('app.name') }}</b>
                <small class="text-secondary">{{ $school['campus'] ?? '' }}</small>
            </div>
        </div>

        <nav class="mt-1">
            <ul class="nav sidebar-menu flex-column" role="navigation" aria-label="Main navigation">
                @foreach ($navGroups as $label => $items)
                    @php
                        $groupId = 'nav-group-' . \Illuminate\Support\Str::slug($label);
                    @endphp

                    <li class="nav-group">
                        <button class="nav-label" type="button"
                                data-bs-toggle="collapse" data-bs-target="#{{ $groupId }}"
                                aria-expanded="true">
                            <span>{{ $label }}</span>
                            <i class="bi bi-chevron-down"></i>
                        </button>
                        {{-- Groups stay open by default, as in the design --}}
                        <ul class="nav flex-column collapse show" id="{{ $groupId }}">
                            @foreach ($items as $item)
                                @php
                                    [$text, $icon, $routeName] = $item;
                                    $badge = isset($item[3]) ? ($navBadges[$item[3]] ?? 0) : 0;
                                @endphp
                                <li class="nav-item">
                                    <a href="{{ route($routeName) }}"
                                       class="nav-link {{ request()->routeIs($routeName) ? 'active' : '' }}">
                                        <i class="nav-icon bi {{ $icon }}"></i>
                                        <p>{{ $text }}</p>
                                        @if ($badge > 0)
                                            <span class="nav-badge">{{ $badge }}</span>
                                        @endif
                                    </a>
                                </li>
                            @endforeach

                            @if ($label === 'ACCOUNT')
                                <li class="nav-item">
                                    <form method="POST" action="{{ route('accountant.logout') }}">
                                        @csrf
                                        <button type="submit" class="nav-link w-100 text-start border-0 bg-transparent">
                                            <i class="nav-icon bi bi-box-arrow-right"></i>
                                            <p>Logout</p>
                                        </button>
                                    </form>
                                </li>
                            @endif
                        </ul>
                    </li>
                @endforeach
            </ul>
        </nav>

        <a href="#" class="sidebar-help">
            <i class="bi bi-file-earmark-bar-graph fs-4"></i>
            <span class="flex-grow-1">
                <b class="d-block">Need help?</b>
                <small>Visit the finance help centre</small>
            </span>
            <i class="bi bi-chevron-right small"></i>
        </a>
    </div>
</aside>
