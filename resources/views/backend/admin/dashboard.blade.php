@extends('backend.layouts.app')

@section('title', 'Admin Dashboard - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.admin.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.admin.partials.topbar')

            <section class="p-6">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Admin Dashboard
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Monitor users, employers, jobs, and platform activity.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-5">
                    <x-stat-card label="Total Users" :value="$totalUsers" icon-bg="bg-blue-100">
                        <x-slot:icon>
                            <x-icons.users class="text-blue-600" />
                        </x-slot:icon>
                    </x-stat-card>

                    <x-stat-card label="Companies" :value="$totalCompanies" icon-bg="bg-indigo-100">
                        <x-slot:icon>
                            <x-icons.building class="text-indigo-600" />
                        </x-slot:icon>
                    </x-stat-card>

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

                    <x-stat-card label="Applications" :value="$totalApplications" icon-bg="bg-teal-100">
                        <x-slot:icon>
                            <x-icons.applications class="text-teal-600" />
                        </x-slot:icon>
                    </x-stat-card>
                </div>

                <div class="card mt-6">
                    <div class="mb-5 flex items-center justify-between">
                        <h2 class="text-lg font-bold text-slate-900">
                            Recent Jobs
                        </h2>

                        <a href="{{ route('admin.reports.index') }}" class="text-sm font-semibold text-blue-600">
                            View Reports
                        </a>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="py-3">Job</th>
                                    <th class="py-3">Company</th>
                                    <th class="py-3">Category</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3">Posted</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($recentJobs as $job)
                                    <tr class="border-b border-slate-100">
                                        <td class="py-4 font-semibold text-slate-900">
                                            {{ $job->title }}
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $job->company->name ?? 'N/A' }}
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $job->category->name ?? 'N/A' }}
                                        </td>

                                        <td class="py-4">
                                            @if ($job->status === 'active')
                                                <span class="badge-success">Active</span>
                                            @elseif ($job->status === 'closed')
                                                <span class="badge-warning">Closed</span>
                                            @elseif ($job->status === 'rejected')
                                                <span class="badge-danger">Rejected</span>
                                            @else
                                                <span class="badge-warning">{{ ucfirst($job->status) }}</span>
                                            @endif
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $job->created_at->format('d M Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-slate-500">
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
