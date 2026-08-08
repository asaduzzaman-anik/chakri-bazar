@php
    $nameParts = preg_split('/\s+/', trim(auth()->user()->name)) ?: [];
    $initials = strtoupper(
        substr($nameParts[0] ?? 'U', 0, 1).
        substr($nameParts[1] ?? '', 0, 1)
    );
@endphp

<header class="border-b border-slate-200 bg-white">
    <div class="flex h-[76px] items-center justify-between gap-3 px-6 sm:px-8 lg:px-10">
        <div class="flex min-w-0 items-center gap-3">
            @include('backend.partials.mobile-nav-toggle')

            <div class="min-w-0">
                <p class="text-xs font-medium text-slate-500">Employer Panel</p>
                <p class="mt-0.5 truncate text-[15px] font-semibold text-slate-900">
                    {{ auth()->user()->name }}
                </p>
            </div>
        </div>

        <div class="flex shrink-0 items-center gap-3">
            <a href="{{ route('employer.jobs.create') }}" class="btn-primary hidden sm:inline-flex">
                Post New Job
            </a>
            @include('backend.partials.notification-bell')
            <div
                class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                {{ $initials }}
            </div>
        </div>
    </div>
</header>
