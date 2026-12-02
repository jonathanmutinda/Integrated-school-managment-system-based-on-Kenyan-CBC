{{-- Top bar: sidebar toggle, breadcrumb, global search, year, notifications, profile --}}
<nav class="app-header navbar navbar-expand">
    <div class="container-fluid">

        <ul class="navbar-nav align-items-center">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
                    <i class="bi bi-list fs-4"></i>
                </a>
            </li>
            <li class="nav-item d-none d-xl-block">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb topbar-breadcrumb mb-0">
                        <li class="breadcrumb-item">Finance</li>
                        <li class="breadcrumb-item active">@yield('breadcrumb', 'Dashboard')</li>
                    </ol>
                </nav>
            </li>
        </ul>

        <ul class="navbar-nav ms-auto align-items-center gap-2">

            {{-- Global search --}}
            <li class="nav-item d-none d-md-block">
                <form class="topbar-search input-group" action="#" method="GET" role="search">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="search" name="q" class="form-control" placeholder="Search students, receipts, accounts...">
                    <span class="input-group-text"><kbd>Ctrl K</kbd></span>
                </form>
            </li>

            {{-- Academic year --}}
            <li class="nav-item d-none d-lg-block">
                <form method="GET" action="{{ url()->current() }}">
                    <select name="year" class="form-select form-select-sm topbar-select" onchange="this.form.submit()">
                        @foreach (($years ?? [2025, 2024]) as $y)
                            <option value="{{ $y }}" @selected(($year ?? 2025) == $y)>{{ $y }} Academic Year</option>
                        @endforeach
                    </select>
                </form>
            </li>

            {{-- Notifications --}}
            <li class="nav-item dropdown">
                <a class="nav-link icon-btn" data-bs-toggle="dropdown" href="#" role="button" aria-label="Notifications">
                    <i class="bi bi-bell"></i>
                    <span class="icon-btn-dot"></span>
                </a>
                <div class="dropdown-menu dropdown-menu-end notification-menu p-3">
                    <strong class="d-block mb-2">Notifications</strong>
                    <p class="notification-item mb-0">{{ $navBadges['payment_verification'] ?? 0 }} payments require verification.</p>
                    <p class="notification-item mb-2">Bank reconciliation has a KSh 12,400 difference.</p>
                    <a href="#" class="small fw-semibold">Mark all as read</a>
                </div>
            </li>

            {{-- Profile --}}
            <li class="nav-item dropdown">
                <a class="nav-link profile-btn d-flex align-items-center gap-2" data-bs-toggle="dropdown" href="#" role="button">
                    <span class="avatar-circle">{{ $accountantUser['initials'] ?? 'SA' }}</span>
                    <span class="d-none d-lg-block lh-sm text-start">
                        <b class="d-block">{{ $accountantUser['name'] ?? 'School Accountant' }}</b>
                        <small class="text-secondary">{{ $accountantUser['role'] ?? 'School Accountant' }}</small>
                    </span>
                    <i class="bi bi-chevron-down small d-none d-lg-block text-secondary"></i>
                </a>
                <div class="dropdown-menu dropdown-menu-end profile-menu">
                    <a class="dropdown-item" href="{{ route('accountant.profile') }}"><i class="bi bi-person me-2"></i>My Profile</a>
                    <a class="dropdown-item" href="{{ route('accountant.settings') }}"><i class="bi bi-gear me-2"></i>Settings</a>
                    <div class="dropdown-divider"></div>
                    <form method="POST" action="{{ route('accountant.logout') }}">
                        @csrf
                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Sign out</button>
                    </form>
                </div>
            </li>
        </ul>
    </div>
</nav>
