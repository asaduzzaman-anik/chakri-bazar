@extends('frontend.layouts.app')

@section('title', $job->title . ' - ChakriBazar')

@section('content')

    <section class="bg-slate-100">
        <div class="mx-auto max-w-7xl px-6 py-10">

            <span class="badge-success">
                {{ ucfirst($job->job_type) }}
            </span>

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

                <p class="leading-7 text-slate-600">
                    {{ $job->description }}
                </p>
            </div>

            @if ($job->responsibilities)
                <div class="card">
                    <h2 class="mb-4 text-xl font-bold text-slate-900">
                        Responsibilities
                    </h2>

                    <p class="leading-7 text-slate-600">
                        {{ $job->responsibilities }}
                    </p>
                </div>
            @endif

            @if ($job->requirements)
                <div class="card">
                    <h2 class="mb-4 text-xl font-bold text-slate-900">
                        Requirements
                    </h2>

                    <p class="leading-7 text-slate-600">
                        {{ $job->requirements }}
                    </p>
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
                        <p class="font-semibold text-slate-900">
                            {{ $job->deadline ? $job->deadline->format('d M Y') : 'Not specified' }}
                        </p>
                    </div>
                </div>

                <div class="mt-6 space-y-3">
                    @if (session('success'))
                        <div class="mb-4 rounded-xl bg-green-100 px-4 py-3 text-sm font-medium text-green-700">
                            {{ session('success') }}
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 rounded-xl bg-red-100 px-4 py-3 text-sm font-medium text-red-700">
                            {{ session('error') }}
                        </div>
                    @endif

                    @auth
                        @if (auth()->user()->role === 'applicant')
                            <form method="POST" action="{{ route('applicant.jobs.apply', $job->slug) }}">
                                @csrf

                                <button type="submit" class="btn-primary w-full">
                                    Apply Now
                                </button>
                            </form>
                        @else
                            <button class="btn-secondary w-full" disabled>
                                Only applicants can apply
                            </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-primary w-full">
                            Login to Apply
                        </a>
                    @endauth

                    @auth
                        @if (auth()->user()->role === 'applicant')
                            <form method="POST" action="{{ route('applicant.jobs.save', $job->slug) }}">
                                @csrf

                                <button type="submit" class="btn-secondary w-full">
                                    Save Job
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

                <p class="mt-2 text-sm text-slate-600">
                    {{ $job->company->description ?? 'No company description available.' }}
                </p>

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
