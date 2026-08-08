<div data-notification-backdrop class="notification-backdrop" aria-hidden="true"></div>

<aside id="notification-drawer" data-notification-drawer class="notification-drawer" aria-hidden="true"
    role="dialog" aria-label="Notifications">
    <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
        <div>
            <h2 class="text-base font-semibold text-slate-900">Notifications</h2>
            <p class="mt-0.5 text-xs text-slate-500">Stay up to date on hiring activity</p>
        </div>

        <div class="flex items-center gap-2">
            <button type="button" data-notification-read-all
                class="rounded-lg px-2.5 py-1.5 text-xs font-semibold text-blue-600 transition hover:bg-blue-50">
                Mark all read
            </button>
            <button type="button" data-notification-close
                class="inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-slate-700"
                aria-label="Close notifications">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" d="M6 6l12 12M18 6L6 18" />
                </svg>
            </button>
        </div>
    </div>

    <div data-notification-list class="flex-1 overflow-y-auto px-3 py-3">
        <div data-notification-empty class="px-3 py-16 text-center">
            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                </svg>
            </div>
            <p class="mt-4 text-sm font-medium text-slate-700">No notifications yet</p>
            <p class="mt-1 text-xs text-slate-500">New activity will show up here.</p>
        </div>
    </div>
</aside>
