<section class="bg-white">
    <div class="mx-auto max-w-7xl px-6 py-16">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="section-title">Featured Jobs</h2>
                <p class="mt-2 text-slate-600">Latest jobs from top employers.</p>
            </div>

            <a href="#" class="btn-secondary">View All</a>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            @foreach ([
        [
            'title' => 'Laravel Developer',
            'company' => 'TechSoft BD',
            'location' => 'Dhaka',
            'type' => 'Full-time',
            'salary' => '৳35k - ৳60k',
        ],
        [
            'title' => 'Frontend Developer',
            'company' => 'Creative IT',
            'location' => 'Remote',
            'type' => 'Contract',
            'salary' => '৳25k - ৳45k',
        ],
        [
            'title' => 'Digital Marketing Executive',
            'company' => 'MarketPro',
            'location' => 'Chattogram',
            'type' => 'Full-time',
            'salary' => '৳20k - ৳35k',
        ],
    ] as $job)
                <div class="card">
                    <div class="mb-4 flex items-start justify-between">
                        <div>
                            <h3 class="text-lg font-bold text-slate-900">{{ $job['title'] }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $job['company'] }}</p>
                        </div>

                        <button
                            class="rounded-full border border-slate-200 px-3 py-1 text-sm text-slate-500 hover:bg-slate-100">
                            Save
                        </button>
                    </div>

                    <div class="mb-4 flex flex-wrap gap-2 text-sm text-slate-600">
                        <span>{{ $job['location'] }}</span>
                        <span>•</span>
                        <span>{{ $job['type'] }}</span>
                        <span>•</span>
                        <span>{{ $job['salary'] }}</span>
                    </div>

                    <div class="mb-5 flex gap-2">
                        <span class="badge-success">Laravel</span>
                        <span class="badge-warning">PHP</span>
                    </div>

                    <a href="#" class="btn-primary w-full">Apply Now</a>
                </div>
            @endforeach
        </div>
    </div>
</section>
