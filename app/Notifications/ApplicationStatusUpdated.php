<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationStatusUpdated extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public JobApplication $application,
        public string $previousStatus,
    ) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->application->loadMissing('jobList');

        $jobTitle = $this->application->jobList?->title ?? 'a job';
        $statusLabel = ucfirst($this->application->status);
        $appName = config('app.name', 'ChakriBazar');

        return (new MailMessage)
            ->subject("Application update: {$jobTitle}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your application for {$jobTitle} on {$appName} was updated to {$statusLabel}.")
            ->action('View my applications', route('applicant.applications.index'))
            ->line('Sign in to your applicant dashboard for more details.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $this->application->loadMissing('jobList');

        $jobTitle = $this->application->jobList?->title ?? 'a job';
        $statusLabel = ucfirst($this->application->status);

        return [
            'type' => 'application_status_updated',
            'title' => 'Application status updated',
            'body' => "Your application for {$jobTitle} is now {$statusLabel}.",
            'url' => route('applicant.applications.index'),
            'application_id' => $this->application->id,
            'job_list_id' => $this->application->job_list_id,
            'previous_status' => $this->previousStatus,
            'status' => $this->application->status,
        ];
    }
}
