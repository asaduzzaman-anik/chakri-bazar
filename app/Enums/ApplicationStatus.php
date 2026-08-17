<?php

namespace App\Enums;

enum ApplicationStatus: string
{
    case Applied = 'applied';
    case Shortlisted = 'shortlisted';
    case Rejected = 'rejected';
    case Hired = 'hired';

    public function label(): string
    {
        return match ($this) {
            self::Applied => 'Applied',
            self::Shortlisted => 'Shortlisted',
            self::Rejected => 'Rejected',
            self::Hired => 'Hired',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::Applied => 'badge-warning',
            self::Shortlisted => 'badge-success',
            self::Rejected => 'badge-danger',
            self::Hired => 'badge-featured',
        };
    }

    /**
     * @return list<array{key: string, label: string, state: 'complete'|'current'|'upcoming'|'rejected'}>
     */
    public function timelineSteps(): array
    {
        if ($this === self::Rejected) {
            return [
                ['key' => 'applied', 'label' => 'Applied', 'state' => 'complete'],
                ['key' => 'rejected', 'label' => 'Rejected', 'state' => 'rejected'],
            ];
        }

        $order = [self::Applied, self::Shortlisted, self::Hired];
        $currentIndex = match ($this) {
            self::Applied => 0,
            self::Shortlisted => 1,
            self::Hired => 2,
        };

        $steps = [];

        foreach ($order as $index => $status) {
            $state = match (true) {
                $index < $currentIndex => 'complete',
                $index === $currentIndex => 'current',
                default => 'upcoming',
            };

            $steps[] = [
                'key' => $status->value,
                'label' => $status->label(),
                'state' => $state,
            ];
        }

        return $steps;
    }
}
