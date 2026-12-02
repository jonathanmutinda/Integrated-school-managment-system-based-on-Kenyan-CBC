
@use('App\Support\AdminUi')

@php
    $user = auth()->user();

    // Support both "Teacher" and "Teachers" role values.
    $role = strtolower((string) ($user->role ?? ''));

    $isTeacher = in_array($role, ['teacher', 'teachers'], true);
$isLibrarian = in_array($role, ['librarian', 'librarians'], true);

if ($isLibrarian) {
    $groups = config('librarian_navigation.groups', []);
} elseif ($isTeacher) {
    $groups = config('teacher_navigation.groups', []);
} else {
    $groups = config('admin_navigation.groups', []);
}
// Allow Admin and Reception users to access shared fee pages.
$isAdminOrReception = in_array($role, [
    'admin',
    'reception',
    'receptionist',
    'customer_care',
    'customer-care',
], true);

if ($isAdminOrReception) {
    $groups[] = [
        'label' => 'Fee Management',
        'icon' => 'wallet',
        'active' => [
            'accountant.fees.balances',
            'accountant.fees.outstanding',
            'accountant.fees.statements',
            'accountant.fees.statements.*',
        ],
        'items' => [
            [
                'label' => 'Fee Balance',
                'route' => 'accountant.fees.balances',
            ],
            [
                'label' => 'Outstanding Fees',
                'route' => 'accountant.fees.outstanding',
            ],
            [
                'label' => 'Student Fee Statements',
                'route' => 'accountant.fees.statements',
            ],
        ],
    ];
}
    $schoolName = AdminUi::schoolName();
    $brand = config('admin_dashboard.brand');

    // Check whether a navigation group is currently active.
    $isCurrent = function (array $group): bool {
        if (!empty($group['active']) && request()->routeIs(...(array) $group['active'])) {
    return true;
}
        foreach ($group['items'] ?? [] as $item) {
            if (
                AdminUi::exists($item['route'] ?? null) &&
                request()->routeIs($item['route'])
            ) {
                return true;
            }
        }

        return false;
    };

    $anyCurrent = collect($groups)->contains(fn ($group) => $isCurrent($group));
@endphp

<button
    type="button"
    class="drawer-overlay"
    id="admin-sidebar-overlay"
    data-sidebar-close
    aria-label="Close navigation"
    hidden>
</button>

<aside class="ed-sidebar" id="admin-sidebar" aria-label="Main navigation">

    <div class="brand">
        <div class="brand-mark">
            <x-icon name="school" :size="24" />
        </div>

        <div>
            <strong>
                {{ $brand['name'] }}<span>{{ $brand['accent'] }}</span>
            </strong>
            <small>{{ $brand['tagline'] }}</small>
        </div>

        <button type="button" class="mobile-close" data-sidebar-close aria-label="Close menu">
            <x-icon name="close" />
        </button>
    </div>

   
    <nav class="navigation">

        <span class="nav-heading">MAIN MENU</span>

        @foreach ($groups as $index => $group)

            @php
                $current = $isCurrent($group);
                $items = $group['items'] ?? null;
                $panelId = 'submenu-'.$index;

                $open = $items && (
                    $current ||
                    (!$anyCurrent && !empty($group['default_open']))
                );
            @endphp

            <div>
                @if (!$items)

                    <a
                        class="nav-btn {{ $current ? 'active' : '' }}"
                        href="{{ AdminUi::url($group['route'] ?? null) }}"
                        @if ($current) aria-current="page" @endif>

                        <x-icon :name="$group['icon']" :size="19" />
                        <span>{{ $group['label'] }}</span>
                    </a>

                @else

                    <button
                        type="button"
                        class="nav-btn {{ $current ? 'active' : '' }}"
                        data-nav-toggle="{{ $panelId }}"
                        aria-expanded="{{ $open ? 'true' : 'false' }}"
                        aria-controls="{{ $panelId }}">

                        <x-icon :name="$group['icon']" :size="19" />
                        <span>{{ $group['label'] }}</span>
                        <x-icon name="chevron" :size="14" />
                    </button>

                    <div
                        class="submenu"
                        id="{{ $panelId }}"
                        @unless ($open) hidden @endunless>

                        @foreach ($items as $item)

                            @if (AdminUi::exists($item['route'] ?? null))

                                <a
                                    class="submenu-link {{ request()->routeIs($item['route']) ? 'active' : '' }}"
                                    href="{{ route($item['route']) }}">

                                    {{ $item['label'] }}
                                </a>

                            @else

                                <span
                                    class="submenu-link is-disabled"
                                    title="Not available yet">

                                    {{ $item['label'] }}
                                </span>

                            @endif

                        @endforeach
                    </div>

                @endif
            </div>

        @endforeach

    </nav>

    <div class="sidebar-footer">

        <a class="footer-link" href="{{ AdminUi::url('profile.edit') }}">
            <x-icon name="users" :size="18" />
            My Profile
        </a>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="footer-link">
                <x-icon name="logout" :size="18" />
                Logout
            </button>
        </form>

    </div>

</aside>
