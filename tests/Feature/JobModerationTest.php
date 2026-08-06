<?php

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists pending jobs for admin moderation', function () {
    $admin = User::factory()->create(['role' => Role::Admin->value]);
    [, $pendingJob] = createPendingJobForModeration();

    JobList::whereKey($pendingJob->id)->update(['status' => JobStatus::Active->value]);

    [, $stillPending] = createPendingJobForModeration();

    $this->actingAs($admin)
        ->get(route('admin.jobs.moderation.index'))
        ->assertSuccessful()
        ->assertSee($stillPending->title)
        ->assertDontSee($pendingJob->title);
});

it('lets an admin approve a pending job', function () {
    $admin = User::factory()->create(['role' => Role::Admin->value]);
    [, $job] = createPendingJobForModeration();

    $this->actingAs($admin)
        ->from(route('admin.jobs.moderation.index'))
        ->patch(route('admin.jobs.approve', $job))
        ->assertRedirect(route('admin.jobs.moderation.index'))
        ->assertSessionHas('success');

    expect($job->fresh()->status)->toBe(JobStatus::Active->value);
});

it('lets an admin reject a pending job', function () {
    $admin = User::factory()->create(['role' => Role::Admin->value]);
    [, $job] = createPendingJobForModeration();

    $this->actingAs($admin)
        ->from(route('admin.jobs.moderation.index'))
        ->patch(route('admin.jobs.reject', $job))
        ->assertRedirect(route('admin.jobs.moderation.index'))
        ->assertSessionHas('success');

    expect($job->fresh()->status)->toBe(JobStatus::Rejected->value);
});

it('forbids employers from accessing job moderation', function () {
    $employer = User::factory()->create(['role' => Role::Employer->value]);

    $this->actingAs($employer)
        ->get(route('admin.jobs.moderation.index'))
        ->assertForbidden();
});

/**
 * @return array{0: User, 1: JobList}
 */
function createPendingJobForModeration(): array
{
    $employer = User::factory()->create(['role' => Role::Employer->value]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'Moderation Co',
        'slug' => 'moderation-co-'.uniqid(),
    ]);

    $category = Category::create([
        'name' => 'Design',
        'slug' => 'design-'.uniqid(),
    ]);

    $job = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'UI Designer '.uniqid(),
        'slug' => 'ui-designer-'.uniqid(),
        'description' => 'Design interfaces.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => JobStatus::Pending->value,
    ]);

    return [$employer, $job];
}
