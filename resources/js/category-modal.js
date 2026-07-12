document.addEventListener('DOMContentLoaded', () => {
    const transitionDuration = 300;

    const initModal = (modal, { onOpen } = {}) => {
        if (!modal) {
            return;
        }

        const backdrop = modal.querySelector('.app-modal-backdrop');
        const cancelButtons = modal.querySelectorAll('.category-modal-cancel');

        let isClosing = false;

        const openModal = (trigger) => {
            if (onOpen) {
                onOpen(trigger, modal);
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
                const focusTarget = modal.querySelector('[data-modal-focus]') ?? modal.querySelector('input[type="text"]');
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

        if (modal.dataset.openOnLoad === 'true') {
            openModal();
        }

        return { openModal, closeModal };
    };

    const createModal = document.getElementById('category-modal');
    const createController = initModal(createModal);

    document.querySelectorAll('[data-category-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            createController?.openModal();
        });
    });

    const editModal = document.getElementById('category-edit-modal');
    const editForm = document.getElementById('category-edit-form');
    const editNameInput = document.getElementById('category-edit-name');
    const editSlugDisplay = document.getElementById('category-edit-slug');
    const editCategoryIdInput = document.getElementById('edit-category-id');
    const editCategorySlugField = document.getElementById('edit-category-slug-field');
    const editNameError = document.getElementById('category-edit-name-error');

    const populateEditForm = ({ updateUrl, name, slug, categoryId }) => {
        if (!editForm) {
            return;
        }

        editForm.action = updateUrl;
        editNameInput.value = name;
        editSlugDisplay.textContent = slug;
        editCategoryIdInput.value = categoryId;
        editCategorySlugField.value = slug;

        if (editNameError) {
            editNameError.textContent = '';
            editNameError.classList.add('hidden');
        }
    };

    const editController = initModal(editModal, {
        onOpen: (trigger) => {
            if (trigger?.dataset) {
                populateEditForm({
                    updateUrl: trigger.dataset.updateUrl,
                    name: trigger.dataset.categoryName,
                    slug: trigger.dataset.categorySlug,
                    categoryId: trigger.dataset.categoryId,
                });

                return;
            }

            populateEditForm({
                updateUrl: editModal.dataset.updateUrl,
                name: editModal.dataset.categoryName,
                slug: editModal.dataset.categorySlug,
                categoryId: editModal.dataset.categoryId,
            });
        },
    });

    document.querySelectorAll('[data-category-edit-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', (event) => {
            event.preventDefault();
            editController?.openModal(trigger);
        });
    });
});
