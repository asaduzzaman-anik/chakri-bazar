<?php

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('forbids an employer from updating another company application status', function () {
    $owner = User::factory()->create(['role' => Role::Employer->value]);
    $other = User::factory()->create(['role' => Role::Employer->value]);
    $applicant = User::factory()->create(['role' => Role::Applicant->value]);

    $ownerCompany = Company::create([
        'user_id' => $owner->id,
        'name' => 'Owner Co',
        'slug' => 'owner-co',
    ]);

    Company::create([
        'user_id' => $other->id,
        'name' => 'Other Co',
        'slug' => 'other-co',
    ]);

    $category = Category::create([
        'name' => 'IT & Software',
        'slug' => 'it-software',
    ]);

    $job = JobList::create([
        'company_id' => $ownerCompany->id,
        'category_id' => $category->id,
        'title' => 'Backend Engineer',
        'slug' => 'backend-engineer',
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

    $this->actingAs($other)
        ->patch(route('employer.applications.status', $application), [
            'status' => ApplicationStatus::Shortlisted->value,
        ])
        ->assertForbidden();
});

it('allows an employer to update their own application status', function () {
    $owner = User::factory()->create(['role' => Role::Employer->value]);
    $applicant = User::factory()->create(['role' => Role::Applicant->value]);

    $company = Company::create([
        'user_id' => $owner->id,
        'name' => 'Owner Co',
        'slug' => 'owner-co',
    ]);

    $category = Category::create([
        'name' => 'IT & Software',
        'slug' => 'it-software',
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Backend Engineer',
        'slug' => 'backend-engineer',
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

    $this->actingAs($owner)
        ->from(route('employer.applicants.index'))
        ->patch(route('employer.applications.status', $application), [
            'status' => ApplicationStatus::Shortlisted->value,
        ])
        ->assertRedirect(route('employer.applicants.index'))
        ->assertSessionHas('success');

    expect($application->fresh()->status)->toBe(ApplicationStatus::Shortlisted->value);
});
