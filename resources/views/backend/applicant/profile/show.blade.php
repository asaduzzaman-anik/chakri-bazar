@extends('backend.layouts.app')

@section('title', 'My Profile - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">
        @include('backend.applicant.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.applicant.partials.topbar')

            <section class="p-6">
                <div class="mb-6 flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-slate-900">My Profile</h1>
                        <p class="mt-1 text-sm text-slate-600">Your applicant profile details.</p>
                    </div>

                    <a href="{{ route('applicant.profile.edit') }}" class="btn-primary">
                        {{ $profile ? 'Edit Profile' : 'Create Profile' }}
                    </a>
                </div>

                @if (!$profile)
                    <div class="card text-center">
                        <h3 class="text-lg font-bold text-slate-900">No profile created yet</h3>
                        <p class="mt-2 text-slate-600">Create your profile and upload your resume.</p>
                    </div>
                @else
                    <div class="grid gap-6 lg:grid-cols-3">
                        <div class="card lg:col-span-2 space-y-5">
                            <div>
                                <p class="text-sm text-slate-500">Phone</p>
                                <p class="font-semibold text-slate-900">{{ $profile->phone ?? 'Not provided' }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-slate-500">Address</p>
                                <p class="font-semibold text-slate-900">{{ $profile->address ?? 'Not provided' }}</p>
                            </div>

                            <div>
                                <p class="text-sm text-slate-500">Skills</p>
                                <p class="mt-1 text-slate-700">
                                    @if (isset($profile->skills) && !empty($profile->skills))
                                        {!! $profile->skills !!}
                                    @else
                                        Not provided
                                    @endif
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-slate-500">Experience</p>
                                <p class="mt-1 text-slate-700">
                                    @if (isset($profile->experience) && !empty($profile->experience))
                                        {!! $profile->experience !!}
                                    @else
                                        Not provided
                                    @endif
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-slate-500">Education</p>
                                <p class="mt-1 text-slate-700">
                                    @if (isset($profile->education) && !empty($profile->education))
                                        {!! $profile->education !!}
                                    @else
                                        Not provided
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="card">
                            <h2 class="mb-4 text-lg font-bold text-slate-900">Resume</h2>

                            @if ($profile->resume_path)
                                <a href="{{ asset('storage/' . $profile->resume_path) }}" target="_blank"
                                    class="btn-secondary w-full">
                                    View Current Resume
                                </a>
                            @else
                                <p class="mb-4 text-sm text-slate-600">No resume uploaded yet.</p>
                            @endif

                            <form method="POST" action="{{ route('applicant.profile.update') }}"
                                enctype="multipart/form-data" class="mt-4 space-y-3">
                                @csrf
                                @method('PUT')

                                <div>
                                    <label for="resume" class="form-label">
                                        {{ $profile->resume_path ? 'Replace Resume' : 'Upload Resume' }}
                                    </label>
                                    <input id="resume" type="file" name="resume" required
                                        accept=".pdf,.doc,.docx,application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document"
                                        class="form-input">
                                    <p class="mt-1 text-xs text-slate-500">
                                        PDF, DOC, or DOCX. Max 2MB.
                                    </p>

                                    @error('resume')
                                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="btn-primary w-full">
                                    {{ $profile->resume_path ? 'Update Resume' : 'Upload Resume' }}
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </section>
        </main>
    </div>

@endsection
