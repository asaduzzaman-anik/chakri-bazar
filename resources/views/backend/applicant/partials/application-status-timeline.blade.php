@php
    $statusEnum = \App\Enums\ApplicationStatus::tryFrom($status);
    $steps = $statusEnum?->timelineSteps() ?? [];
@endphp

@if ($steps !== [])
    <ol class="application-timeline" aria-label="Application status timeline">
        @foreach ($steps as $index => $step)
            <li @class([
                'application-timeline-step',
                'is-complete' => $step['state'] === 'complete',
                'is-current' => $step['state'] === 'current',
                'is-upcoming' => $step['state'] === 'upcoming',
                'is-rejected' => $step['state'] === 'rejected',
            ])>
                <span class="application-timeline-dot" aria-hidden="true"></span>
                <span class="application-timeline-label">{{ $step['label'] }}</span>

                @if ($index < count($steps) - 1)
                    <span class="application-timeline-connector" aria-hidden="true"></span>
                @endif
            </li>
        @endforeach
    </ol>
@endif
