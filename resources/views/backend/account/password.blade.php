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
@endphp

@section('content')
    <div class="min-h-screen bg-slate-100">
        @include($sidebar)

        <main class="lg:pl-72">
            @include($topbar)

            <section class="p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Change Password
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Update your account password. You will stay signed in after saving.
                    </p>
                </div>

                <form method="POST" action="{{ route('password.update') }}" class="card max-w-xl space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="form-label">Current Password</label>
                        <input type="password" name="current_password" class="form-input" autocomplete="current-password">
                        @error('current_password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-input" autocomplete="new-password"
                            placeholder="Minimum 8 characters">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="form-input"
                            autocomplete="new-password" placeholder="Confirm password">
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">
                            Update Password
                        </button>
                    </div>
                </form>
            </section>
        </main>
    </div>
@endsection
