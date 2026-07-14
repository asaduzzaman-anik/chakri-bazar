document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('login-required-modal');

    if (!modal) {
        return;
    }

    const cancelBtn = document.getElementById('login-required-modal-cancel');
    const loginBtn = document.getElementById('login-required-modal-login');
    const backdrop = modal.querySelector('.app-modal-backdrop');
    const transitionDuration = 300;

    let isClosing = false;

    const openModal = () => {
        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                modal.classList.add('is-open');
            });
        });

        window.setTimeout(() => {
            loginBtn?.focus();
        }, transitionDuration);
    };

    const closeModal = () => {
        if (isClosing || modal.classList.contains('hidden')) {
            return;
        }

        isClosing = true;
        modal.classList.remove('is-open');

        window.setTimeout(() => {
            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
            isClosing = false;
        }, transitionDuration);
    };

    document.querySelectorAll('[data-login-required-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            openModal();
        });
    });

    cancelBtn?.addEventListener('click', closeModal);
    backdrop?.addEventListener('click', closeModal);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });
});
