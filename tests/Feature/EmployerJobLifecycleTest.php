<?php

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lets an employer close their active job', function () {
    [$employer, $job] = createEmployerJob(status: JobStatus::Active);

    $this->actingAs($employer)
        ->from(route('employer.jobs.index'))
        ->patch(route('employer.jobs.close', $job))
        ->assertRedirect(route('employer.jobs.index'))
        ->assertSessionHas('success');

    expect($job->fresh()->status)->toBe(JobStatus::Closed->value);
});

it('forbids an employer from closing another company job', function () {
    [, $job] = createEmployerJob(status: JobStatus::Active);
    $other = User::factory()->create(['role' => Role::Employer->value]);

    Company::create([
        'user_id' => $other->id,
        'name' => 'Other Co',
        'slug' => 'other-co',
    ]);

    $this->actingAs($other)
        ->patch(route('employer.jobs.close', $job))
        ->assertForbidden();
});

it('lets an employer reopen a closed job as pending', function () {
    [$employer, $job] = createEmployerJob(status: JobStatus::Closed);

    $this->actingAs($employer)
        ->from(route('employer.jobs.index'))
        ->patch(route('employer.jobs.reopen', $job))
        ->assertRedirect(route('employer.jobs.index'))
        ->assertSessionHas('success');

    expect($job->fresh()->status)->toBe(JobStatus::Pending->value);
});

it('creates new employer jobs as pending', function () {
    $employer = User::factory()->create(['role' => Role::Employer->value]);

    Company::create([
        'user_id' => $employer->id,
        'name' => 'TechSoft BD',
        'slug' => 'techsoft-bd',
    ]);

    $category = Category::create([
        'name' => 'IT & Software',
        'slug' => 'it-software',
    ]);

    $this->actingAs($employer)
        ->post(route('employer.jobs.store'), [
            'category_id' => $category->id,
            'title' => 'Laravel Developer',
            'description' => 'Build Laravel applications.',
            'location' => 'Dhaka',
            'job_type' => 'full-time',
        ])
        ->assertRedirect(route('employer.jobs.index'))
        ->assertSessionHas('success');

    expect(JobList::query()->where('title', 'Laravel Developer')->value('status'))
        ->toBe(JobStatus::Pending->value);
});

/**
 * @return array{0: User, 1: JobList}
 */
function createEmployerJob(JobStatus $status = JobStatus::Active): array
{
    $employer = User::factory()->create(['role' => Role::Employer->value]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'Owner Co',
        'slug' => 'owner-co-'.uniqid(),
    ]);

    $category = Category::create([
        'name' => 'IT & Software',
        'slug' => 'it-software-'.uniqid(),
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Backend Engineer',
        'slug' => 'backend-engineer-'.uniqid(),
        'description' => 'Build APIs.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => $status->value,
    ]);

    return [$employer, $job];
}
