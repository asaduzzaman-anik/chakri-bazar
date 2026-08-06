const autoHideMs = 3000;

const bindToast = (toast) => {
    const dismissBtn = toast.querySelector('[data-flash-toast-dismiss]');

    const dismiss = () => {
        toast.classList.add('opacity-0', 'transition-opacity', 'duration-300');

        window.setTimeout(() => {
            toast.remove();
        }, 300);
    };

    dismissBtn?.addEventListener('click', dismiss);
    window.setTimeout(dismiss, autoHideMs);
};

export function showFlashToast(message, type = 'success') {
    document.getElementById('flash-toast')?.remove();

    const styles = {
        success: 'bg-green-100 text-green-700',
        error: 'bg-red-100 text-red-700',
        warning: 'bg-amber-100 text-amber-800',
    };

    const toast = document.createElement('div');

    toast.id = 'flash-toast';
    toast.className = 'fixed inset-x-0 top-4 z-[60] flex justify-center px-4 pointer-events-none';
    toast.setAttribute('role', 'status');
    toast.setAttribute('aria-live', 'polite');
    toast.innerHTML = `
        <div class="pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-xl px-4 py-3 text-sm font-medium shadow-lg ${
            styles[type] ?? styles.success
        }">
            <p class="flex-1"></p>
            <button type="button" data-flash-toast-dismiss
                class="shrink-0 rounded-md p-0.5 opacity-70 transition hover:opacity-100"
                aria-label="Dismiss notification">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    `;

    toast.querySelector('p').textContent = message;
    document.body.appendChild(toast);
    bindToast(toast);
}

document.addEventListener('DOMContentLoaded', () => {
    const toast = document.getElementById('flash-toast');

    if (toast) {
        bindToast(toast);
    }
});
