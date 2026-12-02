@extends('reception.layouts.app')

@section('title', 'Reception Dashboard')

@section('content')

    {{-- Page header --}}
    <div class="page-header d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">
        <div>
            <span class="eyebrow">RECEPTION OVERVIEW</span>
            <h1>Reception Dashboard</h1>
            <p class="text-secondary small mb-0">Manage student admissions, fee payments, receipts and school records.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('reception.visitors.index') }}" class="btn btn-outline-secondary bg-body">Visitor log</a>
            <a href="{{ route('reception.visitors.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg me-1"></i>New visitor</a>
        </div>
    </div>

    {{-- Welcome banner --}}
    <div class="welcome-banner mb-4">
        <div class="position-relative">
            <span class="banner-eyebrow">WELCOME BACK, {{ strtoupper($firstName) }}</span>
            <h2>{{ $greeting }}, {{ $firstName }}.</h2>
            <p class="mb-0">Here’s what’s happening at reception today. You have <strong>{{ $pendingTasks }} pending tasks</strong> to review.</p>
        </div>
        <div class="welcome-date position-relative d-none d-sm-block">
            <span>{{ strtoupper($today->format('D')) }}</span>
            <strong>{{ $today->format('d') }}</strong>
            <small>{{ strtoupper($today->format('M Y')) }}</small>
        </div>
    </div>

    {{-- Stat cards --}}
    <div class="row g-3 mb-3">
        @foreach ($stats as $s)
            <div class="col-12 col-sm-6 col-xl-3">
                <div class="card reception-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <span class="icon-tile tone-{{ $s['tone'] }}"><i class="bi {{ $s['icon'] }}"></i></span>
                            <span class="text-secondary opacity-50">&bull;&bull;&bull;</span>
                        </div>
                        <div class="text-secondary small mb-1">{{ $s['label'] }}</div>
                        <div class="stat-value mb-2">{{ $s['value'] }}</div>
                        <div class="small {{ ['up' => 'text-success', 'warning' => 'text-warning-emphasis', 'neutral' => 'text-secondary'][$s['trend']] }}">
                            @if ($s['trend'] === 'up')<i class="bi bi-arrow-up-right"></i>@endif
                            {{ $s['note'] }}
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Activity + quick actions --}}
    <div class="row g-3 mb-3">
        <div class="col-lg-7 col-xl-8">
            <div class="card reception-card h-100">
                <div class="card-header panel-title">
                    <div>
                        <h2>Recent activity</h2>
                        <p>Latest front-office actions</p>
                    </div>
                    <a href="{{ route('reception.notifications') }}" class="text-link">View all <i class="bi bi-arrow-right"></i></a>
                </div>
                <ul class="list-group list-group-flush px-2">
                    @foreach ($activities as $a)
                        <li class="list-group-item d-flex align-items-center gap-3 py-3 border-light-subtle">
                            <span class="icon-tile icon-tile-sm tone-{{ $a['tone'] }}"><i class="bi {{ $a['icon'] }}"></i></span>
                            <div class="flex-grow-1">
                                <div class="fw-semibold small">{{ $a['title'] }}</div>
                                <div class="text-secondary" style="font-size:.75rem">{{ $a['detail'] }}</div>
                            </div>
                            <time class="text-secondary text-nowrap align-self-start" style="font-size:.72rem">{{ $a['time'] }}</time>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="col-lg-5 col-xl-4">
            <div class="card reception-card h-100">
                <div class="card-header panel-title">
                    <div>
                        <h2>Quick actions</h2>
                        <p>Common reception tasks</p>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row g-2">
                        @foreach ([
                            ['New visitor',    'bi-person-plus', 'primary', 'reception.visitors.create'],
                            ['Visitor log',    'bi-people',      'success', 'reception.visitors.index'],
                            ['Admit student',  'bi-person-plus', 'purple',  'reception.students.create'],
                            ['Record payment', 'bi-wallet2',     'warning', 'reception.fees.create'],
                        ] as [$label, $icon, $tone, $route])
                            <div class="col-6">
                                <a href="{{ route($route) }}" class="quick-action">
                                    <span class="icon-tile icon-tile-sm tone-{{ $tone }}"><i class="bi {{ $icon }}"></i></span>
                                    <b>{{ $label }}</b>
                                    <i class="bi bi-chevron-right qa-chevron"></i>
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Today's payments --}}
    <div class="card reception-card mb-4 overflow-hidden">
        <div class="card-header panel-title">
            <div>
                <h2>Today’s payments</h2>
                <p>Payments received on {{ $today->format('j F Y') }}</p>
            </div>
            <a href="{{ route('reception.fees.history') }}" class="text-link">View history <i class="bi bi-arrow-right"></i></a>
        </div>
        @include('reception.partials.payments-table', ['payments' => $payments])
    </div>

@endsection
