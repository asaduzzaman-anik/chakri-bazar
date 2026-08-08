<aside class="fixed inset-y-0 left-0 hidden w-72 border-r border-slate-200 bg-white lg:flex lg:flex-col">
    <div class="px-7 py-7">
        <a href="{{ route('home') }}" class="text-[22px] font-bold tracking-tight text-blue-600">
            ChakriBazar
        </a>
    </div>

    <nav class="flex-1 px-4">
        <a href="{{ route('admin.dashboard') }}"
            class="{{ request()->routeIs('admin.dashboard') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M3 12l9-9 9 9" />
                <path d="M5 10v10h14V10" />
                <path d="M9 20v-6h6v6" />
            </svg>
            Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}"
            class="{{ request()->routeIs('admin.users.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <circle cx="9" cy="8" r="3" />
                <circle cx="17" cy="9" r="2.5" />
                <path d="M2.5 19c.8-3.5 2.8-5 6.5-5s5.7 1.5 6.5 5" />
                <path d="M14.5 14.5c2.3.2 3.9 1.3 4.5 4.5" />
            </svg>
            Users
        </a>

        <a href="{{ route('admin.categories.index') }}"
            class="{{ request()->routeIs('admin.categories.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h10" />
            </svg>
            Categories
        </a>

        <a href="{{ route('admin.jobs.moderation.index') }}"
            class="{{ request()->routeIs('admin.jobs.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M12 3l7 3v5c0 4.5-3 7.5-7 10-4-2.5-7-5.5-7-10V6l7-3z" />
                <path d="M9 12l2 2 4-4" />
            </svg>
            Job Moderation
        </a>

        <a href="{{ route('admin.reports.index') }}"
            class="{{ request()->routeIs('admin.reports.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <path d="M4 19V5" />
                <path d="M4 19h16" />
                <path d="M8 16V10" />
                <path d="M12 16V7" />
                <path d="M16 16v-4" />
            </svg>
            Reports
        </a>

        <a href="{{ route('password.edit') }}"
            class="{{ request()->routeIs('password.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            <svg fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                <rect x="5" y="10" width="14" height="10" rx="2" />
                <path d="M8 10V7a4 4 0 018 0v3" />
            </svg>
            Change Password
        </a>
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
