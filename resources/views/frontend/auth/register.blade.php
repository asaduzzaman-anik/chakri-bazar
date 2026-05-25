<form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-5">
    @csrf

    <div>
        <label class="form-label">Account Type</label>

        <select name="role" class="form-select">
            <option value="applicant" @selected(old('role') === 'applicant')>
                Applicant
            </option>

            <option value="employer" @selected(old('role') === 'employer')>
                Employer
            </option>
        </select>

        @error('role')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="form-label">Full Name / Company Name</label>

        <input type="text" name="name" value="{{ old('name') }}" class="form-input"
            placeholder="Enter your name">

        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="form-label">Email Address</label>

        <input type="email" name="email" value="{{ old('email') }}" class="form-input"
            placeholder="you@example.com">

        @error('email')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="form-label">Password</label>

        <input type="password" name="password" class="form-input" placeholder="Minimum 8 characters">

        @error('password')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label class="form-label">Confirm Password</label>

        <input type="password" name="password_confirmation" class="form-input" placeholder="Confirm password">
    </div>

    <button type="submit" class="btn-primary w-full">
        Create Account
    </button>
</form>
