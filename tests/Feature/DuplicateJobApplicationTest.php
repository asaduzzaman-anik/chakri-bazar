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
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

it('rejects a second application to the same job via the controller', function () {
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
        'name' => 'IT & Software',
        'slug' => 'it-software',
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Laravel Developer',
        'slug' => 'laravel-developer',
        'description' => 'Build Laravel apps.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => JobStatus::Active->value,
    ]);

    $this->actingAs($applicant)
        ->post(route('applicant.jobs.apply', $job))
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->actingAs($applicant)
        ->from(route('jobs.show', $job))
        ->post(route('applicant.jobs.apply', $job))
        ->assertRedirect(route('jobs.show', $job))
        ->assertSessionHas('error', 'You have already applied for this job.');

    expect(JobApplication::query()->where('user_id', $applicant->id)->where('job_list_id', $job->id)->count())
        ->toBe(1);
});

it('enforces a unique database constraint per user and job', function () {
    $employer = User::factory()->create(['role' => Role::Employer->value]);
    $applicant = User::factory()->create(['role' => Role::Applicant->value]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'TechSoft BD',
        'slug' => 'techsoft-bd',
    ]);

    $category = Category::create([
        'name' => 'IT & Software',
        'slug' => 'it-software',
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Laravel Developer',
        'slug' => Str::slug('Laravel Developer').'-'.uniqid(),
        'description' => 'Build Laravel apps.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => JobStatus::Active->value,
    ]);

    JobApplication::create([
        'user_id' => $applicant->id,
        'job_list_id' => $job->id,
        'status' => ApplicationStatus::Applied->value,
    ]);

    JobApplication::create([
        'user_id' => $applicant->id,
        'job_list_id' => $job->id,
        'status' => ApplicationStatus::Applied->value,
    ]);
})->throws(UniqueConstraintViolationException::class);
