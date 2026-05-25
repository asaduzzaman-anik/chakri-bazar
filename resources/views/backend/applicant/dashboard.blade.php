@extends('backend.layouts.app')

@section('title', 'Applicant Dashboard - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.applicant.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.applicant.partials.topbar')

            <section class="p-6">
                <div>
                    <h1 class="text-2xl font-bold text-slate-900">
                        Applicant Dashboard
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Track your applications, saved jobs, and profile progress.
                    </p>
                </div>

                <div class="mt-6 grid gap-5 md:grid-cols-3">
                    @include('backend.applicant.partials.stat-card', [
                        'label' => 'Applied Jobs',
                        'value' => $totalApplications ?? 0,
                    ])

                    @include('backend.applicant.partials.stat-card', [
                        'label' => 'Saved Jobs',
                        'value' => $savedJobs ?? 0,
                    ])

                    @include('backend.applicant.partials.stat-card', [
                        'label' => 'Shortlisted',
                        'value' => $shortlisted ?? 0,
                    ])
                </div>

                <div class="mt-6">
                    @include('backend.applicant.partials.recent-applications')
                </div>
            </section>
        </main>

    </div>

@endsection
