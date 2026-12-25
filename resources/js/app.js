import 'flowbite';

document.addEventListener('DOMContentLoaded', () => {
    const themeToggleBtn = document.getElementById('theme-toggle');
    const themeDarkIcon = document.getElementById('theme-toggle-dark-icon');
    const themeLightIcon = document.getElementById('theme-toggle-light-icon');

    const syncThemeIcons = () => {
        if (!themeDarkIcon || !themeLightIcon) return;
        const isDark = document.documentElement.classList.contains('dark');
        themeLightIcon.classList.toggle('hidden', !isDark);
        themeDarkIcon.classList.toggle('hidden', isDark);
    };

    syncThemeIcons();

    if (themeToggleBtn) {
        themeToggleBtn.addEventListener('click', () => {
            const isDark = document.documentElement.classList.toggle('dark');
            localStorage.setItem('stockify-theme', isDark ? 'dark' : 'light');
            syncThemeIcons();
        });
    }

    const sidebarToggle = document.getElementById('sidebar-collapse-toggle');
    if (sidebarToggle) {
        const syncSidebarAria = () => {
            const isCollapsed = document.documentElement.classList.contains('sidebar-collapsed');
            sidebarToggle.setAttribute('aria-expanded', isCollapsed ? 'false' : 'true');
        };
        syncSidebarAria();

        sidebarToggle.addEventListener('click', () => {
            const collapsed = document.documentElement.classList.toggle('sidebar-collapsed');
            localStorage.setItem('stockify-sidebar-collapsed', collapsed ? '1' : '0');
            syncSidebarAria();
        });
    }

    // Skeleton Page Loader for smooth navigation & filter feedback
    const showSkeleton = () => {
        document.documentElement.classList.add('is-skeleton-loading');
    };

    const hideSkeleton = () => {
        document.documentElement.classList.remove('is-skeleton-loading');
    };

    window.addEventListener('pageshow', hideSkeleton);

    document.addEventListener('click', (e) => {
        const link = e.target.closest('a[href]');
        if (!link) return;
        if (
            e.metaKey ||
            e.ctrlKey ||
            e.shiftKey ||
            e.altKey ||
            link.target === '_blank' ||
            link.hasAttribute('download')
        ) {
            return;
        }
        const href = link.getAttribute('href');
        if (!href || href.startsWith('#') || href.startsWith('javascript:')) return;
        if (link.origin === window.location.origin) {
            showSkeleton();
        }
    });

    document.addEventListener('submit', (e) => {
        const form = e.target;
        if (form && form.method && form.method.toLowerCase() === 'get') {
            showSkeleton();
        }
    });

    // Quick Command Palette (Ctrl+K / Cmd+K)
    const cmdModal = document.getElementById('stockify-command-modal');
    const cmdInput = document.getElementById('stockify-command-input');
    const cmdItems = Array.from(document.querySelectorAll('.stockify-cmd-item'));
    const cmdTriggers = document.querySelectorAll('[data-open-command-palette]');
    const cmdCloseBtns = document.querySelectorAll('[data-close-command-palette]');

    const openCmd = () => {
        if (!cmdModal) return;
        cmdModal.classList.remove('hidden');
        cmdModal.classList.add('flex');
        if (cmdInput) {
            cmdInput.value = '';
            cmdItems.forEach((item) => item.classList.remove('hidden'));
            setTimeout(() => cmdInput.focus(), 20);
        }
    };

    const closeCmd = () => {
        if (!cmdModal) return;
        cmdModal.classList.add('hidden');
        cmdModal.classList.remove('flex');
    };

    cmdTriggers.forEach((btn) => btn.addEventListener('click', openCmd));
    cmdCloseBtns.forEach((btn) => btn.addEventListener('click', closeCmd));

    if (cmdModal) {
        cmdModal.addEventListener('click', (e) => {
            if (e.target === cmdModal) closeCmd();
        });
    }

    if (cmdInput) {
        cmdInput.addEventListener('input', () => {
            const q = cmdInput.value.trim().toLowerCase();
            cmdItems.forEach((item) => {
                const text = (item.dataset.cmdSearch || item.textContent || '').toLowerCase();
                item.classList.toggle('hidden', q !== '' && !text.includes(q));
            });
        });
    }

    document.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            if (cmdModal && cmdModal.classList.contains('hidden')) {
                openCmd();
            } else {
                closeCmd();
            }
        } else if (e.key === 'Escape' && cmdModal && !cmdModal.classList.contains('hidden')) {
            closeCmd();
        }
    });

    const previewSkeletonBtn = document.getElementById('preview-skeleton-btn');
    if (previewSkeletonBtn) {
        previewSkeletonBtn.addEventListener('click', () => {
            closeCmd();
            showSkeleton();
            setTimeout(hideSkeleton, 900);
        });
    }
});
