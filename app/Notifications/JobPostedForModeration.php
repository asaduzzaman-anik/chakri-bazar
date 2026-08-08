<?php

namespace App\Notifications;

use App\Models\JobList;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class JobPostedForModeration extends Notification implements ShouldQueue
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
        $this->job->loadMissing('company');

        $jobTitle = $this->job->title;
        $companyName = $this->job->company?->name ?? 'An employer';
        $appName = config('app.name', 'ChakriBazar');

        return (new MailMessage)
            ->subject("New job pending moderation: {$jobTitle}")
            ->greeting("Hello {$notifiable->name},")
            ->line("{$companyName} submitted a new job listing on {$appName}: {$jobTitle}.")
            ->action('Review moderation queue', route('admin.jobs.moderation.index'))
            ->line('Please approve or reject this listing when ready.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $this->job->loadMissing('company');

        $jobTitle = $this->job->title;
        $companyName = $this->job->company?->name ?? 'An employer';

        return [
            'type' => 'job_posted_for_moderation',
            'title' => 'New job awaiting moderation',
            'body' => "{$companyName} submitted {$jobTitle}.",
            'url' => route('admin.jobs.moderation.index'),
            'job_list_id' => $this->job->id,
            'company_id' => $this->job->company_id,
        ];
    }
}
