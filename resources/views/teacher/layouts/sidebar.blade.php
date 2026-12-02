<aside class="td-sidebar" id="tdSidebar" aria-label="Main navigation">

    <div class="td-brand">
        <div class="td-brand-left">
            <div class="td-brand-logo">
                {{ strtoupper(substr(auth()->user()->school->name ?? 'SMS', 0, 3)) }}
            </div>

            <div>
                <p class="td-brand-name">
                    {{ auth()->user()->school->name ?? 'My School' }}
                </p>
                <p class="td-brand-sub">Teacher Portal</p>
            </div>
        </div>

        <button type="button" class="td-close" id="tdClose" aria-label="Close sidebar">
            <svg class="td-icon"><use href="#i-close"/></svg>
        </button>
    </div>

    <nav class="td-nav">

        <div class="td-nav-group">
            <a href="{{ route('teacher.dashboard') }}"
               class="td-nav-link {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-grid"/></svg>
                <span class="td-nav-label">Dashboard</span>
            </a>
        </div>

        <div class="td-nav-group">
            <p class="td-nav-heading">My Teaching</p>

            <a href="{{ route('teacher.subjects.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.subjects.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-book"/></svg>
                <span class="td-nav-label">My Subjects</span>
            </a>

            <a href="{{ route('teacher.classes.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.classes.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-school"/></svg>
                <span class="td-nav-label">My Classes</span>
            </a>

            <a href="{{ route('teacher.students.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.students.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-users"/></svg>
                <span class="td-nav-label">My Students</span>
            </a>
        </div>

        <div class="td-nav-group">
            <p class="td-nav-heading">Assessments</p>

            <a href="{{ route('teacher.enter-marks.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.enter-marks.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-edit"/></svg>
                <span class="td-nav-label">Enter Marks</span>
            </a>

            <a href="{{ route('teacher.my-assessments.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.my-assessments.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-clipboard"/></svg>
                <span class="td-nav-label">My Assessments</span>
            </a>

            <a href="{{ route('teacher.history.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.history.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-history"/></svg>
                <span class="td-nav-label">Assessment History</span>
            </a>
        </div>

        <div class="td-nav-group">
            <p class="td-nav-heading">Performance</p>

            <a href="{{ route('teacher.class-performance.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.class-performance.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-bar"/></svg>
                <span class="td-nav-label">Class Performance</span>
            </a>

            <a href="{{ route('teacher.student-performance.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.student-performance.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-trend"/></svg>
                <span class="td-nav-label">Student Performance</span>
            </a>

            <a href="{{ route('teacher.cbc-progress.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.cbc-progress.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-award"/></svg>
                <span class="td-nav-label">CBC Progress</span>
            </a>
        </div>

        <div class="td-nav-group">
            <a href="{{ route('teacher.timetable.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.timetable.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-cal"/></svg>
                <span class="td-nav-label">Timetable</span>
            </a>

            <a href="{{ route('teacher.attendance.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.attendance.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-check"/></svg>
                <span class="td-nav-label">Attendance</span>
            </a>

            <a href="{{ route('teacher.notifications.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.notifications.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-bell"/></svg>
                <span class="td-nav-label">Notifications</span>
            </a>

            <a href="{{ route('teacher.profile.index') }}"
               class="td-nav-link {{ request()->routeIs('teacher.profile.*') ? 'active' : '' }}">
                <svg class="td-icon"><use href="#i-user"/></svg>
                <span class="td-nav-label">My Profile</span>
            </a>
        </div>

    </nav>

    <div class="td-side-user">
        <div class="td-avatar">
            {{ strtoupper(substr(auth()->user()->name ?? 'T', 0, 1)) }}
        </div>

        <div style="min-width:0">
            <p class="td-side-user-name">{{ auth()->user()->name }}</p>
            <p class="td-side-user-role">Teacher</p>
        </div>
    </div>

</aside>