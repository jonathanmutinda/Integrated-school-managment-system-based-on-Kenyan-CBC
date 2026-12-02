<header class="td-topbar">

    <div class="td-topbar-left">
        <button type="button" class="td-icon-btn" id="tdToggle"
                aria-label="Toggle sidebar">
            <svg class="td-icon td-icon-20"><use href="#i-menu"/></svg>
        </button>

        <span class="td-divider"></span>

        <h1 class="td-page-title">
            @yield('page-title', 'Teacher Dashboard')
        </h1>
    </div>

    <div class="td-topbar-right">
        <a href="{{ route('teacher.notifications.index') }}"
           class="td-icon-btn" aria-label="Notifications">
            <svg class="td-icon td-icon-20"><use href="#i-bell"/></svg>
        </a>

        <div class="td-user-btn">
            <span class="td-avatar td-avatar-sm">
                {{ strtoupper(substr(auth()->user()->name ?? 'T', 0, 1)) }}
            </span>

            <span class="td-user-name">{{ auth()->user()->name }}</span>

            <svg class="td-icon td-icon-14 td-user-chev">
                <use href="#i-chev-down"/>
            </svg>
        </div>
    </div>

</header>