@extends('frontend.layouts.app')

@section('title', 'Login - ChakriBazar')

@section('content')

    <section class="min-h-screen bg-slate-100 px-6 py-16">
        <div class="mx-auto max-w-md">
            <div class="card">
                <h1 class="text-2xl font-bold text-slate-900">Login</h1>

                <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label class="form-label">Email Address</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-input">
                        @error('email')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <div class="flex items-center justify-between gap-3">
                            <label class="form-label">Password</label>
                            <a href="{{ route('password.request') }}"
                                class="text-sm font-medium text-blue-600 hover:text-blue-700">
                                Forgot password?
                            </a>
                        </div>
                        <input type="password" name="password" class="form-input">
                        @error('password')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="btn-primary w-full">Login</button>
                </form>
            </div>
        </div>
    </section>

@endsection
