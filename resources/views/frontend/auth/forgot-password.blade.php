@extends('frontend.layouts.app')

@section('title', 'Forgot Password - ChakriBazar')

@section('content')
    <section class="min-h-screen bg-slate-100 px-6 py-16">
        <div class="mx-auto max-w-md">
            <div class="card">
                <h1 class="text-2xl font-bold text-slate-900">Forgot password</h1>
                <p class="mt-2 text-sm text-slate-600">
                    Enter your email and we will send you a password reset link.
                </p>

                <form method="POST" action="{{ route('password.email') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-input"
                            placeholder="you@example.com" autofocus>
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full">
                        Email Password Reset Link
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-slate-600">
                    <a href="{{ route('login') }}" class="font-medium text-blue-600 hover:text-blue-700">
                        Back to login
                    </a>
                </p>
            </div>
        </div>
    </section>
@endsection
