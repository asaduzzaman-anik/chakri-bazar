@extends('backend.layouts.app')

@section('title', 'Reports & Analytics - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.admin.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.admin.partials.topbar')

            <section class="p-6">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Reports & Analytics
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Monitor platform users, jobs, applications, and employer activity.
                    </p>
                </div>

                <div class="grid gap-5 md:grid-cols-2 xl:grid-cols-4">
                    <x-stat-card label="Total Users" :value="$stats['total_users']" icon-bg="bg-blue-100">
                        <x-slot:icon>
                            <x-icons.users class="text-blue-600" />
                        </x-slot:icon>
                    </x-stat-card>

                    <x-stat-card label="Applicants" :value="$stats['total_applicants']" icon-bg="bg-emerald-100">
                        <x-slot:icon>
                            <x-icons.user class="text-emerald-600" />
                        </x-slot:icon>
                    </x-stat-card>

                    <x-stat-card label="Employers" :value="$stats['total_employers']" icon-bg="bg-violet-100">
                        <x-slot:icon>
                            <x-icons.briefcase class="text-violet-600" />
                        </x-slot:icon>
                    </x-stat-card>

                    <x-stat-card label="Companies" :value="$stats['total_companies']" icon-bg="bg-indigo-100">
                        <x-slot:icon>
                            <x-icons.building class="text-indigo-600" />
                        </x-slot:icon>
                    </x-stat-card>

                    <x-stat-card label="Total Jobs" :value="$stats['total_jobs']" icon-bg="bg-sky-100">
                        <x-slot:icon>
                            <x-icons.jobs class="text-sky-600" />
                        </x-slot:icon>
                    </x-stat-card>

                    <x-stat-card label="Active Jobs" :value="$stats['active_jobs']" icon-bg="bg-green-100">
                        <x-slot:icon>
                            <x-icons.active class="text-green-600" />
                        </x-slot:icon>
                    </x-stat-card>

                    <x-stat-card label="Closed Jobs" :value="$stats['closed_jobs']" icon-bg="bg-amber-100">
                        <x-slot:icon>
                            <x-icons.closed class="text-amber-600" />
                        </x-slot:icon>
                    </x-stat-card>

                    <x-stat-card label="Applications" :value="$stats['total_applications']" icon-bg="bg-teal-100">
                        <x-slot:icon>
                            <x-icons.applications class="text-teal-600" />
                        </x-slot:icon>
                    </x-stat-card>
                </div>

                <div class="mt-6 grid gap-6 xl:grid-cols-2">

                    <div class="card">
                        <h2 class="mb-5 text-lg font-bold text-slate-900">
                            Jobs by Status
                        </h2>

                        <div class="space-y-3">
                            @forelse ($jobsByStatus as $item)
                                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                                    <span class="font-medium text-slate-700">
                                        {{ ucfirst($item->status) }}
                                    </span>

                                    <span class="font-bold text-slate-900">
                                        {{ $item->total }}
                                    </span>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">No job data available.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="card">
                        <h2 class="mb-5 text-lg font-bold text-slate-900">
                            Users by Role
                        </h2>

                        <div class="space-y-3">
                            @forelse ($usersByRole as $item)
                                <div class="flex items-center justify-between rounded-xl bg-slate-50 px-4 py-3">
                                    <span class="font-medium text-slate-700">
                                        {{ ucfirst($item->role) }}
                                    </span>

                                    <span class="font-bold text-slate-900">
                                        {{ $item->total }}
                                    </span>
                                </div>
                            @empty
                                <p class="text-sm text-slate-500">No user data available.</p>
                            @endforelse
                        </div>
                    </div>

                </div>

                <div class="mt-6 grid gap-6 xl:grid-cols-2">

                    <div class="card">
                        <h2 class="mb-5 text-lg font-bold text-slate-900">
                            Top Companies by Job Posts
                        </h2>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="border-b border-slate-200 text-slate-500">
                                        <th class="py-3">Company</th>
                                        <th class="py-3">Location</th>
                                        <th class="py-3 text-right">Jobs</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($topCompanies as $company)
                                        <tr class="border-b border-slate-100">
                                            <td class="py-4 font-semibold text-slate-900">
                                                {{ $company->name }}
                                            </td>

                                            <td class="py-4 text-slate-600">
                                                {{ $company->location ?? 'N/A' }}
                                            </td>

                                            <td class="py-4 text-right font-bold text-slate-900">
                                                {{ $company->job_lists_count }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-6 text-center text-slate-500">
                                                No company data found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="card">
                        <h2 class="mb-5 text-lg font-bold text-slate-900">
                            Top Jobs by Applications
                        </h2>

                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-sm">
                                <thead>
                                    <tr class="border-b border-slate-200 text-slate-500">
                                        <th class="py-3">Job</th>
                                        <th class="py-3">Company</th>
                                        <th class="py-3 text-right">Applications</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @forelse ($topJobs as $job)
                                        <tr class="border-b border-slate-100">
                                            <td class="py-4 font-semibold text-slate-900">
                                                {{ $job->title }}
                                            </td>

                                            <td class="py-4 text-slate-600">
                                                {{ $job->company->name ?? 'N/A' }}
                                            </td>

                                            <td class="py-4 text-right font-bold text-slate-900">
                                                {{ $job->applications_count }}
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="3" class="py-6 text-center text-slate-500">
                                                No application data found.
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>

            </section>
        </main>

    </div>

@endsection
