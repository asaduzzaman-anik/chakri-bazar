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
                        View all jobs you have applied for.
                    </p>
                </div>

                <div class="card">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="py-3">Job</th>
                                    <th class="py-3">Company</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3">Applied Date</th>
                                    <th class="py-3 text-right">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($applications as $application)
                                    <tr class="border-b border-slate-100">
                                        <td class="py-4 font-medium text-slate-900">
                                            {{ $application->jobList->title ?? 'N/A' }}
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $application->jobList->company->name ?? 'N/A' }}
                                        </td>

                                        <td class="py-4">
                                            <span class="badge-warning">
                                                {{ ucfirst($application->status) }}
                                            </span>
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $application->created_at->format('d M Y') }}
                                        </td>

                                        <td class="py-4 text-right">
                                            @if ($application->jobList)
                                                <a href="{{ route('jobs.show', $application->jobList->slug) }}"
                                                    class="font-semibold text-blue-600">
                                                    View Job
                                                </a>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-6 text-center text-slate-500">
                                            You have not applied for any jobs yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $applications->links() }}
                    </div>
                </div>
            </section>
        </main>

    </div>

@endsection
