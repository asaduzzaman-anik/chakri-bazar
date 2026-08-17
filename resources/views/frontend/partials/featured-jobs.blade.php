<section class="bg-white">
    <div class="mx-auto max-w-7xl px-6 py-16">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h2 class="section-title">Featured Jobs</h2>
                <p class="mt-2 text-slate-600">Hand-picked openings from top employers.</p>
            </div>

            <a href="{{ route('jobs.index') }}" class="btn-secondary">View All</a>
        </div>

        @if ($featuredJobs->isEmpty())
            <div class="rounded-xl border border-dashed border-slate-200 bg-slate-50 px-6 py-12 text-center">
                <p class="text-slate-600">No featured jobs right now. Browse the full board instead.</p>
                <a href="{{ route('jobs.index') }}" class="btn-primary mt-4 inline-flex">Browse Jobs</a>
            </div>
        @else
            <div class="grid gap-6 lg:grid-cols-3">
                @foreach ($featuredJobs as $job)
                    <div class="card">
                        <div class="mb-4 flex items-start justify-between gap-3">
                            <div>
                                <div class="mb-2 flex flex-wrap items-center gap-2">
                                    <span class="badge-featured">Featured</span>

                                    @if ($job->hasDeadlinePassed())
                                        <span class="badge-danger">Deadline passed</span>
                                    @elseif ($job->isDeadlineApproaching())
                                        <span class="badge-warning">Closing soon</span>
                                    @endif
                                </div>

                                <h3 class="text-lg font-bold text-slate-900">{{ $job->title }}</h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $job->company->name ?? 'Company not available' }}
                                </p>
                            </div>

                            @auth
                                @if (auth()->user()->role === 'applicant')
                                    @php
                                        $isSaved = ($savedJobIds ?? collect())->contains($job->id);
                                    @endphp

                                    <form
                                        method="POST"
                                        action="{{ $isSaved ? route('applicant.jobs.unsave', $job->slug) : route('applicant.jobs.save', $job->slug) }}"
                                        data-save-job
                                        data-save-url="{{ route('applicant.jobs.save', $job->slug) }}"
                                        data-unsave-url="{{ route('applicant.jobs.unsave', $job->slug) }}"
                                        data-saved="{{ $isSaved ? '1' : '0' }}">
                                        @csrf
                                        @if ($isSaved)
                                            @method('DELETE')
                                        @endif

                                        <button
                                            type="submit"
                                            class="shrink-0 rounded-full border border-slate-200 px-3 py-1 text-sm text-slate-500 hover:bg-slate-100 disabled:cursor-wait disabled:opacity-70">
                                            {{ $isSaved ? 'Unsave' : 'Save' }}
                                        </button>
                                    </form>
                                @else
                                    <button
                                        type="button"
                                        data-login-required-trigger
                                        class="shrink-0 rounded-full border border-slate-200 px-3 py-1 text-sm text-slate-500 hover:bg-slate-100">
                                        Save
                                    </button>
                                @endif
                            @else
                                <button
                                    type="button"
                                    data-login-required-trigger
                                    class="shrink-0 rounded-full border border-slate-200 px-3 py-1 text-sm text-slate-500 hover:bg-slate-100">
                                    Save
                                </button>
                            @endauth
                        </div>

                        <div class="mb-4 flex flex-wrap gap-2 text-sm text-slate-600">
                            <span>{{ $job->location }}</span>
                            <span>•</span>
                            <span>{{ ucfirst($job->job_type) }}</span>

                            @if ($job->salary_range)
                                <span>•</span>
                                <span>{{ $job->salary_range }}</span>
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

                        <div class="mb-5 flex flex-wrap gap-2">
                            <span class="badge-success">{{ ucfirst($job->job_type) }}</span>

                            @if ($job->category)
                                <span class="badge-warning">{{ $job->category->name }}</span>
                            @endif
                        </div>

                        <a href="{{ route('jobs.show', $job->slug) }}" class="btn-primary w-full">
                            {{ $job->hasDeadlinePassed() ? 'View Details' : 'Apply Now' }}
                        </a>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
