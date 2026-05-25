<form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
    @csrf

    <div>
        <label class="form-label">Email Address</label>

        <input type="email" name="email" value="{{ old('email') }}" class="form-input" placeholder="you@example.com">

        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="form-label">Password</label>

        <input type="password" name="password" class="form-input" placeholder="••••••••">

        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <label class="flex items-center gap-2 text-sm text-slate-600">
        <input type="checkbox" name="remember" class="rounded border-slate-300">
        Remember me
    </label>

    <button type="submit" class="btn-primary w-full">
        Login
    </button>
</form>
