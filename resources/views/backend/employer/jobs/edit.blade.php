@extends('backend.layouts.app')

@section('title', 'Edit Job - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.employer.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.employer.partials.topbar')

            <section class="p-6">

                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        Edit Job
                    </h1>
                </div>

                <form method="POST" action="{{ route('employer.jobs.update', $job) }}" class="card space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="form-label">Job Title</label>
                            <input type="text" name="title" value="{{ old('title', $job->title) }}" class="form-input"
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
                                    <option value="{{ $category->id }}" @selected(old('category_id', $job->category_id) == $category->id)>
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
                            <input type="text" name="location" value="{{ old('location', $job->location) }}"
                                class="form-input" placeholder="Dhaka / Remote">

                            @error('location')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Job Type</label>
                            <select name="job_type" class="form-select">
                                <option value="">Select Type</option>
                                <option value="full-time" @selected(old('job_type', $job->job_type) === 'full-time')>Full-time</option>
                                <option value="part-time" @selected(old('job_type', $job->job_type) === 'part-time')>Part-time</option>
                                <option value="remote" @selected(old('job_type', $job->job_type) === 'remote')>Remote</option>
                                <option value="internship" @selected(old('job_type', $job->job_type) === 'internship')>Internship</option>
                                <option value="contract" @selected(old('job_type', $job->job_type) === 'contract')>Contract</option>
                            </select>

                            @error('job_type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid gap-5 md:grid-cols-3">
                        <div>
                            <label class="form-label">Salary Range</label>
                            <input type="text" name="salary_range" value="{{ old('salary_range', $job->salary_range) }}"
                                class="form-input" placeholder="৳35k - ৳60k">

                            @error('salary_range')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Experience</label>
                            <input type="text" name="experience" value="{{ old('experience', $job->experience) }}"
                                class="form-input" placeholder="1-3 Years">

                            @error('experience')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Deadline</label>
                            <input type="date" name="deadline"
                                value="{{ old('deadline', $job->deadline->format('d-m-Y')) }}" class="form-input">

                            @error('deadline')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label">
                            Job Description
                        </label>

                        <textarea name="description" class="rich-text-editor">{{ old('description', $job->description) }}</textarea>

                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">
                            Responsibilities
                        </label>

                        <textarea name="responsibilities" class="rich-text-editor">{{ old('responsibilities', $job->responsibilities) }}</textarea>

                        @error('responsibilities')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">
                            Requirements
                        </label>

                        <textarea name="requirements" class="rich-text-editor">{{ old('requirements', $job->requirements) }}</textarea>

                        @error('requirements')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end gap-3">
                        <a href="{{ route('employer.jobs.index') }}" class="btn-secondary">
                            Cancel
                        </a>

                        <button type="submit" class="btn-primary">
                            Update Job
                        </button>
                    </div>

                </form>

            </section>
        </main>

    </div>

@endsection
