@php($user = auth()->user())
@php($name = $user->name ?? 'Nadia Kamau')
@php($initials = collect(explode(' ', $name))->map(fn ($p) => mb_substr($p, 0, 1))->take(2)->implode(''))

<nav class="app-header navbar navbar-expand bg-body">
    <div class="container-fluid">
        {{-- Left: sidebar toggle + search --}}
        <ul class="navbar-nav align-items-center">
            <li class="nav-item">
                <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle navigation">
                    <i class="bi bi-list fs-4"></i>
                </a>
            </li>
            <li class="nav-item d-none d-md-block ms-2">
                <form action="{{ route('reception.students.index') }}" method="GET" class="reception-search">
                    <div class="input-group">
                        <span class="input-group-text border-0 bg-transparent"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" class="form-control border-0 bg-transparent shadow-none"
                               placeholder="Search visitors, students, receipts..." value="{{ request('q') }}">
                    </div>
                </form>
            </li>
        </ul>

        {{-- Right: date, notifications, profile --}}
        <ul class="navbar-nav ms-auto align-items-center">
            <li class="nav-item d-none d-lg-flex align-items-center text-secondary small pe-3 me-2 border-end">
                <i class="bi bi-calendar3 me-2"></i>{{ now()->format('l, j F Y') }}
            </li>

            <li class="nav-item dropdown">
                <a class="nav-link position-relative" data-bs-toggle="dropdown" href="#" aria-label="Notifications">
                    <i class="bi bi-bell fs-5"></i>
                    <span class="position-absolute top-0 end-0 mt-2 me-1 p-1 bg-danger border border-light rounded-circle">
                        <span class="visually-hidden">New notifications</span>
                    </span>
                </a>
                <div class="dropdown-menu dropdown-menu-lg dropdown-menu-end shadow">
                    <span class="dropdown-header fw-bold">Notifications</span>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('reception.notifications') }}" class="dropdown-item">
                        <div class="fw-semibold small">3 overdue balances</div>
                        <div class="text-secondary small">Follow-up reminders are due today.</div>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('reception.notifications') }}" class="dropdown-item">
                        <div class="fw-semibold small">New admission submitted</div>
                        <div class="text-secondary small">Review Leila Hassan's documents.</div>
                    </a>
                    <div class="dropdown-divider"></div>
                    <a href="{{ route('reception.notifications') }}" class="dropdown-item dropdown-footer text-primary fw-semibold">View all notifications</a>
                </div>
            </li>

            <li class="nav-item dropdown ms-2">
                <a class="nav-link d-flex align-items-center gap-2" data-bs-toggle="dropdown" href="#">
                    <span class="avatar-initials">{{ $initials }}</span>
                    <span class="d-none d-md-block lh-1 text-start">
                        <span class="d-block fw-semibold small">{{ $name }}</span>
                        <span class="d-block text-secondary" style="font-size:.7rem">Receptionist</span>
                    </span>
                    <i class="bi bi-chevron-down small d-none d-md-inline"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow">
                    <li><a class="dropdown-item" href="{{ route('reception.profile') }}"><i class="bi bi-person me-2"></i>My Profile</a></li>
                    <li><a class="dropdown-item" href="{{ route('reception.password') }}"><i class="bi bi-lock me-2"></i>Change Password</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        {{-- Assumes the standard Laravel auth `logout` route (Breeze/Jetstream/UI) --}}
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="dropdown-item text-danger"><i class="bi bi-box-arrow-right me-2"></i>Logout</button>
                        </form>
                    </li>
                </ul>
            </li>
        </ul>
    </div>
</nav>
