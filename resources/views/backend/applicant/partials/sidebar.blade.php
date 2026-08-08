<aside class="fixed inset-y-0 left-0 hidden w-72 border-r border-slate-200 bg-white lg:flex lg:flex-col">
    <div class="px-7 py-7">
        <a href="{{ route('home') }}" class="text-[22px] font-bold tracking-tight text-blue-600">
            ChakriBazar
        </a>
    </div>

    <nav class="flex-1 px-4">
        <a href="{{ route('applicant.dashboard') }}"
            class="{{ request()->routeIs('applicant.dashboard') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 12l9-9 9 9" />
                <path d="M5 10v10h14V10" />
                <path d="M9 20v-6h6v6" />
            </svg>
            Dashboard
        </a>

        <a href="{{ route('applicant.profile.show') }}"
            class="{{ request()->routeIs('applicant.profile.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="12" cy="8" r="3.5" />
                <path d="M5 20c.8-4 3.1-6 7-6s6.2 2 7 6" />
            </svg>
            My Profile
        </a>

        <a href="{{ route('jobs.index') }}"
            class="{{ request()->routeIs('jobs.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="11" cy="11" r="6.5" />
                <path d="M16 16l5 5" />
            </svg>
            Browse Jobs
        </a>

        <a href="{{ route('applicant.applications.index') }}"
            class="{{ request()->routeIs('applicant.applications.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M5 5h14v14H5z" />
                <path d="M8 12l2.5 2.5L16 9" />
            </svg>
            Applied Jobs
        </a>

        <a href="{{ route('applicant.saved-jobs.index') }}"
            class="{{ request()->routeIs('applicant.saved-jobs.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M6 4h12v16l-6-3-6 3z" />
            </svg>
            Saved Jobs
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
