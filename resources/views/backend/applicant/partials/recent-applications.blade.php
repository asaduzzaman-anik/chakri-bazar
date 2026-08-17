<div class="card">
    <div class="mb-5 flex items-center justify-between">
        <h2 class="text-lg font-bold text-slate-900">
            Recent Applications
        </h2>

        <a href="{{ route('applicant.applications.index') }}" class="text-sm font-semibold text-blue-600">
            View All
        </a>
    </div>

    <div class="space-y-4">
        @forelse ($recentApplications ?? [] as $application)
            @php
                $statusEnum = \App\Enums\ApplicationStatus::tryFrom($application->status);
            @endphp

            <div class="rounded-xl border border-slate-100 px-4 py-3">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold text-slate-900">
                            {{ $application->jobList->title ?? 'N/A' }}
                        </p>
                        <p class="mt-1 text-sm text-slate-500">
                            {{ $application->jobList->company->name ?? 'N/A' }}
                            · {{ $application->created_at->format('d M Y') }}
                        </p>
                    </div>

                    @if ($statusEnum)
                        <span class="{{ $statusEnum->badgeClass() }}">
                            {{ $statusEnum->label() }}
                        </span>
                    @endif
                </div>

                <div class="mt-4">
                    @include('backend.applicant.partials.application-status-timeline', [
                        'status' => $application->status,
                    ])
                </div>
            </div>
        @empty
            <p class="py-6 text-center text-sm text-slate-500">
                No applications yet.
            </p>
        @endforelse
    </div>
</div>
