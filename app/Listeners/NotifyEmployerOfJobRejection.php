<?php

namespace App\Listeners;

use App\Events\JobListRejected;
use App\Notifications\JobRejected;

class NotifyEmployerOfJobRejection
{
    public function handle(JobListRejected $event): void
    {
        $event->job->loadMissing('company.user');

        $event->job->company?->user?->notify(
            (new JobRejected($event->job))->afterCommit()
        );
    }
}
