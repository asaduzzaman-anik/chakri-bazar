<div class="card transition hover:border-blue-200 hover:shadow-md">

    <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between">

        <div>
            <div class="mb-3 flex flex-wrap items-center gap-2">
                <span class="badge-success">
                    {{ ucfirst($job->job_type) }}
                </span>

                @if ($job->category)
                    <span class="rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ $job->category->name }}
                    </span>
                @endif
            </div>

            <h3 class="text-xl font-bold text-slate-900">
                {{ $job->title }}
            </h3>

            <p class="mt-1 text-sm font-medium text-slate-500">
                {{ $job->company->name ?? 'Company not available' }}
            </p>

            <div class="mt-4 flex flex-wrap gap-2 text-sm text-slate-600">
                <span>{{ $job->location }}</span>

                @if ($job->salary_range)
                    <span>•</span>
                    <span>{{ $job->salary_range }}</span>
                @endif

                @if ($job->experience)
                    <span>•</span>
                    <span>{{ $job->experience }}</span>
                @endif
            </div>

            <p class="mt-4 line-clamp-2 text-sm leading-6 text-slate-600">
                {!! $job->description !!}
            </p>
        </div>

        <div class="flex shrink-0 gap-3 md:flex-col">
            <a href="{{ route('jobs.show', $job->slug) }}" class="btn-primary">
                View Details
            </a>

            @auth
                @if (auth()->user()->role === 'applicant')
                    <form method="POST" action="{{ route('applicant.jobs.save', $job->slug) }}">
                        @csrf

                        <button type="submit" class="btn-secondary">
                            Save
                        </button>
                    </form>
                @else
                    <button type="button" class="btn-secondary" data-login-required-trigger>
                        Save
                    </button>
                @endif
            @else
                <button type="button" class="btn-secondary" data-login-required-trigger>
                    Save
                </button>
            @endauth
        </div>

    </div>

</div>
