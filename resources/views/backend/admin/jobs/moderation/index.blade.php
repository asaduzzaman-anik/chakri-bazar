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
                        Review employer job posts and approve or reject them.
                    </p>
                </div>

                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-green-100 px-4 py-3 text-sm font-medium text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="card">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="py-3">Job</th>
                                    <th class="py-3">Company</th>
                                    <th class="py-3">Category</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3">Submitted</th>
                                    <th class="py-3 text-right">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($jobs as $job)
                                    <tr class="border-b border-slate-100 align-top">
                                        <td class="py-4">
                                            <p class="font-semibold text-slate-900">
                                                {{ $job->title }}
                                            </p>

                                            <p class="mt-1 text-xs text-slate-500">
                                                {{ $job->location }} · {{ ucfirst($job->job_type) }}
                                            </p>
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
                                            @elseif ($job->status === 'pending')
                                                <span class="badge-warning">Pending</span>
                                            @elseif ($job->status === 'rejected')
                                                <span class="badge-danger">Rejected</span>
                                            @else
                                                <span
                                                    class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-700">
                                                    {{ ucfirst($job->status) }}
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $job->created_at->format('d M Y') }}
                                        </td>

                                        <td class="py-4">
                                            <div class="flex justify-end gap-2">

                                                <a href="{{ route('jobs.show', $job->slug) }}" target="_blank"
                                                    class="btn-secondary">
                                                    View
                                                </a>

                                                @if ($job->status !== 'active')
                                                    <form method="POST" action="{{ route('admin.jobs.approve', $job) }}">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit" class="btn-primary">
                                                            Approve
                                                        </button>
                                                    </form>
                                                @endif

                                                @if ($job->status !== 'rejected')
                                                    <form method="POST" action="{{ route('admin.jobs.reject', $job) }}">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit" class="btn-danger">
                                                            Reject
                                                        </button>
                                                    </form>
                                                @endif

                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-500">
                                            No job posts found.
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
