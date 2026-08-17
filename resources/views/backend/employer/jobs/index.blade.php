@extends('backend.layouts.app')

@section('title', 'Manage Jobs - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.employer.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.employer.partials.topbar')

            <section class="p-6">

                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">
                            Manage Jobs
                        </h1>

                        <p class="mt-1 text-sm text-slate-600">
                            View and manage all jobs posted by your company.
                        </p>
                    </div>

                    {{-- <a href="{{ route('employer.jobs.create') }}" class="btn-primary">
                        Post New Job
                    </a> --}}
                </div>

                <div class="card">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="py-3">Job Title</th>
                                    <th class="py-3">Category</th>
                                    <th class="py-3">Type</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3">Featured</th>
                                    <th class="py-3">Deadline</th>
                                    <th class="py-3">Applications</th>
                                    <th class="py-3">Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($jobs as $job)
                                    <tr class="border-b border-slate-100">
                                        <td class="py-4 font-semibold text-slate-900">
                                            {{ $job->title }}
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $job->category->name ?? 'N/A' }}
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ ucfirst($job->job_type) }}
                                        </td>

                                        <td class="py-4">
                                            @if ($job->status === 'active')
                                                <span class="badge-success">Active</span>
                                            @elseif ($job->status === 'pending')
                                                <span class="badge-warning">Pending</span>
                                            @elseif ($job->status === 'rejected')
                                                <span class="badge-danger">Rejected</span>
                                            @elseif ($job->status === 'closed')
                                                <span
                                                    class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                                    Closed
                                                </span>
                                            @else
                                                <span
                                                    class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                                    {{ ucfirst($job->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-4">
                                            @if ($job->isCurrentlyFeatured())
                                                <span class="badge-featured">Featured</span>
                                            @else
                                                <span class="text-xs text-slate-400">—</span>
                                            @endif
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $job->deadline ? $job->deadline->format('d M Y') : 'N/A' }}
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $job->applications_count ?? $job->applications()->count() }}
                                        </td>

                                        <td class="py-4">
                                            <div class="flex flex-wrap justify-start gap-3">

                                                <a href="{{ route('jobs.show', $job->slug) }}" target="_blank"
                                                    class="font-semibold text-blue-600">
                                                    View
                                                </a>

                                                <a href="{{ route('employer.jobs.edit', $job) }}"
                                                    class="font-semibold text-emerald-600">
                                                    Edit
                                                </a>

                                                @if ($job->status === 'active')
                                                    <form method="POST" action="{{ route('employer.jobs.feature', $job) }}">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                            class="font-semibold {{ $job->isCurrentlyFeatured() ? 'text-amber-600' : 'text-indigo-600' }}">
                                                            {{ $job->isCurrentlyFeatured() ? 'Unfeature' : 'Feature' }}
                                                        </button>
                                                    </form>

                                                    <form method="POST" action="{{ route('employer.jobs.close', $job) }}">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="button"
                                                            class="font-semibold text-amber-600"
                                                            data-delete-trigger
                                                            data-delete-title="Close Job Post"
                                                            data-delete-message="Close {{ $job->title }}? It will no longer appear on the public job board."
                                                            data-delete-confirm="Close Job">
                                                            Close
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($job->status === 'closed')
                                                    <form method="POST" action="{{ route('employer.jobs.reopen', $job) }}">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="button"
                                                            class="font-semibold text-indigo-600"
                                                            data-delete-trigger
                                                            data-delete-title="Reopen Job Post"
                                                            data-delete-message="Reopen {{ $job->title }}? It will be submitted for admin approval before going live again."
                                                            data-delete-confirm="Reopen Job">
                                                            Reopen
                                                        </button>
                                                    </form>
                                                @endif

                                                <form method="POST" action="{{ route('employer.jobs.destroy', $job) }}">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="button" class="font-semibold text-red-600"
                                                        data-delete-trigger
                                                        data-delete-title="Delete Job Post"
                                                        data-delete-message="Are you sure you want to delete {{ $job->title }}? This action cannot be undone.">
                                                        Delete
                                                    </button>
                                                </form>

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-8 text-center text-slate-500">
                                            No jobs posted yet.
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
