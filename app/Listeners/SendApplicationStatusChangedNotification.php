<?php

namespace App\Listeners;

use App\Events\JobApplicationStatusChanged;
use App\Notifications\ApplicationStatusUpdated;

class SendApplicationStatusChangedNotification
{
    public function handle(JobApplicationStatusChanged $event): void
    {
        $event->application->loadMissing('user');

        $event->application->user?->notify(
            (new ApplicationStatusUpdated(
                $event->application,
                $event->previousStatus,
            ))->afterCommit()
        );
    }
}
