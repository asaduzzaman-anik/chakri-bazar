@extends('backend.layouts.app')

@section('title', 'Company Profile - ChakriBazar')
@if (session('warning'))
    <div class="mb-5 rounded-xl bg-yellow-100 px-4 py-3 text-sm font-medium text-yellow-800">
        {{ session('warning') }}
    </div>
@endif
@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.employer.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.employer.partials.topbar')

            <section class="p-6">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Company Profile
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Manage your company information shown to applicants.
                    </p>
                </div>

                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-green-100 px-4 py-3 text-sm font-medium text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('employer.company-profile.update') }}" enctype="multipart/form-data"
                    class="card space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="form-label">Company Name</label>
                            <input type="text" name="name" value="{{ old('name', $company->name) }}"
                                class="form-input">

                            @error('name')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Website</label>
                            <input type="url" name="website" value="{{ old('website', $company->website) }}"
                                class="form-input" placeholder="https://example.com">

                            @error('website')
                                <p class="mt-1 text-sm text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label">Location</label>
                        <input type="text" name="location" value="{{ old('location', $company->location) }}"
                            class="form-input" placeholder="Dhaka, Bangladesh">

                        @error('location')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">
                            Company Description
                        </label>

                        <input id="company_description" type="hidden" name="description"
                            value="{{ old('description', $company->description) }}">

                        <trix-editor input="company_description" class="trix-editor-custom">
                        </trix-editor>

                        @error('description')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">Company Logo</label>
                        <input type="file" name="logo" class="form-input">

                        @if ($company->logo)
                            <div class="mt-3 flex items-center gap-3">
                                <img src="{{ asset('storage/' . $company->logo) }}"
                                    class="h-14 w-14 rounded-xl border border-slate-200 object-cover"
                                    alt="{{ $company->name }}">

                                <a href="{{ asset('storage/' . $company->logo) }}" target="_blank"
                                    class="text-sm font-semibold text-blue-600">
                                    View Current Logo
                                </a>
                            </div>
                        @endif

                        @error('logo')
                            <p class="mt-1 text-sm text-red-600">
                                {{ $message }}
                            </p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('employer.dashboard') }}" class="btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn-primary">
                            Save Company Profile
                        </button>
                    </div>

                </form>

            </section>
        </main>

    </div>

@endsection
