@php
    $flashType = match (true) {
        session()->has('success') => 'success',
        session()->has('error') => 'error',
        session()->has('warning') => 'warning',
        default => null,
    };

    $flashMessage = session('success') ?? session('error') ?? session('warning');

    $flashStyles = match ($flashType) {
        'success' => 'bg-green-100 text-green-700',
        'error' => 'bg-red-100 text-red-700',
        'warning' => 'bg-amber-100 text-amber-800',
        default => '',
    };
@endphp

@if ($flashType && $flashMessage)
    <div id="flash-toast" class="fixed inset-x-0 top-4 z-[60] flex justify-center px-4 pointer-events-none"
        role="status" aria-live="polite">
        <div
            class="pointer-events-auto flex w-full max-w-md items-start gap-3 rounded-xl px-4 py-3 text-sm font-medium shadow-lg {{ $flashStyles }}">
            <p class="flex-1">
                {{ $flashMessage }}
            </p>

            <button type="button" data-flash-toast-dismiss
                class="shrink-0 rounded-md p-0.5 opacity-70 transition hover:opacity-100"
                aria-label="Dismiss notification">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                    aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                </svg>
            </button>
        </div>
    </div>
@endif
