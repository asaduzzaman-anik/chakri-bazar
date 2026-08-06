document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('delete-modal');

    if (!modal) {
        return;
    }

    const titleEl = document.getElementById('delete-modal-title');
    const messageEl = document.getElementById('delete-modal-message');
    const cancelBtn = document.getElementById('delete-modal-cancel');
    const confirmBtn = document.getElementById('delete-modal-confirm');
    const backdrop = modal.querySelector('.delete-modal-backdrop');
    const transitionDuration = 300;

    let pendingForm = null;
    let isClosing = false;

    const openModal = (form, title, message, confirmLabel) => {
        pendingForm = form;
        titleEl.textContent = title;
        messageEl.textContent = message;
        confirmBtn.textContent = confirmLabel;

        modal.classList.remove('hidden');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('overflow-hidden');

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                modal.classList.add('is-open');
            });
        });

        window.setTimeout(() => {
            confirmBtn.focus();
        }, transitionDuration);
    };

    const closeModal = () => {
        if (isClosing || modal.classList.contains('hidden')) {
            return;
        }

        isClosing = true;
        pendingForm = null;

        modal.classList.remove('is-open');

        window.setTimeout(() => {
            modal.classList.add('hidden');
            modal.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
            isClosing = false;
        }, transitionDuration);
    };

    document.querySelectorAll('[data-delete-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();

            const form = trigger.closest('form');

            if (!form) {
                return;
            }

            openModal(
                form,
                trigger.dataset.deleteTitle ?? 'Confirm Deletion',
                trigger.dataset.deleteMessage ?? 'Are you sure you want to delete this item? This action cannot be undone.',
                trigger.dataset.deleteConfirm ?? 'Delete'
            );
        });
    });

    cancelBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', closeModal);

    confirmBtn.addEventListener('click', () => {
        if (pendingForm) {
            pendingForm.submit();
        }

        closeModal();
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });
});
