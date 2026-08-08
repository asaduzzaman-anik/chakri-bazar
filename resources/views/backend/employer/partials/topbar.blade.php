@php
    $nameParts = preg_split('/\s+/', trim(auth()->user()->name)) ?: [];
    $initials = strtoupper(
        substr($nameParts[0] ?? 'U', 0, 1).
        substr($nameParts[1] ?? '', 0, 1)
    );
@endphp

<header class="border-b border-slate-200 bg-white">
    <div class="flex h-[76px] items-center justify-between px-6 sm:px-8 lg:px-10">
        <div>
            <p class="text-xs font-medium text-slate-500">Employer Panel</p>
            <p class="mt-0.5 text-[15px] font-semibold text-slate-900">
                {{ auth()->user()->name }}
            </p>
        </div>

        <div class="flex items-center gap-3">
            <a href="{{ route('employer.jobs.create') }}" class="btn-primary">
                Post New Job
            </a>
            <div
                class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                {{ $initials }}
            </div>
        </div>
    </div>
</header>
