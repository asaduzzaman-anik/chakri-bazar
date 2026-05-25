<div class="card transition hover:shadow-md">

    <div class="flex flex-col gap-5 md:flex-row md:justify-between">

        <div>

            <h3 class="text-xl font-bold text-slate-900">
                {{ $job['title'] }}
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                {{ $job['company'] }}
            </p>

            <div class="mt-3 flex flex-wrap gap-2 text-sm text-slate-600">
                <span>{{ $job['location'] }}</span>
                <span>•</span>
                <span>{{ $job['type'] }}</span>
                <span>•</span>
                <span>{{ $job['salary'] }}</span>
            </div>

        </div>

        <div class="flex gap-3 h-fit my-auto">
            <a href="{{ route('jobs.show', $job['slug']) }}" class="btn-primary">
                View Details
            </a>
            <a href="#" class="btn-primary">
                Apply
            </a>

            <button class="btn-secondary">
                Save
            </button>
        </div>

    </div>
</div>
