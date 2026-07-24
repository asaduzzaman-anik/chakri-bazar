@extends('backend.layouts.app')

@section('title', 'Job Moderation - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.admin.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.admin.partials.topbar')

            <section class="p-6">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Job Moderation
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Review pending job posts before they appear on the public board.
                    </p>
                </div>

                <form method="GET" action="{{ route('admin.jobs.moderation.index') }}" class="card mb-6">
                    <div class="grid gap-4 md:grid-cols-3">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-input md:col-span-2"
                            placeholder="Search by job title or company name">

                        <div class="flex gap-3">
                            <button type="submit" class="btn-primary w-full">
                                Search
                            </button>

                            <a href="{{ route('admin.jobs.moderation.index') }}" class="btn-secondary w-full">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

                <div class="card">
                    <div class="mb-5 flex items-center justify-between">
                        <p class="text-sm text-slate-600">
                            Showing <strong>{{ $jobs->total() }}</strong> pending jobs
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="py-3">Job Title</th>
                                    <th class="py-3">Company</th>
                                    <th class="py-3">Category</th>
                                    <th class="py-3">Type</th>
                                    <th class="py-3">Submitted</th>
                                    <th class="py-3">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($jobs as $job)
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

                                        <td class="py-4 text-slate-600">
                                            {{ ucfirst($job->job_type) }}
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $job->created_at->format('d M Y') }}
                                        </td>

                                        <td class="py-4">
                                            <div class="flex flex-wrap items-center gap-3">
                                                <a href="{{ route('jobs.show', $job->slug) }}" target="_blank"
                                                    class="font-semibold text-blue-600">
                                                    Preview
                                                </a>

                                                <form method="POST"
                                                    action="{{ route('admin.jobs.approve', $job) }}">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="button"
                                                        class="font-semibold text-emerald-600"
                                                        data-delete-trigger
                                                        data-delete-title="Approve Job"
                                                        data-delete-message="Approve {{ $job->title }}? It will become visible on the public job board."
                                                        data-delete-confirm="Approve">
                                                        Approve
                                                    </button>
                                                </form>

                                                <form method="POST"
                                                    action="{{ route('admin.jobs.reject', $job) }}">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="button"
                                                        class="font-semibold text-red-600"
                                                        data-delete-trigger
                                                        data-delete-title="Reject Job"
                                                        data-delete-message="Reject {{ $job->title }}? The employer can edit and resubmit it later."
                                                        data-delete-confirm="Reject">
                                                        Reject
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-500">
                                            No pending jobs waiting for review.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $jobs->links() }}
                    </div>
                </div>

            </section>
        </main>

    </div>

@endsection
