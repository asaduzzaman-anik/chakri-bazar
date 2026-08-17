@extends('backend.layouts.app')

@section('title', 'Featured Jobs - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.admin.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.admin.partials.topbar')

            <section class="p-6">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Featured Jobs
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Pin active jobs to the homepage Featured Jobs section and boost them on the job board.
                    </p>
                </div>

                <form method="GET" action="{{ route('admin.jobs.featured.index') }}" class="card mb-6">
                    <div class="grid gap-4 md:grid-cols-4">
                        <input type="text" name="search" value="{{ request('search') }}"
                            class="form-input md:col-span-2"
                            placeholder="Search by job title or company name">

                        <select name="featured" class="form-input">
                            <option value="">All active jobs</option>
                            <option value="1" @selected(request('featured') === '1')>Featured only</option>
                            <option value="0" @selected(request('featured') === '0')>Not featured</option>
                        </select>

                        <div class="flex gap-3">
                            <button type="submit" class="btn-primary w-full">
                                Filter
                            </button>

                            <a href="{{ route('admin.jobs.featured.index') }}" class="btn-secondary w-full">
                                Reset
                            </a>
                        </div>
                    </div>
                </form>

                <div class="card">
                    <div class="mb-5 flex items-center justify-between">
                        <p class="text-sm text-slate-600">
                            Showing <strong>{{ $jobs->total() }}</strong> active jobs
                        </p>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="py-3">Job Title</th>
                                    <th class="py-3">Company</th>
                                    <th class="py-3">Category</th>
                                    <th class="py-3">Featured</th>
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
                                            {{ $job->company->name ?? 'N/A' }}
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $job->category->name ?? 'N/A' }}
                                        </td>

                                        <td class="py-4">
                                            @if ($job->isCurrentlyFeatured())
                                                <span class="badge-featured">Featured</span>
                                            @else
                                                <span
                                                    class="rounded-full bg-slate-100 px-3 py-1 text-xs font-semibold text-slate-600">
                                                    Not featured
                                                </span>
                                            @endif
                                        </td>

                                        <td class="py-4">
                                            <form method="POST" action="{{ route('admin.jobs.feature', $job) }}">
                                                @csrf
                                                @method('PATCH')

                                                <button type="submit"
                                                    class="font-semibold {{ $job->isCurrentlyFeatured() ? 'text-amber-600' : 'text-blue-600' }}">
                                                    {{ $job->isCurrentlyFeatured() ? 'Unfeature' : 'Feature' }}
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="py-8 text-center text-slate-500">
                                            No active jobs found.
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
