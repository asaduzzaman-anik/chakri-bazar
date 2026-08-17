@extends('frontend.layouts.app')

@section('title', $job->title . ' - ChakriBazar')

@section('content')

    <section class="bg-slate-100">
        <div class="mx-auto max-w-7xl px-6 py-10">

            <div class="flex flex-wrap items-center gap-2">
                @if ($job->isCurrentlyFeatured())
                    <span class="badge-featured">Featured</span>
                @endif

                @if ($isExpired)
                    <span class="badge-danger">Deadline passed</span>
                @elseif ($job->isDeadlineApproaching())
                    <span class="badge-warning">Closing soon</span>
                @endif

                <span class="badge-success">
                    {{ ucfirst($job->job_type) }}
                </span>
            </div>

            <h1 class="mt-4 text-3xl font-bold text-slate-900">
                {{ $job->title }}
            </h1>

            <p class="mt-2 text-slate-600">
                {{ $job->company->name ?? 'Company not available' }}
                ·
                {{ $job->location }}
            </p>

        </div>
    </section>

    <section class="mx-auto grid max-w-7xl gap-8 px-6 py-10 lg:grid-cols-3">

        <main class="space-y-6 lg:col-span-2">

            <div class="card">
                <h2 class="mb-4 text-xl font-bold text-slate-900">
                    Job Description
                </h2>

                @if (isset($job->description) && !empty($job->description))
                    <div class="prose prose-slate prose-p:text-slate-600 prose-p:leading-7 prose-a:text-blue-600">
                        {!! $job->description !!}
                    </div>
                @else
                    <p class="leading-7 text-slate-600">
                        No job description available.
                    </p>
                @endif
            </div>

            @if ($job->responsibilities)
                <div class="card">
                    <h2 class="mb-4 text-xl font-bold text-slate-900">
                        Responsibilities
                    </h2>

                    @if (isset($job->responsibilities) && !empty($job->responsibilities))
                        <div class="prose prose-slate prose-p:text-slate-600 prose-p:leading-7 prose-a:text-blue-600">
                            {!! $job->responsibilities !!}
                        </div>
                    @else
                        <p class="leading-7 text-slate-600">
                            No responsibilities available.
                        </p>
                    @endif
                </div>
            @endif

            @if ($job->requirements)
                <div class="card">
                    <h2 class="mb-4 text-xl font-bold text-slate-900">
                        Requirements
                    </h2>

                    @if (isset($job->requirements) && !empty($job->requirements))
                        <div class="prose prose-slate prose-p:text-slate-600 prose-p:leading-7 prose-a:text-blue-600">
                            {!! $job->requirements !!}
                        </div>
                    @else
                        <p class="leading-7 text-slate-600">
                            No requirements available.
                        </p>
                    @endif
                </div>
            @endif

        </main>

        <aside class="space-y-6">

            <div class="card">
                <h2 class="mb-4 text-lg font-bold text-slate-900">
                    Job Overview
                </h2>

                <div class="space-y-4 text-sm">
                    <div>
                        <p class="text-slate-500">Salary</p>
                        <p class="font-semibold text-slate-900">
                            {{ $job->salary_range ?? 'Negotiable' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500">Location</p>
                        <p class="font-semibold text-slate-900">
                            {{ $job->location }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500">Experience</p>
                        <p class="font-semibold text-slate-900">
                            {{ $job->experience ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500">Category</p>
                        <p class="font-semibold text-slate-900">
                            {{ $job->category->name ?? 'Not specified' }}
                        </p>
                    </div>

                    <div>
                        <p class="text-slate-500">Deadline</p>
                        <p @class([
                            'font-semibold',
                            'text-red-600' => $isExpired,
                            'text-amber-700' => ! $isExpired && $job->isDeadlineApproaching(),
                            'text-slate-900' => ! $isExpired && ! $job->isDeadlineApproaching(),
                        ])>
                            {{ $job->deadline ? $job->deadline->format('d M Y') : 'Not specified' }}
                            @if ($isExpired)
                                <span class="ml-1 text-xs font-semibold uppercase tracking-wide">(Expired)</span>
                            @elseif ($job->isDeadlineApproaching())
                                <span class="ml-1 text-xs font-semibold uppercase tracking-wide">(Soon)</span>
                            @endif
                        </p>
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    @auth
                        @if (auth()->user()->role === 'applicant')
                            @php
                                $hasResume = filled(auth()->user()->applicantProfile?->resume_path);
                            @endphp

                            @if ($alreadyApplied)
                                <button type="button" class="btn-secondary w-full" disabled>
                                    Already Applied
                                </button>
                            @elseif ($isExpired)
                                <button type="button" class="btn-secondary w-full" disabled>
                                    Application Deadline Passed
                                </button>
                            @elseif (! auth()->user()->hasVerifiedEmail())
                                <a href="{{ route('verification.notice') }}" class="btn-primary w-full text-center">
                                    Verify Email to Apply
                                </a>
                            @elseif (! $hasResume)
                                <a href="{{ route('applicant.profile.edit') }}" class="btn-primary w-full text-center">
                                    Upload Resume to Apply
                                </a>
                            @else
                                <form method="POST" action="{{ route('applicant.jobs.apply', $job->slug) }}"
                                    class="space-y-3">
                                    @csrf

                                    <div>
                                        <label for="cover_letter" class="form-label">
                                            Cover Letter <span class="font-normal text-slate-500">(optional)</span>
                                        </label>
                                        <textarea id="cover_letter" name="cover_letter" rows="5"
                                            class="form-input"
                                            placeholder="Introduce yourself and explain why you're a strong fit for this role.">{{ old('cover_letter') }}</textarea>

                                        @error('cover_letter')
                                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <button type="submit" class="btn-primary w-full">
                                        Apply Now
                                    </button>
                                </form>
                            @endif
                        @else
                            <button class="btn-secondary w-full" disabled>
                                Only applicants can apply
                            </button>
                        @endif
                    @else
                        @if ($isExpired)
                            <button type="button" class="btn-secondary w-full" disabled>
                                Application Deadline Passed
                            </button>
                        @else
                            <a href="{{ route('login') }}" class="btn-primary w-full">
                                Login to Apply
                            </a>
                        @endif
                    @endauth

                    @auth
                        @if (auth()->user()->role === 'applicant')
                            <form method="POST"
                                action="{{ $isSaved ? route('applicant.jobs.unsave', $job->slug) : route('applicant.jobs.save', $job->slug) }}"
                                data-save-job
                                data-save-url="{{ route('applicant.jobs.save', $job->slug) }}"
                                data-unsave-url="{{ route('applicant.jobs.unsave', $job->slug) }}"
                                data-save-label="Save Job"
                                data-unsave-label="Unsave Job"
                                data-saved="{{ $isSaved ? '1' : '0' }}">
                                @csrf
                                @if ($isSaved)
                                    @method('DELETE')
                                @endif

                                <button type="submit" class="btn-secondary w-full disabled:cursor-wait disabled:opacity-70">
                                    {{ $isSaved ? 'Unsave' : 'Save' }}
                                </button>
                            </form>
                        @endif
                    @endauth
                </div>
            </div>

            <div class="card">
                <h2 class="mb-4 text-lg font-bold text-slate-900">
                    Company Info
                </h2>

                <p class="font-semibold text-slate-900">
                    {{ $job->company->name ?? 'Company not available' }}
                </p>

                @if (isset($job->company->description) && !empty($job->company->description))
                    <p class="mt-2 text-sm text-slate-600">
                        {!! $job->company->description !!}
                    </p>
                @else
                    <p class="mt-2 text-sm text-slate-600">
                        No company description available.
                    </p>
                @endif

                @if ($job->company?->website)
                    <a href="{{ $job->company->website }}" target="_blank"
                        class="mt-4 inline-block text-sm font-semibold text-blue-600">
                        Visit Website
                    </a>
                @endif
            </div>

        </aside>

    </section>

@endsection
