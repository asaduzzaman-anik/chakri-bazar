@extends('frontend.layouts.app')

@section('title', 'Reset Password - ChakriBazar')

@section('content')
    <section class="min-h-screen bg-slate-100 px-6 py-16">
        <div class="mx-auto max-w-md">
            <div class="card">
                <h1 class="text-2xl font-bold text-slate-900">Reset password</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Choose a new password for your account.
                </p>

                <form method="POST" action="{{ route('password.store') }}" class="mt-6 space-y-5">
                    @csrf

                    <input type="hidden" name="token" value="{{ $token }}">

                    <div>
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" value="{{ old('email', $email) }}" class="form-input"
                            placeholder="you@example.com" autofocus>
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">New Password</label>
                        <input type="password" name="password" class="form-input"
                            placeholder="Minimum 8 characters">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" class="form-input"
                            placeholder="Confirm password">
                    </div>

                    <button type="submit" class="btn-primary w-full">
                        Reset Password
                    </button>
                </form>
            </div>
        </div>
    </section>
@endsection
