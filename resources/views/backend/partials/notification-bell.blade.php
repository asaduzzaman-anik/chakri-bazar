@php
    $unreadCount = auth()->user()->unreadNotifications()->count();
@endphp

<div class="relative" data-notification-bell>
    <button type="button" data-notification-toggle
        class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 bg-white text-slate-600 shadow-sm transition hover:bg-slate-50 hover:text-slate-900"
        aria-expanded="false" aria-controls="notification-drawer" aria-label="Open notifications">
        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 10-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
        </svg>
        <span data-notification-badge
            class="{{ $unreadCount > 0 ? '' : 'hidden' }} absolute -top-1 -right-1 inline-flex min-w-5 items-center justify-center rounded-full bg-red-500 px-1.5 py-0.5 text-[10px] font-bold leading-none text-white">
            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
        </span>
    </button>
</div>
