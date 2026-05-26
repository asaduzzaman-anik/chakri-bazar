@extends('backend.layouts.app')

@section('title', 'My Profile - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">

        @include('backend.applicant.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.applicant.partials.topbar')

            <section class="p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">
                        My Profile
                    </h1>

                    <p class="mt-1 text-sm text-slate-600">
                        Manage your personal information and resume.
                    </p>
                </div>

                @if (session('success'))
                    <div class="mb-5 rounded-xl bg-green-100 px-4 py-3 text-sm font-medium text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('applicant.profile.update') }}" enctype="multipart/form-data"
                    class="card space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="grid gap-5 md:grid-cols-2">
                        <div>
                            <label class="form-label">Phone</label>
                            <input type="text" name="phone" value="{{ old('phone', $profile->phone) }}"
                                class="form-input">

                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="form-label">Address</label>
                            <input type="text" name="address" value="{{ old('address', $profile->address) }}"
                                class="form-input">

                            @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label class="form-label">
                            Skills
                        </label>

                        <input id="skills" type="hidden" name="skills" value="{{ old('skills', $profile->skills) }}">

                        <trix-editor input="skills" class="trix-editor-custom">
                        </trix-editor>
                        @error('skills')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">
                            Experience
                        </label>

                        <input id="experience" type="hidden" name="experience"
                            value="{{ old('experience', $profile->experience) }}">

                        <trix-editor input="experience" class="trix-editor-custom">
                        </trix-editor>

                        @error('experience')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">
                            Education
                        </label>

                        <input id="education" type="hidden" name="education"
                            value="{{ old('education', $profile->education) }}">

                        <trix-editor input="education" class="trix-editor-custom">
                        </trix-editor>

                        @error('education')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="form-label">Resume</label>
                        <input type="file" name="resume" class="form-input">

                        @if ($profile->resume_path)
                            <p class="mt-2 text-sm text-slate-600">
                                Current resume:
                                <a href="{{ asset('storage/' . $profile->resume_path) }}" target="_blank"
                                    class="font-semibold text-blue-600">
                                    View Resume
                                </a>
                            </p>
                        @endif

                        @error('resume')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="btn-primary">
                            Save Profile
                        </button>
                    </div>

                </form>
            </section>
        </main>

    </div>

@endsection
