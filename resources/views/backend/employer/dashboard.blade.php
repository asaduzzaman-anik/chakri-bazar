@extends('backend.layouts.app')

@section('title', 'Employer Dashboard - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.employer.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.employer.partials.topbar')

            <section class="p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Employer Dashboard
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Manage your job posts and applicants.
                    </p>
                </div>

                @if (!$company)
                    <div class="mb-6 rounded-xl bg-yellow-100 px-4 py-3 text-sm font-medium text-yellow-800">
                        You need to create a company profile before posting jobs.
                    </div>
                @endif

                <div class="grid gap-5 md:grid-cols-3">
                    <x-stat-card label="Total Jobs" :value="$totalJobs" icon-bg="bg-sky-100">
                        <x-slot:icon>
                            <x-icons.jobs class="text-sky-600" />
                        </x-slot:icon>
                    </x-stat-card>

                    <x-stat-card label="Active Jobs" :value="$activeJobs" icon-bg="bg-green-100">
                        <x-slot:icon>
                            <x-icons.active class="text-green-600" />
                        </x-slot:icon>
                    </x-stat-card>

                    <x-stat-card label="Total Applicants" :value="$totalApplicants" icon-bg="bg-emerald-100">
                        <x-slot:icon>
                            <x-icons.users class="text-emerald-600" />
                        </x-slot:icon>
                    </x-stat-card>
                </div>

                <div class="card mt-6">
                    <div class="mb-5 flex items-center justify-between">
                        <h2 class="text-lg font-bold text-slate-900">
                            Recent Jobs
                        </h2>

                        <a href="{{ route('employer.jobs.index') }}" class="text-sm font-semibold text-blue-600">
                            View All
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="py-3">Title</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3">Deadline</th>
                                    <th class="py-3">Applications</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($recentJobs as $job)
                                    <tr class="border-b border-slate-100">
                                        <td class="py-4 font-medium text-slate-900">
                                            {{ $job->title }}
                                        </td>

                                        <td class="py-4">
                                            <span class="badge-warning">
                                                {{ ucfirst($job->status) }}
                                            </span>
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $job->deadline ? $job->deadline->format('d M Y') : 'N/A' }}
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $job->applications()->count() }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="py-6 text-center text-slate-500">
                                            No jobs posted yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </main>

    </div>

@endsection
