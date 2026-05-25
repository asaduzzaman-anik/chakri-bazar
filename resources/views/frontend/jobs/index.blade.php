@extends('layouts.app')

@section('title', 'Browse Jobs')

@section('content')

    @include('frontend.partials.job-search')

    <section class="mx-auto grid max-w-7xl gap-8 px-6 py-10 lg:grid-cols-4">

        <aside>
            @include('frontend.partials.job-filters')
        </aside>

        <main class="space-y-5 lg:col-span-3">

            @foreach ($jobs as $job)
                @include('frontend.partials.job-card')
            @endforeach

            @include('frontend.partials.pagination')

        </main>

    </section>

@endsection
