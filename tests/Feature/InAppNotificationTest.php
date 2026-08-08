<?php

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\ApplicantProfile;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobList;
use App\Models\User;
use App\Notifications\ApplicationStatusUpdated;
use App\Notifications\ApplicationSubmitted;
use App\Notifications\JobPostedForModeration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

it('stores an in-app notification for the employer when someone applies', function () {
    Notification::fake();

    [$employer, $applicant, $job] = createInAppApplyFixture();

    $this->actingAs($applicant)
        ->post(route('applicant.jobs.apply', $job))
        ->assertRedirect()
        ->assertSessionHas('success');

    Notification::assertSentTo($employer, ApplicationSubmitted::class, function (ApplicationSubmitted $notification) use ($employer) {
        expect($notification->via($employer))->toContain('mail', 'database');

        return true;
    });
});

it('stores an in-app notification for the applicant when status changes', function () {
    $employer = User::factory()->create(['role' => Role::Employer->value]);
    $applicant = User::factory()->create(['role' => Role::Applicant->value]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'Owner Co',
        'slug' => 'owner-co-inapp',
    ]);

    $category = Category::create([
        'name' => 'IT',
        'slug' => 'it-inapp',
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Backend Engineer',
        'slug' => 'backend-engineer-inapp',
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

    $applicant->notify(new ApplicationStatusUpdated($application, ApplicationStatus::Applied->value));

    expect($applicant->notifications)->toHaveCount(1)
        ->and($applicant->unreadNotifications)->toHaveCount(1)
        ->and($applicant->notifications->first()->data['type'])->toBe('application_status_updated');
});

it('notifies admins in-app when an employer posts a job', function () {
    Notification::fake();

    $admin = User::factory()->create(['role' => Role::Admin->value]);
    $employer = User::factory()->create(['role' => Role::Employer->value]);

    Company::create([
        'user_id' => $employer->id,
        'name' => 'TechSoft BD',
        'slug' => 'techsoft-inapp',
    ]);

    $category = Category::create([
        'name' => 'Software',
        'slug' => 'software-inapp',
    ]);

    $this->actingAs($employer)
        ->post(route('employer.jobs.store'), [
            'category_id' => $category->id,
            'title' => 'Laravel Developer',
            'description' => 'Build Laravel apps.',
            'location' => 'Dhaka',
            'job_type' => 'full-time',
        ])
        ->assertRedirect(route('employer.jobs.index'));

    Notification::assertSentTo($admin, JobPostedForModeration::class);
});

it('hydrates readable copy when stored notification data is incomplete', function () {
    $employer = User::factory()->create(['role' => Role::Employer->value]);
    $applicant = User::factory()->create([
        'role' => Role::Applicant->value,
        'name' => 'Asaduzzaman Anik',
    ]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'Owner Co',
        'slug' => 'owner-co-hydrate',
    ]);
    $category = Category::create([
        'name' => 'IT',
        'slug' => 'it-hydrate',
    ]);
    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Full Stack Developer',
        'slug' => 'full-stack-hydrate',
        'description' => 'Build apps.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => JobStatus::Active->value,
    ]);
    $application = JobApplication::create([
        'user_id' => $applicant->id,
        'job_list_id' => $job->id,
        'status' => ApplicationStatus::Applied->value,
    ]);

    $notification = $employer->notifications()->create([
        'id' => (string) \Illuminate\Support\Str::uuid(),
        'type' => ApplicationSubmitted::class,
        'data' => [
            'application_id' => $application->id,
            'job_list_id' => $job->id,
            'applicant_id' => $applicant->id,
        ],
    ]);

    $this->actingAs($employer)
        ->getJson(route('notifications.index'))
        ->assertSuccessful()
        ->assertJsonPath('notifications.0.id', $notification->id)
        ->assertJsonPath('notifications.0.title', 'New application received')
        ->assertJsonPath(
            'notifications.0.body',
            'Asaduzzaman Anik applied for Full Stack Developer.'
        );
});

it('lists and marks notifications as read for the authenticated user', function () {
    $applicant = User::factory()->create(['role' => Role::Applicant->value]);

    $employer = User::factory()->create(['role' => Role::Employer->value]);
    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'Owner Co',
        'slug' => 'owner-co-read',
    ]);
    $category = Category::create([
        'name' => 'IT',
        'slug' => 'it-read',
    ]);
    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Backend Engineer',
        'slug' => 'backend-engineer-read',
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

    $applicant->notifyNow(new ApplicationStatusUpdated($application, ApplicationStatus::Applied->value));

    $notification = $applicant->notifications()->first();

    $this->actingAs($applicant)
        ->getJson(route('notifications.index'))
        ->assertSuccessful()
        ->assertJsonPath('unread_count', 1)
        ->assertJsonPath('notifications.0.id', $notification->id)
        ->assertJsonPath('notifications.0.title', 'Application status updated');

    $this->actingAs($applicant)
        ->postJson(route('notifications.read', $notification->id))
        ->assertSuccessful()
        ->assertJsonPath('unread_count', 0);

    expect($notification->fresh()->read_at)->not->toBeNull();

    $applicant->notifyNow(new ApplicationStatusUpdated($application->fresh(), ApplicationStatus::Applied->value));

    $this->actingAs($applicant)
        ->postJson(route('notifications.read-all'))
        ->assertSuccessful()
        ->assertJsonPath('unread_count', 0);

    expect($applicant->fresh()->unreadNotifications)->toHaveCount(0);
});

/**
 * @return array{0: User, 1: User, 2: JobList}
 */
function createInAppApplyFixture(): array
{
    $employer = User::factory()->create(['role' => Role::Employer->value]);
    $applicant = User::factory()->create(['role' => Role::Applicant->value]);

    ApplicantProfile::create([
        'user_id' => $applicant->id,
        'resume_path' => 'resumes/anik-cv.pdf',
    ]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'TechSoft BD',
        'slug' => 'techsoft-apply-inapp',
    ]);

    $category = Category::create([
        'name' => 'Software',
        'slug' => 'software-apply-inapp',
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Laravel Developer',
        'slug' => 'laravel-developer-apply-inapp',
        'description' => 'Build APIs',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'deadline' => now()->addDays(10),
        'status' => JobStatus::Active->value,
    ]);

    return [$employer, $applicant, $job];
}
