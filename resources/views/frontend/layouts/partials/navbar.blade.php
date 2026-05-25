<header class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex max-w-7xl items-center justify-between px-6 py-4">
        <a href="/" class="text-2xl font-bold text-blue-600">
            ChakriBazar
        </a>

        <nav class="hidden items-center gap-8 md:flex">
            <a href="/jobs" class="text-sm font-medium text-slate-600 hover:text-blue-600">Browse Jobs</a>
            <a href="#" class="text-sm font-medium text-slate-600 hover:text-blue-600">Companies</a>
            <a href="#" class="text-sm font-medium text-slate-600 hover:text-blue-600">For Employers</a>
        </nav>

        <div class="flex items-center gap-3">
            @guest
                <a href="{{ route('login') }}" class="btn-secondary">Login</a>
                <a href="{{ route('register') }}" class="btn-primary">Register</a>
            @else
                @if (auth()->user()->role === 'applicant')
                    <a href="{{ route('applicant.dashboard') }}" class="btn-secondary">Dashboard</a>
                @elseif(auth()->user()->role === 'employer')
                    <a href="{{ route('employer.dashboard') }}" class="btn-secondary">Dashboard</a>
                @elseif(auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="btn-secondary">Dashboard</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="inline-block">
                    @csrf
                    <button type="submit" class="btn-secondary">Logout</button>
                </form>
            @endguest
        </div>
    </div>
</header>
