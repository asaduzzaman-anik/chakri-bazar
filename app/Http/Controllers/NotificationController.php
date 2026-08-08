<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobList;
use App\Notifications\ApplicationStatusUpdated;
use App\Notifications\ApplicationSubmitted;
use App\Notifications\JobPostedForModeration;
use App\Notifications\JobRejected;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Notifications\DatabaseNotification;

class NotificationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();

        $notifications = $user->notifications()
            ->latest()
            ->limit(20)
            ->get()
            ->map(fn (DatabaseNotification $notification) => $this->transform($notification));

        return response()->json([
            'unread_count' => $user->unreadNotifications()->count(),
            'notifications' => $notifications,
        ]);
    }

    public function markAsRead(Request $request, string $id): JsonResponse
    {
        $notification = $request->user()
            ->notifications()
            ->whereKey($id)
            ->firstOrFail();

        $notification->markAsRead();

        return response()->json([
            'unread_count' => $request->user()->unreadNotifications()->count(),
            'notification' => $this->transform($notification->fresh()),
        ]);
    }

    public function markAllAsRead(Request $request): JsonResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return response()->json([
            'unread_count' => 0,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function transform(DatabaseNotification $notification): array
    {
        $data = $notification->data;
        $needsPresentation = blank($data['title'] ?? null) || blank($data['body'] ?? null);
        $presentation = $needsPresentation ? $this->presentation($notification) : null;

        return [
            'id' => $notification->id,
            'type' => $data['type'] ?? $presentation['type'] ?? class_basename($notification->type),
            'title' => $data['title'] ?? $presentation['title'] ?? 'Notification',
            'body' => $data['body'] ?? $presentation['body'] ?? '',
            'url' => $data['url'] ?? $presentation['url'] ?? null,
            'read_at' => $notification->read_at?->toIso8601String(),
            'created_at' => $notification->created_at?->toIso8601String(),
            'created_at_human' => $notification->created_at?->diffForHumans(),
        ];
    }

    /**
     * @return array{type: string, title: string, body: string, url: string|null}
     */
    private function presentation(DatabaseNotification $notification): array
    {
        $data = $notification->data;

        return match ($notification->type) {
            ApplicationSubmitted::class => $this->applicationSubmittedPresentation($data),
            ApplicationStatusUpdated::class => $this->applicationStatusPresentation($data),
            JobPostedForModeration::class => $this->jobPostedPresentation($data),
            JobRejected::class => $this->jobRejectedPresentation($data),
            default => [
                'type' => class_basename($notification->type),
                'title' => 'Notification',
                'body' => '',
                'url' => null,
            ],
        };
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{type: string, title: string, body: string, url: string|null}
     */
    private function applicationSubmittedPresentation(array $data): array
    {
        $application = isset($data['application_id'])
            ? JobApplication::query()->with(['user', 'jobList'])->find($data['application_id'])
            : null;

        $applicantName = $application?->user?->name ?? 'An applicant';
        $jobTitle = $application?->jobList?->title ?? 'your job listing';

        return [
            'type' => 'application_submitted',
            'title' => 'New application received',
            'body' => "{$applicantName} applied for {$jobTitle}.",
            'url' => route('employer.applicants.index'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{type: string, title: string, body: string, url: string|null}
     */
    private function applicationStatusPresentation(array $data): array
    {
        $application = isset($data['application_id'])
            ? JobApplication::query()->with('jobList')->find($data['application_id'])
            : null;

        $jobTitle = $application?->jobList?->title ?? 'a job';
        $statusLabel = ucfirst((string) ($data['status'] ?? $application?->status ?? 'updated'));

        return [
            'type' => 'application_status_updated',
            'title' => 'Application status updated',
            'body' => "Your application for {$jobTitle} is now {$statusLabel}.",
            'url' => route('applicant.applications.index'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{type: string, title: string, body: string, url: string|null}
     */
    private function jobPostedPresentation(array $data): array
    {
        $job = isset($data['job_list_id'])
            ? JobList::query()->with('company')->find($data['job_list_id'])
            : null;

        $jobTitle = $job?->title ?? 'a job listing';
        $companyName = $job?->company?->name ?? 'An employer';

        return [
            'type' => 'job_posted_for_moderation',
            'title' => 'New job awaiting moderation',
            'body' => "{$companyName} submitted {$jobTitle}.",
            'url' => route('admin.jobs.moderation.index'),
        ];
    }

    /**
     * @param  array<string, mixed>  $data
     * @return array{type: string, title: string, body: string, url: string|null}
     */
    private function jobRejectedPresentation(array $data): array
    {
        $job = isset($data['job_list_id'])
            ? JobList::query()->find($data['job_list_id'])
            : null;

        $jobTitle = $job?->title ?? 'your job listing';

        return [
            'type' => 'job_rejected',
            'title' => 'Job listing rejected',
            'body' => "Your listing \"{$jobTitle}\" was rejected. Edit and resubmit it for approval.",
            'url' => $job ? route('employer.jobs.edit', $job) : route('employer.jobs.index'),
        ];
    }
}
