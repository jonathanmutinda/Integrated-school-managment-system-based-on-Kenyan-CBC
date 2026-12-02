@use('App\Support\AdminUi')

@php
    $user          = auth()->user();
    $notifications = AdminUi::notifications();
    $messageCount  = AdminUi::messageCount();
    $searchAction  = AdminUi::url('admin.students.index');
@endphp

<header class="topbar">
    <button type="button" class="menu-button" data-sidebar-open aria-label="Open menu" aria-controls="admin-sidebar" aria-expanded="false">
        <x-icon name="menu" />
    </button>

    <div class="topbar-school">
        <span>{{ AdminUi::schoolName() }}</span>
        @if (AdminUi::schoolIsActive())
            <x-status-badge tone="green">School active</x-status-badge>
        @endif
    </div>

    <form class="global-search" role="search" method="GET" action="{{ $searchAction }}" @if ($searchAction === '#') data-disabled="true" @endif>
        <x-icon name="search" :size="18" />
        <input type="search" name="search" placeholder="Search student name or admission number..." aria-label="Search students" autocomplete="off">
        <kbd>⌘ K</kbd>
    </form>

    <div class="topbar-actions">
        <button type="button" class="icon-button hide-mobile" aria-label="Help"><x-icon name="help" :size="19" /></button>

        <a class="icon-button hide-mobile" href="{{ AdminUi::url('admin.messages.index') }}" aria-label="Messages">
            <x-icon name="message" :size="19" />
            @if ($messageCount > 0)
                <span class="counter">{{ $messageCount }}</span>
            @endif
        </a>

        <div class="popover-wrap">
            <button type="button" class="icon-button" aria-label="Notifications" aria-haspopup="true" aria-expanded="false" aria-controls="popover-notifications" data-popover-toggle="popover-notifications">
                <x-icon name="bell" :size="19" />
                @if ($notifications['count'] > 0)
                    <span class="status-dot"></span>
                @endif
            </button>

            @include('layouts.partials.notifications', ['notifications' => $notifications])
        </div>

        <div class="divider"></div>

        <div class="popover-wrap">
            <button type="button" class="profile-button" aria-haspopup="true" aria-expanded="false" aria-controls="popover-profile" data-popover-toggle="popover-profile">
                <div class="avatar">{{ AdminUi::initials($user->name) }}</div>
                <div><strong>{{ $user->name }}</strong><span>School Administrator</span></div>
                <x-icon name="chevron" :size="14" />
            </button>

            <div class="ed-popover profile-menu" id="popover-profile" role="menu" hidden>
                <a class="menu-link" role="menuitem" href="{{ AdminUi::url('profile.edit') }}">My profile</a>
                <a class="menu-link" role="menuitem" href="{{ AdminUi::url('profile.edit') }}">Account settings</a>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="menu-link" role="menuitem">Sign out</button>
                </form>
            </div>
        </div>
    </div>
</header>
