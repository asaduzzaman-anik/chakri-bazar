@extends('backend.layouts.app')

@section('title', 'Saved Jobs - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.applicant.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.applicant.partials.topbar')

            <section class="p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Saved Jobs
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Jobs you saved for later.
                    </p>
                </div>

                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-green-100 px-4 py-3 text-sm font-medium text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="space-y-5">
                    @forelse ($savedJobs as $savedJob)
                        <div class="card">
                            <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                                <div>
                                    <h3 class="text-lg font-bold text-slate-900">
                                        {{ $savedJob->jobList->title ?? 'N/A' }}
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $savedJob->jobList->company->name ?? 'N/A' }}
                                    </p>

                                    <p class="mt-3 text-sm text-slate-600">
                                        {{ $savedJob->jobList->location ?? 'N/A' }}
                                    </p>
                                </div>

                                <div class="flex gap-3">
                                    @if ($savedJob->jobList)
                                        <a href="{{ route('jobs.show', $savedJob->jobList->slug) }}" class="btn-primary">
                                            View
                                        </a>
                                    @endif

                                    <form method="POST" action="{{ route('applicant.saved-jobs.destroy', $savedJob) }}">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit" class="btn-secondary">
                                            Remove
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="card text-center">
                            <p class="text-slate-500">
                                You have not saved any jobs yet.
                            </p>
                        </div>
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $savedJobs->links() }}
                </div>
            </section>
        </main>

    </div>

@endsection
