@extends('backend.layouts.app')

@section('title', 'Verify Email - ChakriBazar')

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
                        Verify your email
                    </h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Please verify your email address before applying to jobs or posting listings.
                        We sent a verification link to
                        <span class="font-medium text-slate-900">{{ auth()->user()->email }}</span>.
                    </p>
                </div>

                <div class="card max-w-xl space-y-6">
                    <p class="text-sm text-slate-600">
                        Didn’t receive the email? Check your spam folder, or request a new link below.
                    </p>

                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn-primary">
                            Resend Verification Email
                        </button>
                    </form>
                </div>
            </section>
        </main>
    </div>
@endsection
