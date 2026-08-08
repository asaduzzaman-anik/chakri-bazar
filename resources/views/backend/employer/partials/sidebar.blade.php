<aside class="fixed inset-y-0 left-0 hidden w-72 border-r border-slate-200 bg-white p-6 lg:block">

    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
        ChakriBazar
    </a>

    <nav class="mt-8 space-y-2">
        <a href="{{ route('employer.dashboard') }}"
            class="{{ request()->routeIs('employer.dashboard') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Dashboard
        </a>

        <a href="{{ route('employer.jobs.index') }}"
            class="{{ request()->routeIs('employer.jobs.index') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Manage Jobs
        </a>

        <a href="{{ route('employer.jobs.create') }}"
            class="{{ request()->routeIs('employer.jobs.create') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Post Job
        </a>

        <a href="{{ route('employer.applicants.index') }}"
            class="{{ request()->routeIs('employer.applicants.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Applicants
        </a>

        <a href="{{ route('employer.company-profile.show') }}"
            class="{{ request()->routeIs('employer.company-profile.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Company Profile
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
        <button type="submit" class="btn-secondary w-full">Logout</button>
    </form>

</aside>
