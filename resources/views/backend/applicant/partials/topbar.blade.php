<header class="border-b border-slate-200 bg-white px-6 py-4">
    <div class="flex items-center justify-between">

        <div>
            <p class="text-sm text-slate-500">
                Welcome back,
            </p>

            <h2 class="font-semibold text-slate-900">
                {{ auth()->user()->name }}
            </h2>
        </div>

        <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
        </div>

    </div>
</header>
