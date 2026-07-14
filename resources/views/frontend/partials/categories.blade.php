<section class="mx-auto max-w-7xl px-6 py-16">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="section-title">Popular Categories</h2>
            <p class="mt-2 text-slate-600">Explore jobs by your preferred industry.</p>
        </div>
    </div>

    @if ($popularCategories->isEmpty())
        <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-6 py-12 text-center">
            <p class="text-slate-600">No categories available right now. Check back soon.</p>
        </div>
    @else
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($popularCategories as $category)
                <a
                    href="{{ route('jobs.index', ['category' => $category->slug]) }}"
                    class="card block transition hover:-translate-y-1 hover:border-blue-200 hover:shadow-md">
                    <h3 class="text-lg font-semibold text-slate-900">{{ $category->name }}</h3>
                    <p class="mt-2 text-sm text-slate-500">
                        {{ $category->active_jobs_count }} {{ $category->active_jobs_count === 1 ? 'Job' : 'Jobs' }}
                    </p>
                </a>
            @endforeach
        </div>
    @endif
</section>
