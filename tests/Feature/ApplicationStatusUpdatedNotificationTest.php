<?php

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Events\JobApplicationStatusChanged;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobList;
use App\Models\User;
use App\Notifications\ApplicationStatusUpdated;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

it('notifies the applicant for each hiring status update', function (string $status) {
    Notification::fake();

    [$employer, $applicant, $application] = createEmployerApplication();

    $this->actingAs($employer)
        ->patch(route('employer.applications.status', $application), [
            'status' => $status,
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    Notification::assertSentTo(
        $applicant,
        ApplicationStatusUpdated::class,
        function (ApplicationStatusUpdated $notification) use ($applicant, $status) {
            expect($notification->previousStatus)->toBe(ApplicationStatus::Applied->value)
                ->and($notification->application->status)->toBe($status)
                ->and($notification->toArray($applicant)['status'])->toBe($status);

            $mail = $notification->toMail($applicant);

            expect($mail->subject)->toContain('Backend Engineer')
                ->and(implode(' ', $mail->introLines))->toContain(ucfirst($status));

            return true;
        }
    );

    Notification::assertCount(1);
})->with([
    'shortlisted' => ApplicationStatus::Shortlisted->value,
    'rejected' => ApplicationStatus::Rejected->value,
    'hired' => ApplicationStatus::Hired->value,
]);

it('notifies the applicant when application status changes', function () {
    Notification::fake();

    [$employer, $applicant, $application] = createEmployerApplication();

    $this->actingAs($employer)
        ->from(route('employer.applicants.index'))
        ->patch(route('employer.applications.status', $application), [
            'status' => ApplicationStatus::Shortlisted->value,
        ])
        ->assertRedirect(route('employer.applicants.index'))
        ->assertSessionHas('success');

    Notification::assertSentTo(
        $applicant,
        ApplicationStatusUpdated::class,
        function (ApplicationStatusUpdated $notification) use ($applicant, $application) {
            expect($notification)->toBeInstanceOf(ShouldQueue::class)
                ->and($notification->previousStatus)->toBe(ApplicationStatus::Applied->value)
                ->and($notification->application->fresh()->status)->toBe(ApplicationStatus::Shortlisted->value);

            $mail = $notification->toMail($applicant);

            expect($mail->subject)->toContain('Backend Engineer')
                ->and($mail->actionUrl)->toBe(route('applicant.applications.index'));

            return $notification->application->is($application);
        }
    );
});

it('dispatches a status-changed event when status updates', function () {
    Event::fake([JobApplicationStatusChanged::class]);

    [$employer, , $application] = createEmployerApplication();

    $this->actingAs($employer)
        ->patch(route('employer.applications.status', $application), [
            'status' => ApplicationStatus::Hired->value,
        ])
        ->assertRedirect();

    Event::assertDispatched(JobApplicationStatusChanged::class, function (JobApplicationStatusChanged $event) use ($application) {
        return $event->application->is($application)
            && $event->previousStatus === ApplicationStatus::Applied->value;
    });
});

it('does not notify the applicant when status is unchanged', function () {
    Notification::fake();

    [$employer, $applicant, $application] = createEmployerApplication();

    $this->actingAs($employer)
        ->patch(route('employer.applications.status', $application), [
            'status' => ApplicationStatus::Applied->value,
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    Notification::assertNotSentTo($applicant, ApplicationStatusUpdated::class);
});

it('does not notify when another employer is forbidden from updating status', function () {
    Notification::fake();

    [$employer, $applicant, $application] = createEmployerApplication();
    $other = User::factory()->create(['role' => Role::Employer->value]);

    Company::create([
        'user_id' => $other->id,
        'name' => 'Other Co',
        'slug' => 'other-co-status-notify',
    ]);

    $this->actingAs($other)
        ->patch(route('employer.applications.status', $application), [
            'status' => ApplicationStatus::Rejected->value,
        ])
        ->assertForbidden();

    Notification::assertNotSentTo($applicant, ApplicationStatusUpdated::class);
    expect($application->fresh()->status)->toBe(ApplicationStatus::Applied->value);
});

/**
 * @return array{0: User, 1: User, 2: JobApplication}
 */
function createEmployerApplication(): array
{
    $employer = User::factory()->create(['role' => Role::Employer->value]);
    $applicant = User::factory()->create(['role' => Role::Applicant->value]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'Owner Co',
        'slug' => 'owner-co-status-notify',
    ]);

    $category = Category::create([
        'name' => 'IT & Software',
        'slug' => 'it-software-status-notify',
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Backend Engineer',
        'slug' => 'backend-engineer-status-notify',
        'description' => 'Build APIs.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => JobStatus::Active->value,
    ]);

    $application = JobApplication::create([
        'user_id' => $applicant->id,
        'job_list_id' => $job->id,
        'status' => ApplicationStatus::Applied->value,
    ]);

    return [$employer, $applicant, $application];
}
