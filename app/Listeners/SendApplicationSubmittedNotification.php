<?php

namespace App\Listeners;

use App\Events\JobApplicationSubmitted;
use App\Notifications\ApplicationSubmitted;

class SendApplicationSubmittedNotification
{
    public function handle(JobApplicationSubmitted $event): void
    {
        $event->application->loadMissing(['jobList.company.user', 'user']);

        $event->application->jobList?->company?->user?->notify(
            (new ApplicationSubmitted($event->application))->afterCommit()
        );
    }
}
