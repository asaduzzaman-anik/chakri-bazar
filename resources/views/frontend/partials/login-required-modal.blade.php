<div id="login-required-modal" class="app-modal fixed inset-0 z-50 hidden" aria-hidden="true">
    <div class="app-modal-backdrop absolute inset-0 bg-slate-900/50 backdrop-blur-sm"></div>

    <div class="relative flex min-h-full items-center justify-center p-4">
        <div class="app-modal-panel w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-xl"
            role="dialog" aria-modal="true" aria-labelledby="login-required-modal-title"
            aria-describedby="login-required-modal-message">

            <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-100">
                <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                    stroke="currentColor" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                </svg>
            </div>

            <div class="mt-4 text-center">
                <h3 id="login-required-modal-title" class="text-lg font-semibold text-slate-900">
                    Login required
                </h3>

                <p id="login-required-modal-message" class="mt-2 text-sm text-slate-600">
                    You need to log in as an applicant to save jobs.
                </p>
            </div>

            <div class="mt-6 flex gap-3">
                <button type="button" id="login-required-modal-cancel" class="btn-secondary w-full">
                    Cancel
                </button>

                <a href="{{ route('login') }}" id="login-required-modal-login" class="btn-primary w-full text-center">
                    Go to Login
                </a>
            </div>
        </div>
    </div>
</div>
