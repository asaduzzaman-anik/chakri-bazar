<?php

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\ApplicantProfile;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobList;
use App\Models\SavedJob;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('creates domain models through factories', function () {
    $company = Company::factory()->create();
    $category = Category::factory()->create();
    $job = JobList::factory()->for($company)->for($category)->pending()->create();
    $profile = ApplicantProfile::factory()->create();
    $application = JobApplication::factory()
        ->for($job)
        ->for($profile->user)
        ->shortlisted()
        ->create();
    $savedJob = SavedJob::factory()
        ->for($job)
        ->for($profile->user)
        ->create();

    expect($company->user->role)->toBe(Role::Employer->value)
        ->and($job->status)->toBe(JobStatus::Pending->value)
        ->and($profile->user->role)->toBe(Role::Applicant->value)
        ->and($application->status)->toBe(ApplicationStatus::Shortlisted->value)
        ->and($savedJob->job_list_id)->toBe($job->id)
        ->and($savedJob->user_id)->toBe($profile->user_id);
});

it('creates users with role states', function () {
    expect(User::factory()->admin()->create()->role)->toBe(Role::Admin->value)
        ->and(User::factory()->employer()->create()->role)->toBe(Role::Employer->value)
        ->and(User::factory()->applicant()->create()->role)->toBe(Role::Applicant->value);
});
