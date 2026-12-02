@extends('accountant.layouts.app')

@section('title', 'Accountant Dashboard')
@section('breadcrumb', 'Dashboard')

@php
    $money = fn ($n) => number_format($n);
    $statusTone = fn ($s) => match (strtolower($s)) {
        'verified', 'posted', 'active', 'reconciled' => 'green',
        'pending', 'draft'                           => 'orange',
        'rejected', 'overdue'                        => 'red',
        default                                      => 'blue',
    };
@endphp

@section('content')

    {{-- ───────── Page intro ───────── --}}
    <div class="page-intro">
        <div>
            <div class="eyebrow">FINANCE MODULE</div>
            <h1>Accountant Dashboard</h1>
            <p>Monitor school finances, fee collection, payments, expenditure and financial performance.</p>
        </div>
        <div class="intro-actions">
            <div class="date-control"><i class="bi bi-calendar3"></i><span>{{ $period }}</span></div>
            <form method="GET" action="{{ route('accountant.dashboard') }}">
                <select name="year" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Academic year">
                    @foreach ($years as $y)
                        <option value="{{ $y }}" @selected($year == $y)>{{ $y }} Academic Year</option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>

    @if ($isSampleData)
        <div class="sample-note">
            <span class="sample-tag">Sample data</span>
            Figures shown are illustrative and do not represent live financial records.
        </div>
    @endif

    {{-- ───────── KPI cards ───────── --}}
    <div class="row row-cols-2 row-cols-md-3 row-cols-xxl-6 g-3 mb-3">
        @foreach ($kpis as $kpi)
            @php
                $n = count($kpi['spark']);
                $points = collect($kpi['spark'])
                    ->map(fn ($v, $i) => round($i * (100 / ($n - 1)), 2) . ',' . round(45 - $v * 0.42, 2))
                    ->implode(' ');
            @endphp
            <div class="col">
                <div class="card kpi-card h-100">
                    <div class="card-body">
                        <div class="kpi-icon tone-{{ $kpi['tone'] }}"><i class="bi {{ $kpi['icon'] }}"></i></div>
                        <div class="kpi-title">{{ $kpi['title'] }}</div>
                        <div class="kpi-value"><small>KSh</small> {{ $money($kpi['value']) }}</div>
                        <div class="kpi-foot">
                            <span>{{ $kpi['detail'] }}</span>
                            <b class="{{ $kpi['positive'] ? 'text-success' : '' }}">{{ $kpi['change'] }}</b>
                        </div>
                        <svg class="kpi-spark tone-{{ $kpi['tone'] }}" viewBox="0 0 100 50" preserveAspectRatio="none" aria-hidden="true">
                            <polyline points="{{ $points }}" />
                        </svg>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- ───────── Quick actions ───────── --}}
    <div class="quick-actions">
        <b>Quick actions</b>
        <a href="{{ route('accountant.payments.index') }}" class="btn btn-navy btn-sm"><i class="bi bi-credit-card-2-front"></i> Record Payment</a>
        <a href="{{ route('accountant.payments.verification') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-check-circle"></i> Verify Payment</a>
        <a href="{{ route('accountant.expenses.create') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-plus-circle"></i> Record Expense</a>
        <a href="{{ route('accountant.fees.statements') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-file-earmark"></i> Fee Statement</a>
        <a href="{{ route('accountant.reports.summary') }}" class="btn btn-outline-secondary btn-sm"><i class="bi bi-file-earmark-bar-graph"></i> Financial Report</a>
    </div>

    {{-- ───────── Charts ───────── --}}
    <div class="row g-3 mb-3">
        <div class="col-xl-7">
            <div class="card panel h-100">
                <div class="card-header">
                    <div>
                        <h3>Fee Collection Overview</h3>
                        <p>Monthly fee receipts · current vs previous academic year</p>
                    </div>
                    <select class="form-select form-select-sm w-auto" aria-label="Chart period">
                        <option>Monthly</option>
                        <option>Quarterly</option>
                    </select>
                </div>
                <div class="card-body">
                    <div class="chart-legend">
                        <span><i class="dot" style="background:#2855c2"></i>{{ $year }} Collection</span>
                        <span><i class="dot" style="background:#a8b7db"></i>{{ $year - 1 }} Collection</span>
                        <b>YTD KSh {{ number_format($collectionChart['ytd'] / 1000000, 2) }}M</b>
                    </div>
                    <div class="chart-box"><canvas id="collectionChart"></canvas></div>
                </div>
            </div>
        </div>

        <div class="col-xl-5">
            <div class="card panel h-100">
                <div class="card-header">
                    <div>
                        <h3>Income vs Expenditure</h3>
                        <p>Recognised income and incurred expenditure</p>
                    </div>
                    <button type="button" class="btn btn-icon" aria-label="More"><i class="bi bi-three-dots"></i></button>
                </div>
                <div class="card-body">
                    <div class="chart-legend">
                        <span><i class="dot" style="background:#2855c2"></i>Income</span>
                        <span><i class="dot" style="background:#f0a45e"></i>Expenditure</span>
                        <b class="surplus-pill">Surplus +KSh {{ number_format($incomeExpenseChart['surplus'] / 1000000, 1) }}M</b>
                    </div>
                    <div class="chart-box"><canvas id="incomeExpenseChart"></canvas></div>
                </div>
            </div>
        </div>
    </div>

    {{-- ───────── Payment methods + alerts ───────── --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-6">
            <div class="card panel h-100">
                <div class="card-header">
                    <div>
                        <h3>Collection by Payment Method</h3>
                        <p>KSh {{ $money($totalCollected) }} total collected</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="progress-stacked method-bar" role="img" aria-label="Collection by payment method">
                        @foreach ($paymentMethods as $m)
                            <div class="progress" style="width: {{ $m['percent'] }}%">
                                <div class="progress-bar" style="width:100%; background: {{ $m['colour'] }}"></div>
                            </div>
                        @endforeach
                    </div>
                    <ul class="method-list list-unstyled mb-0">
                        @foreach ($paymentMethods as $m)
                            <li>
                                <i class="dot" style="background: {{ $m['colour'] }}"></i>
                                <span>{{ $m['label'] }}</span>
                                <b><small class="currency">KSh</small> {{ $money($m['amount']) }}</b>
                                <em>{{ $m['percent'] }}%</em>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card panel h-100">
                <div class="card-header">
                    <div>
                        <h3>Financial Alerts</h3>
                        <p>Items that require your attention</p>
                    </div>
                    <a href="#" class="text-link">View all</a>
                </div>
                <div class="list-group list-group-flush alert-list">
                    @foreach ($alerts as $a)
                        <a href="{{ route($a['route']) }}" class="list-group-item list-group-item-action">
                            <span class="alert-icon tone-{{ $a['tone'] }}"><i class="bi {{ $a['icon'] }}"></i></span>
                            <span class="flex-grow-1">
                                <b class="d-block">{{ $a['title'] }}</b>
                                <small>{{ $a['text'] }}</small>
                            </span>
                            <i class="bi bi-chevron-right text-secondary"></i>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    {{-- ───────── Recent payments ───────── --}}
    <div class="card panel mb-3">
        <div class="card-header">
            <div>
                <h3>Recent Fee Payments</h3>
                <p>Latest payments received across all collection channels</p>
            </div>
            <a href="{{ route('accountant.payments.index') }}" class="text-link">
                View all payments <i class="bi bi-chevron-right"></i>
            </a>
        </div>

        <div class="table-toolbar">
            <div class="input-group input-group-sm table-search">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="search" id="paymentSearch" class="form-control" placeholder="Search receipt or student...">
            </div>
            <select id="paymentMethod" class="form-select form-select-sm w-auto" aria-label="Payment method">
                <option value="">All methods</option>
                <option>M-Pesa</option>
                <option>Bank Transfer</option>
                <option>Cash</option>
                <option>Cheque</option>
            </select>
            <select id="paymentStatus" class="form-select form-select-sm w-auto" aria-label="Status">
                <option value="">All statuses</option>
                <option>Verified</option>
                <option>Pending</option>
                <option>Rejected</option>
            </select>
            <button type="button" class="btn btn-outline-secondary btn-sm ms-auto ms-md-0"><i class="bi bi-funnel"></i> Filters</button>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0" id="paymentsTable">
                <thead>
                    <tr>
                        <th>Receipt Number</th>
                        <th>Student</th>
                        <th>Admission No.</th>
                        <th>Class / Grade</th>
                        <th>Payment Method</th>
                        <th>Amount</th>
                        <th>Payment Date</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($payments as $p)
                        <tr data-method="{{ $p['method'] }}" data-status="{{ $p['status'] }}"
                            data-search="{{ strtolower($p['receipt'] . ' ' . $p['student']) }}">
                            <td><a href="#" class="receipt-link">{{ $p['receipt'] }}</a></td>
                            <td>
                                <div class="student-cell">
                                    <span class="student-initials">{{ collect(explode(' ', $p['student']))->map(fn ($w) => mb_substr($w, 0, 1))->implode('') }}</span>
                                    <b>{{ $p['student'] }}</b>
                                </div>
                            </td>
                            <td>{{ $p['admission'] }}</td>
                            <td>{{ $p['class'] }}</td>
                            <td><span class="method-chip">{{ $p['method'] }}</span></td>
                            <td><b><small class="currency">KSh</small> {{ $money($p['amount']) }}</b></td>
                            <td>{{ $p['date']->format('d M Y') }}</td>
                            <td><span class="status-badge tone-{{ $statusTone($p['status']) }}"><i></i>{{ $p['status'] }}</span></td>
                            <td class="text-end">
                                <div class="dropdown">
                                    <button type="button" class="btn btn-icon" data-bs-toggle="dropdown" aria-label="Row actions"><i class="bi bi-three-dots"></i></button>
                                    <ul class="dropdown-menu dropdown-menu-end">
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-eye me-2"></i>View receipt</a></li>
                                        <li><a class="dropdown-item" href="#"><i class="bi bi-printer me-2"></i>Print</a></li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    <tr id="paymentsEmpty" class="d-none"><td colspan="9" class="text-center text-secondary py-4">No payments match your filters.</td></tr>
                </tbody>
            </table>
        </div>

        <div class="card-footer table-pagination">
            <span>Showing <b>1–{{ count($payments) }}</b> of <b>{{ $paymentsTotal }}</b> records</span>
            <nav aria-label="Payments pages">
                <ul class="pagination pagination-sm mb-0">
                    <li class="page-item disabled"><span class="page-link">‹</span></li>
                    <li class="page-item active"><span class="page-link">1</span></li>
                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                    <li class="page-item"><a class="page-link" href="#">›</a></li>
                </ul>
            </nav>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        (function () {
            const kfmt = (v) => v >= 1e6 ? (v / 1e6) + 'M' : v >= 1e3 ? (v / 1e3) + 'K' : v;
            const money = (v) => 'KSh ' + Number(v).toLocaleString('en-KE');
            const grid = '#edf0f4', tick = '#8b95a5';

            Chart.defaults.font.family = '"DM Sans", sans-serif';
            Chart.defaults.font.size = 11;
            Chart.defaults.color = tick;

            const collection = @json($collectionChart);
            const incomeExpense = @json($incomeExpenseChart);

            const scales = {
                x: { grid: { display: false }, border: { display: false } },
                y: { beginAtZero: true, grid: { color: grid }, border: { display: false },
                     ticks: { callback: kfmt, maxTicksLimit: 5 } },
            };
            const tooltip = { callbacks: { label: (c) => ' ' + c.dataset.label + ': ' + money(c.parsed.y) } };

            // Fee collection: current vs previous year (line + soft area)
            new Chart(document.getElementById('collectionChart'), {
                type: 'line',
                data: {
                    labels: collection.labels,
                    datasets: [
                        { label: '{{ $year }} Collection', data: collection.current, borderColor: '#2855c2',
                          borderWidth: 2.2, tension: .4, fill: true, pointRadius: 4, pointBackgroundColor: '#fff',
                          pointBorderColor: '#2855c2', pointBorderWidth: 2, spanGaps: false,
                          backgroundColor: (ctx) => {
                              const { chart } = ctx, a = chart.chartArea;
                              if (!a) return 'rgba(36,77,180,.1)';
                              const g = chart.ctx.createLinearGradient(0, a.top, 0, a.bottom);
                              g.addColorStop(0, 'rgba(36,77,180,.2)'); g.addColorStop(1, 'rgba(36,77,180,0)');
                              return g;
                          } },
                        { label: '{{ $year - 1 }} Collection', data: collection.previous, borderColor: '#a9b5d2',
                          borderWidth: 2.2, borderDash: [6, 5], tension: .4, pointRadius: 0 },
                    ],
                },
                options: { responsive: true, maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
                           plugins: { legend: { display: false }, tooltip }, scales },
            });

            // Income vs expenditure (grouped bars)
            new Chart(document.getElementById('incomeExpenseChart'), {
                type: 'bar',
                data: {
                    labels: incomeExpense.labels,
                    datasets: [
                        { label: 'Income', data: incomeExpense.income, backgroundColor: '#2855c2', borderRadius: 3, maxBarThickness: 14 },
                        { label: 'Expenditure', data: incomeExpense.expenditure, backgroundColor: '#f0a45e', borderRadius: 3, maxBarThickness: 14 },
                    ],
                },
                options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip }, scales },
            });

            // Recent payments: client-side search + filters
            const search = document.getElementById('paymentSearch');
            const method = document.getElementById('paymentMethod');
            const status = document.getElementById('paymentStatus');
            const rows = [...document.querySelectorAll('#paymentsTable tbody tr[data-search]')];
            const empty = document.getElementById('paymentsEmpty');

            function applyFilters() {
                const q = search.value.trim().toLowerCase();
                let visible = 0;
                rows.forEach((r) => {
                    const show = r.dataset.search.includes(q)
                        && (!method.value || r.dataset.method === method.value)
                        && (!status.value || r.dataset.status === status.value);
                    r.classList.toggle('d-none', !show);
                    if (show) visible++;
                });
                empty.classList.toggle('d-none', visible > 0);
            }
            [search, method, status].forEach((el) => el.addEventListener('input', applyFilters));
        })();
    </script>
@endpush
