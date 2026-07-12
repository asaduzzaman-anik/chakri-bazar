<div id="delete-modal" class="fixed inset-0 z-50 hidden" aria-hidden="true">
    <div class="delete-modal-backdrop absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

    <div class="relative flex min-h-full items-center justify-center p-4">
        <div class="delete-modal-panel w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl"
            role="dialog" aria-modal="true" aria-labelledby="delete-modal-title"
            aria-describedby="delete-modal-message">

            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-red-100">
                <svg class="h-6 w-6 text-red-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" />
                </svg>
            </div>

            <div class="mt-4 text-center">
                <h3 id="delete-modal-title" class="text-lg font-semibold text-slate-900">
                    Confirm Deletion
                </h3>

                <p id="delete-modal-message" class="mt-2 text-sm text-slate-600">
                    Are you sure you want to delete this item? This action cannot be undone.
                </p>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="button" id="delete-modal-cancel" class="btn-secondary w-full">
                    Cancel
                </button>

                <button type="button" id="delete-modal-confirm" class="btn-danger w-full">
                    Delete
                </button>
            </div>
        </div>
    </div>
</div>
