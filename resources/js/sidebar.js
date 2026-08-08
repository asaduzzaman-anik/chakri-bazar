document.addEventListener('DOMContentLoaded', () => {
    const sidebar = document.querySelector('[data-sidebar]');
    const backdrop = document.querySelector('[data-sidebar-backdrop]');
    const toggles = document.querySelectorAll('[data-sidebar-toggle]');

    if (!sidebar || !backdrop || toggles.length === 0) {
        return;
    }

    const open = () => {
        sidebar.classList.add('is-open');
        backdrop.classList.add('is-open');
        document.body.classList.add('overflow-hidden');

        toggles.forEach((toggle) => {
            toggle.setAttribute('aria-expanded', 'true');
            toggle.setAttribute('aria-label', 'Close menu');
        });
    };

    const close = () => {
        sidebar.classList.remove('is-open');
        backdrop.classList.remove('is-open');
        document.body.classList.remove('overflow-hidden');

        toggles.forEach((toggle) => {
            toggle.setAttribute('aria-expanded', 'false');
            toggle.setAttribute('aria-label', 'Open menu');
        });
    };

    const toggle = () => {
        if (sidebar.classList.contains('is-open')) {
            close();
        } else {
            open();
        }
    };

    toggles.forEach((button) => {
        button.addEventListener('click', toggle);
    });

    backdrop.addEventListener('click', close);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            close();
        }
    });

    window.addEventListener('resize', () => {
        if (window.matchMedia('(min-width: 1024px)').matches) {
            close();
        }
    });
});
