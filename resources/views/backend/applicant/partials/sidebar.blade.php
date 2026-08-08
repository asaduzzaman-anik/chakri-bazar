<aside class="fixed inset-y-0 left-0 hidden w-72 border-r border-slate-200 bg-white p-6 lg:block">

    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
        ChakriBazar
    </a>

    <nav class="mt-8 space-y-2">
        <a href="{{ route('applicant.dashboard') }}"
            class="{{ request()->routeIs('applicant.dashboard') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Dashboard
        </a>

        <a href="{{ route('applicant.profile.show') }}"
            class="{{ request()->routeIs('applicant.profile.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            My Profile
        </a>

        <a href="{{ route('jobs.index') }}"
            class="{{ request()->routeIs('jobs.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Browse Jobs
        </a>

        <a href="{{ route('applicant.applications.index') }}"
            class="{{ request()->routeIs('applicant.applications.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Applied Jobs
        </a>

        <a href="{{ route('applicant.saved-jobs.index') }}"
            class="{{ request()->routeIs('applicant.saved-jobs.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Saved Jobs
        </a>

        <a href="{{ route('password.edit') }}"
            class="{{ request()->routeIs('password.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Change Password
        </a>

        @unless (auth()->user()->hasVerifiedEmail())
            <a href="{{ route('verification.notice') }}"
                class="{{ request()->routeIs('verification.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
                Verify Email
            </a>
        @endunless
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="absolute bottom-6 left-6 right-6">
        @csrf

        <button type="submit" class="btn-secondary w-full">
            Logout
        </button>
    </form>

</aside>
