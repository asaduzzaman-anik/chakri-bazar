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
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('blocks apply when the applicant has no resume', function () {
    [$applicant, $job] = createApplicantAndActiveJob();

    $this->actingAs($applicant)
        ->post(route('applicant.jobs.apply', $job))
        ->assertRedirect(route('applicant.profile.edit'))
        ->assertSessionHas('error', 'Please upload your resume before applying.');
});

it('blocks apply when the deadline has passed', function () {
    [$applicant, $job] = createApplicantAndActiveJob(withResume: true);

    $job->update(['deadline' => now()->subDay()]);

    $this->actingAs($applicant)
        ->from(route('jobs.show', $job))
        ->post(route('applicant.jobs.apply', $job))
        ->assertRedirect(route('jobs.show', $job))
        ->assertSessionHas('error', 'The application deadline for this job has passed.');
});

it('stores an optional cover letter when applying', function () {
    [$applicant, $job] = createApplicantAndActiveJob(withResume: true);

    $this->actingAs($applicant)
        ->post(route('applicant.jobs.apply', $job), [
            'cover_letter' => 'I am excited to join your team.',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    $application = JobApplication::query()
        ->where('user_id', $applicant->id)
        ->where('job_list_id', $job->id)
        ->first();

    expect($application)->not->toBeNull()
        ->and($application->status)->toBe(ApplicationStatus::Applied->value)
        ->and($application->cover_letter)->toBe('I am excited to join your team.')
        ->and($application->resume_path)->toBe('resumes/anik-cv.pdf');
});

it('rejects a cover letter that is too long', function () {
    [$applicant, $job] = createApplicantAndActiveJob(withResume: true);

    $this->actingAs($applicant)
        ->from(route('jobs.show', $job))
        ->post(route('applicant.jobs.apply', $job), [
            'cover_letter' => str_repeat('a', 5001),
        ])
        ->assertRedirect(route('jobs.show', $job))
        ->assertSessionHasErrors('cover_letter');
});

/**
 * @return array{0: User, 1: JobList}
 */
function createApplicantAndActiveJob(bool $withResume = false): array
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
        'name' => 'Apply Co',
        'slug' => 'apply-co-'.uniqid(),
    ]);

    $category = Category::create([
        'name' => 'IT & Software',
        'slug' => 'it-software-apply-'.uniqid(),
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Full Stack Developer',
        'slug' => 'full-stack-developer-'.uniqid(),
        'description' => 'Build products.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'deadline' => now()->addDays(14),
        'status' => JobStatus::Active->value,
    ]);

    return [$applicant, $job];
}
