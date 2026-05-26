@extends('backend.layouts.app')

@section('title', 'Post Job - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.employer.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.employer.partials.topbar')

            <section class="p-6">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Post New Job
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Create a new job post for applicants. It will be reviewed by admin before going live.
                    </p>
                </div>

                <form method="POST" action="{{ route('employer.jobs.store') }}" class="card space-y-6">
                    @csrf

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="form-label">Job Title</label>
                            <input type="text" name="title" value="{{ old('title') }}" class="form-input"
                                placeholder="Laravel Developer">

                            @error('title')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Category</label>
                            <select name="category_id" class="form-select">
                                <option value="">Select Category</option>

                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>

                            @error('category_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="form-label">Location</label>
                            <input type="text" name="location" value="{{ old('location') }}" class="form-input"
                                placeholder="Dhaka / Remote">

                            @error('location')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Job Type</label>
                            <select name="job_type" class="form-select">
                                <option value="">Select Type</option>
                                <option value="full-time" @selected(old('job_type') === 'full-time')>Full-time</option>
                                <option value="part-time" @selected(old('job_type') === 'part-time')>Part-time</option>
                                <option value="remote" @selected(old('job_type') === 'remote')>Remote</option>
                                <option value="internship" @selected(old('job_type') === 'internship')>Internship</option>
                                <option value="contract" @selected(old('job_type') === 'contract')>Contract</option>
                            </select>

                            @error('job_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-3">
                        <div>
                            <label class="form-label">Salary Range</label>
                            <input type="text" name="salary_range" value="{{ old('salary_range') }}" class="form-input"
                                placeholder="৳35k - ৳60k">

                            @error('salary_range')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Experience</label>
                            <input type="text" name="experience" value="{{ old('experience') }}" class="form-input"
                                placeholder="1-3 Years">

                            @error('experience')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Deadline</label>
                            <input type="date" name="deadline" value="{{ old('deadline') }}" class="form-input">

                            @error('deadline')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label">
                            Job Description
                        </label>

                        <input id="description" type="hidden" name="description" value="{{ old('description') }}">

                        <trix-editor input="description" class="trix-editor-custom">
                        </trix-editor>

                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">
                            Responsibilities
                        </label>

                        <input id="responsibilities" type="hidden" name="responsibilities"
                            value="{{ old('responsibilities') }}">

                        <trix-editor input="responsibilities" class="trix-editor-custom">
                        </trix-editor>

                        @error('responsibilities')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">
                            Requirements
                        </label>

                        <input id="requirements" type="hidden" name="requirements" value="{{ old('requirements') }}">

                        <trix-editor input="requirements" class="trix-editor-custom">
                        </trix-editor>

                        @error('requirements')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('employer.jobs.index') }}" class="btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn-primary">
                            Submit Job
                        </button>
                    </div>

                </form>

            </section>
        </main>

    </div>

@endsection
