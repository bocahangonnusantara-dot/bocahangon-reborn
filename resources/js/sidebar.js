
/* ========================================
   eNotarius - Sidebar JavaScript
======================================== */

document.addEventListener('DOMContentLoaded', function () {

    const toggleButton = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('appSidebar');

    if (!toggleButton || !sidebar) {
        return;
    }

    const mobileQuery = window.matchMedia('(max-width: 768px)');

    function updateSidebarState() {
        const isMobile = mobileQuery.matches;

        const isOpen = isMobile
            ? document.body.classList.contains('sidebar-open')
            : !document.body.classList.contains('sidebar-collapsed');

        toggleButton.setAttribute('aria-expanded', String(isOpen));
    }

    toggleButton.addEventListener('click', function () {

        if (mobileQuery.matches) {
            document.body.classList.toggle('sidebar-open');
        } else {
            document.body.classList.toggle('sidebar-collapsed');
        }

        updateSidebarState();
    });

    // Tutup sidebar pada layar kecil setelah menu dipilih.
    sidebar.querySelectorAll('.sidebar-menu-link').forEach(function (link) {

        link.addEventListener('click', function () {

            if (mobileQuery.matches) {
                document.body.classList.remove('sidebar-open');
                updateSidebarState();
            }

        });

    });

    // Tutup sidebar mobile jika layar berubah ke desktop.
    mobileQuery.addEventListener('change', function () {
        document.body.classList.remove('sidebar-open');
        document.body.classList.remove('sidebar-collapsed');
        updateSidebarState();
    });

    updateSidebarState();

});
