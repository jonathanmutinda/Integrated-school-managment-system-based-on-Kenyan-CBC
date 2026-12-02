/*
 |--------------------------------------------------------------------------
 | Admin dashboard behaviour (replaces the React state from Figma Make)
 |--------------------------------------------------------------------------
 | Plain JavaScript, no dependencies. It deliberately does not import
 | Bootstrap, so it cannot register Bootstrap's handlers a second time when
 | resources/js/adminlte.js already loads them.
 |
 |  1. Mobile sidebar drawer      [data-sidebar-open] / [data-sidebar-close]
 |  2. Sidebar submenu accordion  [data-nav-toggle]
 |  3. Notification / profile popovers  [data-popover-toggle]
 |  4. Search shortcut (Ctrl/Cmd + K)
 |  5. Teacher table filters      [data-teacher-filters]
 */
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('admin-sidebar');
    const overlay = document.getElementById('admin-sidebar-overlay');

    /* 1. Mobile sidebar drawer ---------------------------------------- */
    const setDrawer = (open) => {
        if (!sidebar) return;
        sidebar.classList.toggle('open', open);
        if (overlay) overlay.hidden = !open;
        document.querySelectorAll('[data-sidebar-open]').forEach((b) => b.setAttribute('aria-expanded', String(open)));
    };

    document.querySelectorAll('[data-sidebar-open]').forEach((b) => b.addEventListener('click', () => setDrawer(true)));
    document.querySelectorAll('[data-sidebar-close]').forEach((b) => b.addEventListener('click', () => setDrawer(false)));
    if (overlay) overlay.addEventListener('click', () => setDrawer(false));
    window.matchMedia('(min-width: 901px)').addEventListener('change', (e) => { if (e.matches) setDrawer(false); });

    /* 2. Sidebar accordion (one group open at a time) ------------------ */
    const toggles = [...document.querySelectorAll('[data-nav-toggle]')];
    toggles.forEach((btn) => {
        btn.addEventListener('click', () => {
            const panel = document.getElementById(btn.dataset.navToggle);
            if (!panel) return;
            const willOpen = panel.hidden;
            toggles.forEach((other) => {
                const p = document.getElementById(other.dataset.navToggle);
                if (p) p.hidden = true;
                other.setAttribute('aria-expanded', 'false');
            });
            panel.hidden = !willOpen;
            btn.setAttribute('aria-expanded', String(willOpen));
        });
    });

    /* 3. Popovers (notifications, profile) ----------------------------- */
    const popoverToggles = [...document.querySelectorAll('[data-popover-toggle]')];
    const closePopovers = (except = null) => {
        popoverToggles.forEach((btn) => {
            const panel = document.getElementById(btn.dataset.popoverToggle);
            if (!panel || panel === except) return;
            panel.hidden = true;
            btn.setAttribute('aria-expanded', 'false');
        });
    };

    popoverToggles.forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.stopPropagation();
            const panel = document.getElementById(btn.dataset.popoverToggle);
            if (!panel) return;
            const willOpen = panel.hidden;
            closePopovers(panel);
            panel.hidden = !willOpen;
            btn.setAttribute('aria-expanded', String(willOpen));
        });
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('.popover-wrap')) closePopovers();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            closePopovers();
            setDrawer(false);
        }

        /* 4. Search shortcut ------------------------------------------- */
        if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
            const search = document.querySelector('.global-search input');
            if (search) {
                event.preventDefault();
                search.focus();
            }
        }
    });

    /* Search form with no target route yet: do nothing instead of navigating to "#". */
    document.querySelectorAll('form.global-search[data-disabled="true"]').forEach((form) => {
        form.addEventListener('submit', (event) => event.preventDefault());
    });

    /* 5. Teacher table filters (client side) --------------------------- */
    document.querySelectorAll('[data-teacher-filters]').forEach((wrap) => {
        const table = document.querySelector(wrap.dataset.teacherFilters);
        if (!table) return;
        const selects = [...wrap.querySelectorAll('select[data-filter]')];

        const apply = () => {
            const active = selects.map((s) => [s.dataset.filter, s.value]).filter(([, v]) => v !== '');
            table.querySelectorAll('tbody tr[data-row]').forEach((row) => {
                const visible = active.every(([key, value]) => {
                    const cell = (row.dataset[key] || '').split('|');
                    return cell.includes(value);
                });
                row.hidden = !visible;
            });
        };

        selects.forEach((s) => s.addEventListener('change', apply));
    });
});
