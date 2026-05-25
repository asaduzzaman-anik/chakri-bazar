@extends('frontend.layouts.app')

@section('title', 'Browse Jobs')

@section('content')

    @include('frontend.partials.job-search')

    <section class="mx-auto grid max-w-7xl gap-8 px-6 py-10 lg:grid-cols-4">

        <aside>
            @include('frontend.partials.job-filters')
        </aside>

        <main class="lg:col-span-3">

            <div class="mb-5 flex items-center justify-between">
                <p class="text-sm text-slate-600">
                    Showing <strong>{{ $jobs->total() }}</strong> jobs
                </p>
            </div>

            <div class="space-y-5">
                @forelse ($jobs as $job)
                    @include('frontend.partials.job-card', ['job' => $job])
                @empty
                    <div class="card text-center">
                        <h3 class="text-lg font-bold text-slate-900">
                            No jobs found
                        </h3>

                        <p class="mt-2 text-slate-600">
                            Try changing your search or filters.
                        </p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $jobs->links() }}
            </div>

        </main>

    </section>

@endsection
