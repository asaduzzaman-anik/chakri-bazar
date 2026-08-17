<div class="card transition hover:border-blue-200 hover:shadow-md">

    <div class="flex flex-col gap-5 md:flex-row md:items-start md:justify-between">

        <div>
            <div class="mb-3 flex flex-wrap items-center gap-2">
                @if ($job->isCurrentlyFeatured())
                    <span class="badge-featured">
                        Featured
                    </span>
                @endif

                @if ($job->hasDeadlinePassed())
                    <span class="badge-danger">Deadline passed</span>
                @elseif ($job->isDeadlineApproaching())
                    <span class="badge-warning">Closing soon</span>
                @endif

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

                @if ($job->deadline)
                    <span>•</span>
                    <span @class([
                        'font-medium',
                        'text-red-600' => $job->hasDeadlinePassed(),
                        'text-amber-700' => ! $job->hasDeadlinePassed() && $job->isDeadlineApproaching(),
                    ])>
                        Deadline {{ $job->deadline->format('d M Y') }}
                    </span>
                @endif
            </div>

            <p class="mt-4 line-clamp-2 text-sm leading-6 text-slate-600">
                {!! $job->description !!}
            </p>
        </div>

        <div class="flex w-full shrink-0 gap-3 md:w-auto md:flex-col">
            <a href="{{ route('jobs.show', $job->slug) }}" class="btn-primary flex-1 md:w-full">
                View Details
            </a>

            @auth
                @if (auth()->user()->role === 'applicant')
                    @php
                        $isSaved = ($savedJobIds ?? collect())->contains($job->id);
                    @endphp

                    <form
                        method="POST"
                        action="{{ $isSaved ? route('applicant.jobs.unsave', $job->slug) : route('applicant.jobs.save', $job->slug) }}"
                        class="flex-1 md:w-full"
                        data-save-job
                        data-save-url="{{ route('applicant.jobs.save', $job->slug) }}"
                        data-unsave-url="{{ route('applicant.jobs.unsave', $job->slug) }}"
                        data-saved="{{ $isSaved ? '1' : '0' }}">
                        @csrf
                        @if ($isSaved)
                            @method('DELETE')
                        @endif

                        <button type="submit" class="btn-secondary w-full disabled:cursor-wait disabled:opacity-70">
                            {{ $isSaved ? 'Unsave' : 'Save' }}
                        </button>
                    </form>
                @else
                    <button type="button" class="btn-secondary flex-1 md:w-full" data-login-required-trigger>
                        Save
                    </button>
                @endif
            @else
                <button type="button" class="btn-secondary flex-1 md:w-full" data-login-required-trigger>
                    Save
                </button>
            @endauth
        </div>

    </div>

</div>
