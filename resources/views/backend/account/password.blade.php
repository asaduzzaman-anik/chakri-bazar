@extends('backend.layouts.app')

@section('title', 'Change Password - ChakriBazar')

@php
    $role = auth()->user()->role;

    $sidebar = match ($role) {
        'admin' => 'backend.admin.partials.sidebar',
        'employer' => 'backend.employer.partials.sidebar',
        default => 'backend.applicant.partials.sidebar',
    };

    $topbar = match ($role) {
        'admin' => 'backend.admin.partials.topbar',
        'employer' => 'backend.employer.partials.topbar',
        default => 'backend.applicant.partials.topbar',
    };

    $cancelRoute = match ($role) {
        'admin' => route('admin.dashboard'),
        'employer' => route('employer.dashboard'),
        default => route('applicant.dashboard'),
    };
@endphp

@section('content')
    <div class="min-h-screen bg-slate-100">
        @include($sidebar)

        <main class="lg:pl-72">
            @include($topbar)

            <section class="mx-auto max-w-5xl px-5 py-8 sm:px-8 lg:px-10 lg:py-10">
                <div class="mb-8">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-950 sm:text-[28px]">
                        Change your password
                    </h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                        Update your password to keep your ChakriBazar account secure.
                    </p>
                </div>

                <div class="grid gap-6 xl:grid-cols-[minmax(0,650px)_280px]">
                    <div class="rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="border-b border-slate-100 px-6 py-5 sm:px-7">
                            <div class="flex items-center gap-3">
                                <div
                                    class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        <rect x="5" y="10" width="14" height="10" rx="2" />
                                        <path d="M8 10V7a4 4 0 018 0v3" />
                                    </svg>
                                </div>
                                <div>
                                    <h2 class="text-sm font-semibold text-slate-900">Password & security</h2>
                                    <p class="mt-0.5 text-xs text-slate-500">Use a password you don't use elsewhere.</p>
                                </div>
                            </div>
                        </div>

                        <form id="change-password-form" method="POST" action="{{ route('password.update') }}"
                            class="space-y-6 px-6 py-7 sm:px-7" data-change-password>
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="current_password" class="mb-2 block text-sm font-semibold text-slate-800">
                                    Current password
                                </label>
                                <div class="relative">
                                    <input id="current_password" type="password" name="current_password"
                                        placeholder="Enter your current password" autocomplete="current-password"
                                        class="h-12 w-full rounded-xl border border-slate-300 bg-white px-4 pr-12 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('current_password') border-red-400 @enderror">
                                    <button type="button" data-toggle-password="current_password"
                                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 hover:text-slate-600"
                                        aria-label="Show password">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                            viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" />
                                            <circle cx="12" cy="12" r="2.5" />
                                        </svg>
                                    </button>
                                </div>
                                @error('current_password')
                                    <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="password" class="mb-2 block text-sm font-semibold text-slate-800">
                                    New password
                                </label>
                                <div class="relative">
                                    <input id="password" type="password" name="password"
                                        placeholder="Create a new password" autocomplete="new-password"
                                        data-password-input
                                        class="h-12 w-full rounded-xl border border-slate-300 bg-white px-4 pr-12 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10 @error('password') border-red-400 @enderror">
                                    <button type="button" data-toggle-password="password"
                                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 hover:text-slate-600"
                                        aria-label="Show password">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                            viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" />
                                            <circle cx="12" cy="12" r="2.5" />
                                        </svg>
                                    </button>
                                </div>
                                @error('password')
                                    <p class="mt-2 text-xs font-medium text-red-500">{{ $message }}</p>
                                @enderror

                                <div id="password-strength" class="mt-3 hidden" data-password-strength>
                                    <div class="mb-2 flex items-center justify-between">
                                        <span class="text-xs font-medium text-slate-500">Password strength</span>
                                        <span id="password-strength-text" data-strength-text
                                            class="text-xs font-semibold text-slate-500">Weak</span>
                                    </div>
                                    <div class="h-1.5 overflow-hidden rounded-full bg-slate-100">
                                        <div id="password-strength-bar" data-strength-bar
                                            class="h-full w-0 rounded-full bg-slate-300 transition-all duration-300">
                                        </div>
                                    </div>
                                </div>

                                <div class="mt-3 grid gap-2 sm:grid-cols-2">
                                    <div data-req="length" class="flex items-center gap-2 text-xs text-slate-400">
                                        <span
                                            class="req-dot flex h-4 w-4 items-center justify-center rounded-full border border-slate-300 text-[9px] font-bold"></span>
                                        At least 8 characters
                                    </div>
                                    <div data-req="upper" class="flex items-center gap-2 text-xs text-slate-400">
                                        <span
                                            class="req-dot flex h-4 w-4 items-center justify-center rounded-full border border-slate-300 text-[9px] font-bold"></span>
                                        One uppercase letter
                                    </div>
                                    <div data-req="number" class="flex items-center gap-2 text-xs text-slate-400">
                                        <span
                                            class="req-dot flex h-4 w-4 items-center justify-center rounded-full border border-slate-300 text-[9px] font-bold"></span>
                                        One number
                                    </div>
                                    <div data-req="special" class="flex items-center gap-2 text-xs text-slate-400">
                                        <span
                                            class="req-dot flex h-4 w-4 items-center justify-center rounded-full border border-slate-300 text-[9px] font-bold"></span>
                                        One special character
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label for="password_confirmation"
                                    class="mb-2 block text-sm font-semibold text-slate-800">
                                    Confirm new password
                                </label>
                                <div class="relative">
                                    <input id="password_confirmation" type="password" name="password_confirmation"
                                        placeholder="Re-enter your new password" autocomplete="new-password"
                                        data-password-confirm
                                        class="h-12 w-full rounded-xl border border-slate-300 bg-white px-4 pr-12 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10">
                                    <button type="button" data-toggle-password="password_confirmation"
                                        class="absolute inset-y-0 right-0 flex w-12 items-center justify-center text-slate-400 hover:text-slate-600"
                                        aria-label="Show password">
                                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                            viewBox="0 0 24 24" aria-hidden="true">
                                            <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z" />
                                            <circle cx="12" cy="12" r="2.5" />
                                        </svg>
                                    </button>
                                </div>
                                <p id="password-match-text" data-match-text class="mt-2 hidden text-xs font-medium"></p>
                            </div>

                            <div
                                class="flex flex-col-reverse gap-3 border-t border-slate-100 pt-6 sm:flex-row sm:items-center sm:justify-end">
                                <a href="{{ $cancelRoute }}"
                                    class="rounded-xl px-5 py-2.5 text-center text-sm font-semibold text-slate-600 hover:bg-slate-50">
                                    Cancel
                                </a>
                                <button type="submit"
                                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm shadow-blue-600/20 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20">
                                    Update password
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"
                                        viewBox="0 0 24 24" aria-hidden="true">
                                        <path d="M5 12h14" />
                                        <path d="M13 6l6 6-6 6" />
                                    </svg>
                                </button>
                            </div>
                        </form>
                    </div>

                    <aside class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"
                                viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M12 3l7 3v5c0 4.5-3 7.5-7 10-4-2.5-7-5.5-7-10V6l7-3z" />
                                <path d="M9 12l2 2 4-4" />
                            </svg>
                        </div>
                        <h3 class="mt-4 text-md font-semibold text-slate-900">Keep your account secure</h3>
                        <p class="mt-2 text-sm leading-5 text-slate-500">
                            A strong, unique password helps protect your profile, applications and account information.
                        </p>

                        <div class="mt-5 space-y-3 border-t border-slate-100 pt-5">
                            <div class="flex gap-3">
                                <span class="mt-0.5 text-emerald-500">✓</span>
                                <p class="text-sm leading-5 text-slate-500">Use a password you don't use on other websites.
                                </p>
                            </div>
                            <div class="flex gap-3">
                                <span class="mt-0.5 text-emerald-500">✓</span>
                                <p class="text-sm leading-5 text-slate-500">Avoid easily guessed personal information.</p>
                            </div>
                            <div class="flex gap-3">
                                <span class="mt-0.5 text-emerald-500">✓</span>
                                <p class="text-sm leading-5 text-slate-500">You'll stay signed in after changing it.</p>
                            </div>
                        </div>
                    </aside>
                </div>
            </section>
        </main>
    </div>
@endsection
