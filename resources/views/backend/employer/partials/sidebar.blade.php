<aside class="fixed inset-y-0 left-0 hidden w-72 border-r border-slate-200 bg-white lg:flex lg:flex-col">
    <div class="px-7 py-7">
        <a href="{{ route('home') }}" class="text-[22px] font-bold tracking-tight text-blue-600">
            ChakriBazar
        </a>
    </div>

    <nav class="flex-1 px-4">
        <a href="{{ route('employer.dashboard') }}"
            class="{{ request()->routeIs('employer.dashboard') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 12l9-9 9 9" />
                <path d="M5 10v10h14V10" />
                <path d="M9 20v-6h6v6" />
            </svg>
            Dashboard
        </a>

        <a href="{{ route('employer.jobs.index') }}"
            class="{{ request()->routeIs('employer.jobs.index') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2" />
                <rect x="3" y="7" width="18" height="14" rx="2" />
                <path d="M3 13h18" />
            </svg>
            Manage Jobs
        </a>

        <a href="{{ route('employer.jobs.create') }}"
            class="{{ request()->routeIs('employer.jobs.create') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="12" r="8.5" />
                <path d="M12 8v8M8 12h8" />
            </svg>
            Post Job
        </a>

        <a href="{{ route('employer.applicants.index') }}"
            class="{{ request()->routeIs('employer.applicants.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="9" cy="8" r="3" />
                <circle cx="17" cy="9" r="2.5" />
                <path d="M2.5 19c.8-3.5 2.8-5 6.5-5s5.7 1.5 6.5 5" />
                <path d="M14.5 14.5c2.3.2 3.9 1.3 4.5 4.5" />
            </svg>
            Applicants
        </a>

        <a href="{{ route('employer.company-profile.show') }}"
            class="{{ request()->routeIs('employer.company-profile.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 20V8l8-4 8 4v12" />
                <path d="M9 20v-6h6v6" />
                <path d="M4 20h16" />
            </svg>
            Company Profile
        </a>

        <a href="{{ route('password.edit') }}"
            class="{{ request()->routeIs('password.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <rect x="5" y="10" width="14" height="10" rx="2" />
                <path d="M8 10V7a4 4 0 018 0v3" />
            </svg>
            Change Password
        </a>

        @unless (auth()->user()->hasVerifiedEmail())
            <a href="{{ route('verification.notice') }}"
                class="{{ request()->routeIs('verification.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
                <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <path d="M3 7l9 7 9-7" />
                </svg>
                Verify Email
            </a>
        @endunless
    </nav>

    <div class="p-4">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"
                    aria-hidden="true">
                    <path d="M10 17l5-5-5-5" />
                    <path d="M15 12H3" />
                    <path d="M21 19V5a2 2 0 00-2-2h-4" />
                </svg>
                Logout
            </button>
        </form>
    </div>
</aside>
