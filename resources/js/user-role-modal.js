document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('user-role-modal');

    if (!modal) {
        return;
    }

    const form = document.getElementById('user-role-form');
    const nameEl = document.getElementById('user-role-modal-name');
    const roleSelect = document.getElementById('user-role-select');
    const backdrop = modal.querySelector('.app-modal-backdrop');
    const cancelButtons = modal.querySelectorAll('.user-role-modal-cancel');
    const transitionDuration = 300;

    let isClosing = false;

    const populateForm = ({ updateUrl, userName, userRole }) => {
        if (!form) {
            return;
        }

        form.action = updateUrl;
        nameEl.textContent = userName;
        roleSelect.value = userRole;
    };

    const openModal = (trigger) => {
        if (trigger?.dataset) {
            populateForm({
                updateUrl: trigger.dataset.updateUrl,
                userName: trigger.dataset.userName,
                userRole: trigger.dataset.userRole,
            });
        }

        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                modal.classList.add('is-open');
            });
        });

        window.setTimeout(() => {
            const focusTarget =
                document.getElementById('user-role-select-trigger') ?? roleSelect;
            focusTarget?.focus();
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

    cancelButtons.forEach((button) => {
        button.addEventListener('click', closeModal);
    });

    backdrop?.addEventListener('click', closeModal);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

    document.querySelectorAll('[data-user-role-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            openModal(trigger);
        });
    });
});
