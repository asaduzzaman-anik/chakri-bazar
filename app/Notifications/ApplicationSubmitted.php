<?php

namespace App\Notifications;

use App\Models\JobApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ApplicationSubmitted extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public JobApplication $application) {}

    /**
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $this->application->loadMissing(['user', 'jobList']);

        $applicantName = $this->application->user?->name ?? 'An applicant';
        $jobTitle = $this->application->jobList?->title ?? 'your job listing';
        $appName = config('app.name', 'ChakriBazar');

        return (new MailMessage)
            ->subject("New application for {$jobTitle}")
            ->greeting("Hello {$notifiable->name},")
            ->line("{$applicantName} just applied for {$jobTitle} on {$appName}.")
            ->action('Review applicants', route('employer.applicants.index'))
            ->line('Sign in to your employer dashboard to review the application.');
    }

    /**
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $this->application->loadMissing(['user', 'jobList']);

        $applicantName = $this->application->user?->name ?? 'An applicant';
        $jobTitle = $this->application->jobList?->title ?? 'your job listing';

        return [
            'type' => 'application_submitted',
            'title' => 'New application received',
            'body' => "{$applicantName} applied for {$jobTitle}.",
            'url' => route('employer.applicants.index'),
            'application_id' => $this->application->id,
            'job_list_id' => $this->application->job_list_id,
            'applicant_id' => $this->application->user_id,
        ];
    }
}
