<?php

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Events\JobListRejected;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use App\Models\User;
use App\Notifications\JobRejected;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

it('notifies the employer when an admin rejects a job', function () {
    Notification::fake();

    $admin = User::factory()->create(['role' => Role::Admin->value]);
    [$employer, $job] = createPendingJobForRejectionNotice();

    $this->actingAs($admin)
        ->from(route('admin.jobs.moderation.index'))
        ->patch(route('admin.jobs.reject', $job))
        ->assertRedirect(route('admin.jobs.moderation.index'))
        ->assertSessionHas('success');

    Notification::assertSentTo(
        $employer,
        JobRejected::class,
        function (JobRejected $notification) use ($employer, $job) {
            expect($notification)->toBeInstanceOf(ShouldQueue::class)
                ->and($notification->job->is($job))->toBeTrue();

            $mail = $notification->toMail($employer);
            $payload = $notification->toArray($employer);

            expect($mail->subject)->toContain($job->title)
                ->and($mail->actionUrl)->toBe(route('employer.jobs.edit', $job))
                ->and($payload['type'])->toBe('job_rejected')
                ->and($payload['title'])->toBe('Job listing rejected')
                ->and($payload['body'])->toContain($job->title)
                ->and($payload['url'])->toBe(route('employer.jobs.edit', $job));

            return true;
        }
    );

    Notification::assertCount(1);
});

it('does not notify the employer when a job is approved', function () {
    Notification::fake();

    $admin = User::factory()->create(['role' => Role::Admin->value]);
    [, $job] = createPendingJobForRejectionNotice();

    $this->actingAs($admin)
        ->patch(route('admin.jobs.approve', $job))
        ->assertRedirect();

    Notification::assertNothingSent();
});

it('dispatches JobListRejected when an admin rejects a job', function () {
    Event::fake([JobListRejected::class]);

    $admin = User::factory()->create(['role' => Role::Admin->value]);
    [, $job] = createPendingJobForRejectionNotice();

    $this->actingAs($admin)
        ->patch(route('admin.jobs.reject', $job))
        ->assertRedirect();

    Event::assertDispatched(JobListRejected::class, fn (JobListRejected $event) => $event->job->is($job));
});

/**
 * @return array{0: User, 1: JobList}
 */
function createPendingJobForRejectionNotice(): array
{
    $employer = User::factory()->create(['role' => Role::Employer->value]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'Reject Notice Co',
        'slug' => 'reject-notice-co-'.uniqid(),
    ]);

    $category = Category::create([
        'name' => 'Ops',
        'slug' => 'ops-'.uniqid(),
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Operations Manager',
        'slug' => 'operations-manager-'.uniqid(),
        'description' => 'Run operations.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => JobStatus::Pending->value,
    ]);

    return [$employer, $job];
}
