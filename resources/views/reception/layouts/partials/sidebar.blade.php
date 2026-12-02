
@php
    // Reception sidebar navigation
    $nav = [
        'MAIN' => [
            ['Dashboard', 'dashboard', 'bi-grid', 'dashboard'],
        ],

        'STUDENT ADMISSIONS' => [
            ['Admit New Student', 'students.create', 'bi-person-plus', 'students.create'],
            ['All Students', 'students.index', 'bi-people', 'students.index'],
            ['Recently Admitted', 'students.recent', 'bi-clock', 'students.recent'],
            ['Admission Records', 'students.admissions.records', 'bi-journal-text', 'students.admissions.*'],
        ],

        'FEE PAYMENTS' => [
            ['Record Fee Payment', 'fees.create', 'bi-wallet2', 'fees.create'],
            ['Payment History', 'fees.history', 'bi-clock-history', 'fees.history'],
            ['Student Fee Balances', 'fees.balances', 'bi-scales', 'fees.balances'],
            ['Outstanding Balances', 'fees.outstanding', 'bi-exclamation-circle', 'fees.outstanding'],
            ['Fee Statements', 'fees.statements', 'bi-file-earmark-text', 'fees.statements'],
            ['Payment Receipts', 'fees.receipts', 'bi-receipt', 'fees.receipts'],
        ],

        'REPORTS' => [
            ['Admission Reports', 'reports.admissions', 'bi-bar-chart-line', 'reports.admissions'],
            ['Fee Collection Reports', 'reports.fees', 'bi-bar-chart-line', 'reports.fees'],
            ['Daily Payment Reports', 'reports.daily', 'bi-bar-chart-line', 'reports.daily'],
            ['Student Reports', 'reports.students', 'bi-bar-chart-line', 'reports.students'],
            ['Class Enrolment Reports', 'reports.enrolment', 'bi-bar-chart-line', 'reports.enrolment'],
        ],

        'STUDENT SERVICES' => [
            ['Student Directory', 'directory', 'bi-journal-bookmark', 'directory'],
            ['Parent/Guardian Information', 'guardians', 'bi-people', 'guardians'],
            ['Update Student Details', 'students.update', 'bi-pencil-square', 'students.update'],
            ['Student Documents', 'documents', 'bi-folder2', 'documents'],
        ],

        'COMMUNICATION' => [
            ['Notifications', 'notifications', 'bi-bell', 'notifications'],
            ['Announcements', 'announcements', 'bi-megaphone', 'announcements'],
        ],

        'ACCOUNT' => [
            ['My Profile', 'profile', 'bi-person', 'profile'],
            ['Change Password', 'password', 'bi-lock', 'password'],
        ],
    ];

    $name = auth()->user()->name ?? 'Receptionist';

    $initials = collect(explode(' ', $name))
        ->filter()
        ->map(fn ($p) => mb_substr($p, 0, 1))
        ->take(2)
        ->implode('');
@endphp

<aside class="app-sidebar reception-sidebar shadow" data-bs-theme="dark">

    {{-- SIDEBAR BRAND --}}
    <div class="sidebar-brand">
        <a href="{{ route('reception.dashboard') }}" class="brand-link">
            <span class="brand-mark">
                <i class="bi bi-mortarboard-fill"></i>
            </span>

            <span class="brand-text">
                <strong>Greenfield</strong>
                <small>ACADEMY</small>
            </span>
        </a>
    </div>

    {{-- SIDEBAR NAVIGATION --}}
    <div class="sidebar-wrapper">
        <nav class="mt-2">
            <ul class="nav sidebar-menu flex-column" role="menu">

                @foreach ($nav as $section => $items)

                    <li class="nav-header">
                        {{ $section }}
                    </li>

                    @foreach ($items as [$label, $route, $icon, $pattern])

                        <li class="nav-item">
                            <a href="{{ route('reception.' . $route) }}"
                               class="nav-link {{ request()->routeIs('reception.' . $pattern) ? 'active' : '' }}">

                                <i class="nav-icon bi {{ $icon }}"></i>

                                <p>{{ $label }}</p>

                            </a>
                        </li>

                    @endforeach

                @endforeach

            </ul>
        </nav>
    </div>

    {{-- LOGGED-IN RECEPTIONIST --}}
    <div class="sidebar-user">

        <span class="avatar-initials">
            {{ $initials }}
        </span>

        <div class="lh-sm">
            <strong class="d-block small">
                {{ $name }}
            </strong>

            <span class="text-secondary" style="font-size:.7rem">
                Receptionist
            </span>
        </div>

    </div>

</aside>
