@extends('backend.layouts.app')

@section('title', 'Company Profile - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">
        @include('backend.employer.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.employer.partials.topbar')

            <section class="p-6">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">Company Profile</h1>
                        <p class="mt-1 text-sm text-slate-600">Your company information shown to applicants.</p>
                    </div>

                    <a href="{{ route('employer.company-profile.edit') }}" class="btn-primary">
                        {{ $company ? 'Edit Company' : 'Create Company' }}
                    </a>
                </div>

                @if (!$company)
                    <div class="card text-center">
                        <h3 class="text-lg font-bold text-slate-900">No company profile created yet</h3>
                        <p class="mt-2 text-slate-600">Create a company profile before posting jobs.</p>
                    </div>
                @else
                    <div class="grid gap-6 lg:grid-cols-3">
                        <div class="card lg:col-span-2">
                            <h2 class="text-xl font-bold text-slate-900">{{ $company->name }}</h2>

                            <div class="mt-5 space-y-4">
                                <div>
                                    <p class="text-sm text-slate-500">Website</p>
                                    <p class="font-semibold text-slate-900">
                                        {{ $company->website ?? 'Not provided' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-slate-500">Location</p>
                                    <p class="font-semibold text-slate-900">
                                        {{ $company->location ?? 'Not provided' }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-slate-500">Description</p>
                                    <p class="mt-1 text-slate-700">
                                        @if (isset($company->description) && !empty($company->description))
                                            {!! $company->description !!}
                                        @else
                                            Not provided
                                        @endif
                                    </p>
                                </div>
                            </div>
                        </div>

                        <div class="card">
                            <h2 class="mb-4 text-lg font-bold text-slate-900">Logo</h2>

                            @if ($company->logo)
                                <img src="{{ asset('storage/' . $company->logo) }}"
                                    class="h-32 w-32 rounded-2xl border border-slate-200 object-cover"
                                    alt="{{ $company->name }}">
                            @else
                                <p class="text-sm text-slate-600">No logo uploaded.</p>
                            @endif
                        </div>
                    </div>
                @endif
            </section>
        </main>
    </div>

@endsection
