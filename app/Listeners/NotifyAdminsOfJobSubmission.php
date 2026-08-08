<?php

namespace App\Listeners;

use App\Enums\Role;
use App\Events\JobListSubmitted;
use App\Models\User;
use App\Notifications\JobPostedForModeration;
use Illuminate\Support\Facades\Notification;

class NotifyAdminsOfJobSubmission
{
    public function handle(JobListSubmitted $event): void
    {
        $admins = User::query()
            ->where('role', Role::Admin->value)
            ->get();

        if ($admins->isEmpty()) {
            return;
        }

        Notification::send(
            $admins,
            (new JobPostedForModeration($event->job))->afterCommit()
        );
    }
}
