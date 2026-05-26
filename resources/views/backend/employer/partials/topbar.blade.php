<header class="border-b border-slate-200 bg-white px-6 py-4">
    <div class="flex items-center justify-between">
        <div>
            <p class="text-sm text-slate-500">Employer Panel</p>
            <h2 class="font-semibold text-slate-900">
                {{ auth()->user()->name }}
            </h2>
        </div>

        <a href="{{ route('employer.jobs.create') }}" class="btn-primary">
            Post New Job
        </a>
    </div>
</header>
