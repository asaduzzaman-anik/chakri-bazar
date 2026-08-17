@extends('backend.layouts.app')

@section('title', 'Company Profile - ChakriBazar')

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

                @if (blank($company->location) || blank($company->description))
                    <div class="mb-6 rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                        Tip: Add a clear company name, location, and short description so your job posts look trustworthy.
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

                        <textarea name="description" class="rich-text-editor">{{ old('description', $company->description) }}</textarea>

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
