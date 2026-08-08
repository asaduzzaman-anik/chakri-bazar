<?php

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\ApplicantProfile;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobList;
use App\Models\User;
use App\Notifications\VerifyEmail;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

uses(RefreshDatabase::class);

it('sends a verification email when a user registers', function () {
    Notification::fake();

    $this->post(route('register.store'), [
        'role' => Role::Applicant->value,
        'name' => 'Anik Applicant',
        'email' => 'anik@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect(route('applicant.dashboard'));

    $user = User::query()->where('email', 'anik@example.com')->first();

    expect($user)->not->toBeNull()
        ->and($user->hasVerifiedEmail())->toBeFalse();

    Notification::assertSentTo($user, VerifyEmail::class);
});

it('verifies the email from a signed link', function () {
    Event::fake([Verified::class]);

    $user = User::factory()->unverified()->create([
        'role' => Role::Applicant->value,
    ]);

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        [
            'id' => $user->id,
            'hash' => sha1($user->email),
        ]
    );

    $this->actingAs($user)
        ->get($verificationUrl)
        ->assertRedirect(route('applicant.dashboard'))
        ->assertSessionHas('success');

    expect($user->fresh()->hasVerifiedEmail())->toBeTrue();

    Event::assertDispatched(Verified::class);
});

it('blocks unverified applicants from applying', function () {
    [$applicant, $job] = createUnverifiedApplicantAndActiveJob();

    $this->actingAs($applicant)
        ->post(route('applicant.jobs.apply', $job))
        ->assertRedirect(route('verification.notice'));

    expect(JobApplication::query()->count())->toBe(0);
});

it('blocks unverified employers from posting jobs', function () {
    $employer = User::factory()->unverified()->create([
        'role' => Role::Employer->value,
    ]);

    Company::create([
        'user_id' => $employer->id,
        'name' => 'TechSoft BD',
        'slug' => 'techsoft-bd',
    ]);

    $this->actingAs($employer)
        ->get(route('employer.jobs.create'))
        ->assertRedirect(route('verification.notice'));

    $this->actingAs($employer)
        ->post(route('employer.jobs.store'), [
            'title' => 'Laravel Developer',
            'category_id' => Category::create(['name' => 'Software', 'slug' => 'software'])->id,
            'description' => 'Build APIs',
            'location' => 'Dhaka',
            'job_type' => 'full-time',
        ])
        ->assertRedirect(route('verification.notice'));

    expect(JobList::query()->count())->toBe(0);
});

it('allows verified applicants to apply', function () {
    $employer = User::factory()->create(['role' => Role::Employer->value]);
    $applicant = User::factory()->create(['role' => Role::Applicant->value]);

    ApplicantProfile::create([
        'user_id' => $applicant->id,
        'resume_path' => 'resumes/anik-cv.pdf',
    ]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'TechSoft BD',
        'slug' => 'techsoft-bd',
    ]);

    $category = Category::create([
        'name' => 'Software',
        'slug' => 'software',
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Laravel Developer',
        'slug' => 'laravel-developer',
        'description' => 'Build APIs',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'deadline' => now()->addDays(10),
        'status' => JobStatus::Active->value,
    ]);

    $this->actingAs($applicant)
        ->post(route('applicant.jobs.apply', $job))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(JobApplication::query()->where('user_id', $applicant->id)->exists())->toBeTrue();
});

it('rejects an invalid verification hash', function () {
    $user = User::factory()->unverified()->create([
        'role' => Role::Applicant->value,
    ]);

    $verificationUrl = URL::temporarySignedRoute(
        'verification.verify',
        now()->addMinutes(60),
        [
            'id' => $user->id,
            'hash' => sha1('wrong-email@example.com'),
        ]
    );

    $this->actingAs($user)
        ->get($verificationUrl)
        ->assertForbidden();

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();
});

it('allows verified employers to post jobs', function () {
    $employer = User::factory()->create([
        'role' => Role::Employer->value,
    ]);

    Company::create([
        'user_id' => $employer->id,
        'name' => 'TechSoft BD',
        'slug' => 'techsoft-bd-verified',
    ]);

    $category = Category::create([
        'name' => 'Software',
        'slug' => 'software-verified',
    ]);

    $this->actingAs($employer)
        ->get(route('employer.jobs.create'))
        ->assertSuccessful();

    $this->actingAs($employer)
        ->post(route('employer.jobs.store'), [
            'category_id' => $category->id,
            'title' => 'Senior Laravel Developer',
            'description' => 'Build APIs',
            'location' => 'Dhaka',
            'job_type' => 'full-time',
        ])
        ->assertRedirect(route('employer.jobs.index'))
        ->assertSessionHas('success');

    expect(JobList::query()->where('title', 'Senior Laravel Developer')->value('status'))
        ->toBe(JobStatus::Pending->value);
});

it('resends the verification email', function () {
    Notification::fake();

    $user = User::factory()->unverified()->create([
        'role' => Role::Applicant->value,
    ]);

    $this->actingAs($user)
        ->post(route('verification.send'))
        ->assertRedirect()
        ->assertSessionHas('success');

    Notification::assertSentTo($user, VerifyEmail::class);
});

/**
 * @return array{0: User, 1: JobList}
 */
function createUnverifiedApplicantAndActiveJob(): array
{
    $employer = User::factory()->create(['role' => Role::Employer->value]);
    $applicant = User::factory()->unverified()->create(['role' => Role::Applicant->value]);

    ApplicantProfile::create([
        'user_id' => $applicant->id,
        'resume_path' => 'resumes/anik-cv.pdf',
    ]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'TechSoft BD',
        'slug' => 'techsoft-bd',
    ]);

    $category = Category::create([
        'name' => 'Software',
        'slug' => 'software',
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Laravel Developer',
        'slug' => 'laravel-developer-unverified',
        'description' => 'Build APIs',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'deadline' => now()->addDays(10),
        'status' => JobStatus::Active->value,
    ]);

    return [$applicant, $job];
}
