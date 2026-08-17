@extends('backend.layouts.app')

@section('title', 'Applied Jobs - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.applicant.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.applicant.partials.topbar')

            <section class="p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Applied Jobs
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Track where each application sits in the hiring pipeline.
                    </p>
                </div>

                <div class="space-y-4">
                    @forelse ($applications as $application)
                        @php
                            $statusEnum = \App\Enums\ApplicationStatus::tryFrom($application->status);
                        @endphp

                        <article class="card">
                            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                                <div class="min-w-0 flex-1">
                                    <div class="mb-2 flex flex-wrap items-center gap-2">
                                        @if ($statusEnum)
                                            <span class="{{ $statusEnum->badgeClass() }}">
                                                {{ $statusEnum->label() }}
                                            </span>
                                        @endif
                                    </div>

                                    <h2 class="text-lg font-bold text-slate-900">
                                        {{ $application->jobList->title ?? 'Job unavailable' }}
                                    </h2>

                                    <p class="mt-1 text-sm text-slate-600">
                                        {{ $application->jobList->company->name ?? 'Company unavailable' }}
                                        · Applied {{ $application->created_at->format('d M Y') }}
                                    </p>

                                    <div class="mt-5">
                                        @include('backend.applicant.partials.application-status-timeline', [
                                            'status' => $application->status,
                                        ])
                                    </div>
                                </div>

                                @if ($application->jobList)
                                    <a href="{{ route('jobs.show', $application->jobList->slug) }}"
                                        class="btn-secondary shrink-0">
                                        View Job
                                    </a>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="card py-12 text-center text-slate-500">
                            You have not applied for any jobs yet.
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $applications->links() }}
                </div>
            </section>
        </main>

    </div>

@endsection
