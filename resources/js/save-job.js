import { showFlashToast } from './flash-toast';

document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    const setFormSavedState = (form, isSaved) => {
        const button = form.querySelector('button[type="submit"]');
        const methodInput = form.querySelector('input[name="_method"]');

        form.dataset.saved = isSaved ? '1' : '0';
        form.action = isSaved ? form.dataset.unsaveUrl : form.dataset.saveUrl;

        if (isSaved) {
            if (!methodInput) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = '_method';
                input.value = 'DELETE';
                form.appendChild(input);
            } else {
                methodInput.value = 'DELETE';
            }
        } else if (methodInput) {
            methodInput.remove();
        }

        if (button) {
            button.textContent = isSaved
                ? (form.dataset.unsaveLabel ?? 'Unsave')
                : (form.dataset.saveLabel ?? 'Save');
            button.disabled = false;
        }
    };

    document.querySelectorAll('form[data-save-job]').forEach((form) => {
        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            if (!csrfToken) {
                form.submit();
                return;
            }

            const button = form.querySelector('button[type="submit"]');
            const isSaved = form.dataset.saved === '1';

            if (button) {
                button.disabled = true;
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    body: new FormData(form),
                });

                const data = await response.json().catch(() => ({}));

                if (!response.ok) {
                    throw new Error(
                        data.message ?? (isSaved ? 'Unable to unsave job.' : 'Unable to save job.')
                    );
                }

                showFlashToast(
                    data.message ?? (isSaved ? 'Job removed from saved jobs.' : 'Job saved successfully.')
                );

                setFormSavedState(form, !isSaved);
            } catch (error) {
                showFlashToast(
                    error.message ?? (isSaved ? 'Unable to unsave job.' : 'Unable to save job.'),
                    'error'
                );

                if (button) {
                    button.disabled = false;
                }
            }
        });
    });
});
