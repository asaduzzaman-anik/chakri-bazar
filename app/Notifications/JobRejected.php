<?php

namespace App\Notifications;

use App\Models\JobList;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JobRejected extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public JobList $job) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $jobTitle = $this->job->title;
        $appName = config('app.name', 'ChakriBazar');

        return (new MailMessage)
            ->subject("Job listing rejected: {$jobTitle}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your job listing \"{$jobTitle}\" on {$appName} was rejected by an admin.")
            ->action('Review job listing', route('employer.jobs.edit', $this->job))
            ->line('You can edit the listing and resubmit it for approval.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $jobTitle = $this->job->title;

        return [
            'type' => 'job_rejected',
            'title' => 'Job listing rejected',
            'body' => "Your listing \"{$jobTitle}\" was rejected. Edit and resubmit it for approval.",
            'url' => route('employer.jobs.edit', $this->job),
            'job_list_id' => $this->job->id,
            'company_id' => $this->job->company_id,
        ];
    }
}
