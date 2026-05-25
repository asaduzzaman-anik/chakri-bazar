<section class="mx-auto max-w-7xl px-6 py-16">
    <div class="mb-8 flex items-center justify-between">
        <div>
            <h2 class="section-title">Popular Categories</h2>
            <p class="mt-2 text-slate-600">Explore jobs by your preferred industry.</p>
        </div>
    </div>

    <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ([['title' => 'IT & Software', 'jobs' => '245 Jobs'], ['title' => 'Sales & Marketing', 'jobs' => '180 Jobs'], ['title' => 'Accounting', 'jobs' => '96 Jobs'], ['title' => 'Remote Jobs', 'jobs' => '120 Jobs']] as $category)
            <div class="card transition hover:-translate-y-1 hover:shadow-md">
                <h3 class="text-lg font-semibold text-slate-900">{{ $category['title'] }}</h3>
                <p class="mt-2 text-sm text-slate-500">{{ $category['jobs'] }}</p>
            </div>
        @endforeach
    </div>
</section>
