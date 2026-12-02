
document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.getElementById('tdSidebar');
    const overlay = document.getElementById('tdOverlay');
    const toggle = document.getElementById('tdToggle');
    const close = document.getElementById('tdClose');

    if (!sidebar || !overlay) return;

    const setSidebar = (open) => {
        sidebar.classList.toggle('is-open', open);
        overlay.classList.toggle('is-open', open);
    };

    toggle?.addEventListener('click', () => {
        setSidebar(!sidebar.classList.contains('is-open'));
    });

    close?.addEventListener('click', () => setSidebar(false));
    overlay.addEventListener('click', () => setSidebar(false));

    document.querySelectorAll('.td-nav-link').forEach(link => {
        link.addEventListener('click', () => setSidebar(false));
    });
});
