<aside class="fixed inset-y-0 left-0 hidden w-72 border-r border-slate-200 bg-white p-6 lg:block">

    <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">
        ChakriBazar
    </a>

    <nav class="mt-8 space-y-2">
        <a href="{{ route('admin.dashboard') }}"
            class="{{ request()->routeIs('admin.dashboard') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Dashboard
        </a>

        <a href="{{ route('admin.users.index') }}"
            class="{{ request()->routeIs('admin.users.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Users
        </a>

        <a href="{{ route('admin.categories.index') }}"
            class="{{ request()->routeIs('admin.categories.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Categories
        </a>

        <a href="{{ route('admin.jobs.moderation.index') }}"
            class="{{ request()->routeIs('admin.jobs.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Job Moderation
        </a>

        <a href="{{ route('admin.reports.index') }}"
            class="{{ request()->routeIs('admin.reports.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Reports
        </a>

        <a href="{{ route('password.edit') }}"
            class="{{ request()->routeIs('password.*') ? 'dashboard-link-active' : 'dashboard-link' }}">
            Change Password
        </a>
    </nav>

    <form method="POST" action="{{ route('logout') }}" class="absolute bottom-6 left-6 right-6">
        @csrf

        <button type="submit" class="btn-secondary w-full">
            Logout
        </button>
    </form>

</aside>
