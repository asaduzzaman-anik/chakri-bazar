<?php

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Events\JobApplicationSubmitted;
use App\Models\ApplicantProfile;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use App\Models\User;
use App\Notifications\ApplicationSubmitted;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

it('notifies the employer when an applicant applies', function () {
    Notification::fake();
    Event::fake([JobApplicationSubmitted::class]);

    [$employer, $applicant, $job] = createEmployerApplicantAndActiveJob();

    $this->actingAs($applicant)
        ->post(route('applicant.jobs.apply', $job))
        ->assertRedirect()
        ->assertSessionHas('success');

    Event::assertDispatched(JobApplicationSubmitted::class, function (JobApplicationSubmitted $event) use ($applicant, $job) {
        return $event->application->user_id === $applicant->id
            && $event->application->job_list_id === $job->id;
    });
});

it('sends the employer notification from the queued listener path', function () {
    Notification::fake();

    [$employer, $applicant, $job] = createEmployerApplicantAndActiveJob();

    $this->actingAs($applicant)
        ->post(route('applicant.jobs.apply', $job))
        ->assertRedirect()
        ->assertSessionHas('success');

    Notification::assertSentTo($employer, ApplicationSubmitted::class, function (ApplicationSubmitted $notification) use ($applicant, $job, $employer) {
        expect($notification)->toBeInstanceOf(ShouldQueue::class)
            ->and($notification->application->user_id)->toBe($applicant->id)
            ->and($notification->application->job_list_id)->toBe($job->id)
            ->and($notification->toArray($employer)['applicant_id'])->toBe($applicant->id);

        $mail = $notification->toMail($employer);

        expect($mail->subject)->toContain($job->title)
            ->and($mail->actionUrl)->toBe(route('employer.applicants.index'));

        return true;
    });

    Notification::assertCount(1);
});

it('does not notify the employer when apply is blocked', function () {
    Notification::fake();

    [$employer, $applicant, $job] = createEmployerApplicantAndActiveJob(withResume: false);

    $this->actingAs($applicant)
        ->post(route('applicant.jobs.apply', $job))
        ->assertRedirect(route('applicant.profile.edit'));

    Notification::assertNotSentTo($employer, ApplicationSubmitted::class);
    Notification::assertNothingSent();
});

/**
 * @return array{0: User, 1: User, 2: JobList}
 */
function createEmployerApplicantAndActiveJob(bool $withResume = true): array
{
    $employer = User::factory()->create(['role' => Role::Employer->value]);
    $applicant = User::factory()->create(['role' => Role::Applicant->value]);

    if ($withResume) {
        ApplicantProfile::create([
            'user_id' => $applicant->id,
            'resume_path' => 'resumes/anik-cv.pdf',
        ]);
    }

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'TechSoft BD',
        'slug' => 'techsoft-bd-notify',
    ]);

    $category = Category::create([
        'name' => 'Software',
        'slug' => 'software-notify',
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Laravel Developer',
        'slug' => 'laravel-developer-notify',
        'description' => 'Build APIs',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'deadline' => now()->addDays(10),
        'status' => JobStatus::Active->value,
    ]);

    return [$employer, $applicant, $job];
}
