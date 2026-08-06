@extends('backend.layouts.app')

@section('title', 'Applicants - ChakriBazar')

@section('content')

    <div class="min-h-screen bg-slate-100">
        @include('backend.employer.partials.sidebar')

        <main class="lg:pl-72">
            @include('backend.employer.partials.topbar')

            <section class="p-6">
                <div class="mb-6">
                    <h1 class="text-2xl font-bold text-slate-900">Applicants</h1>
                    <p class="mt-1 text-sm text-slate-600">
                        Review candidates who applied to your job posts.
                    </p>
                </div>

                <div class="card">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead>
                                <tr class="border-b border-slate-200 text-slate-500">
                                    <th class="py-3">Applicant</th>
                                    <th class="py-3">Job</th>
                                    <th class="py-3">Status</th>
                                    <th class="py-3">Resume</th>
                                    <th class="py-3">Cover Letter</th>
                                    <th class="py-3">Applied</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($applications as $application)
                                    <tr class="border-b border-slate-100">
                                        <td class="py-4">
                                            <p class="font-semibold text-slate-900">
                                                {{ $application->user->name ?? 'N/A' }}
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                {{ $application->user->email ?? 'N/A' }}
                                            </p>
                                        </td>

                                        <td class="py-4 text-slate-700">
                                            {{ $application->jobList->title ?? 'N/A' }}
                                        </td>

                                        <td class="py-4">
                                            <form method="POST"
                                                action="{{ route('employer.applications.status', $application) }}"
                                                class="flex items-center gap-2">

                                                @csrf
                                                @method('PATCH')

                                                <select name="status" onchange="this.form.submit()"
                                                    class="form-select w-fit">

                                                    <option value="applied" @selected($application->status === 'applied')>
                                                        Applied
                                                    </option>

                                                    <option value="shortlisted" @selected($application->status === 'shortlisted')>
                                                        Shortlisted
                                                    </option>

                                                    <option value="rejected" @selected($application->status === 'rejected')>
                                                        Rejected
                                                    </option>

                                                    <option value="hired" @selected($application->status === 'hired')>
                                                        Hired
                                                    </option>

                                                </select>

                                            </form>
                                        </td>

                                        <td class="py-4">
                                            @if ($application->resume_path)
                                                <a href="{{ asset('storage/' . $application->resume_path) }}"
                                                    target="_blank" class="font-semibold text-blue-600">
                                                    View Resume
                                                </a>
                                            @else
                                                <span class="text-slate-400">No resume</span>
                                            @endif
                                        </td>

                                        <td class="max-w-xs py-4 text-slate-600">
                                            @if ($application->cover_letter)
                                                <p class="line-clamp-3 text-sm">
                                                    {{ $application->cover_letter }}
                                                </p>
                                            @else
                                                <span class="text-slate-400">—</span>
                                            @endif
                                        </td>

                                        <td class="py-4 text-slate-600">
                                            {{ $application->created_at->format('d M Y') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-6 text-center text-slate-500">
                                            No applicants yet.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-6">
                        {{ $applications->links() }}
                    </div>
                </div>
            </section>
        </main>
    </div>

@endsection
