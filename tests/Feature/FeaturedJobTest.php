<?php

use App\Models\Company;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lets an admin feature and unfeature an active job', function () {
    $admin = User::factory()->admin()->create();
    $job = JobList::factory()->active()->create([
        'title' => 'Admin Feature Target',
    ]);

    $this->actingAs($admin)
        ->from(route('admin.jobs.featured.index'))
        ->patch(route('admin.jobs.feature', $job))
        ->assertRedirect(route('admin.jobs.featured.index'))
        ->assertSessionHas('success');

    expect($job->fresh())
        ->is_featured->toBeTrue()
        ->and($job->fresh()->isCurrentlyFeatured())->toBeTrue();

    $this->actingAs($admin)
        ->patch(route('admin.jobs.feature', $job))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($job->fresh())
        ->is_featured->toBeFalse()
        ->featured_until->toBeNull();
});

it('lets an employer feature their own active job', function () {
    $employer = User::factory()->employer()->create();
    $company = Company::factory()->forEmployer($employer)->create();
    $job = JobList::factory()->for($company)->active()->create();

    $this->actingAs($employer)
        ->from(route('employer.jobs.index'))
        ->patch(route('employer.jobs.feature', $job))
        ->assertRedirect(route('employer.jobs.index'))
        ->assertSessionHas('success');

    expect($job->fresh()->isCurrentlyFeatured())->toBeTrue();
});

it('forbids an employer from featuring another company job', function () {
    $owner = User::factory()->employer()->create();
    $other = User::factory()->employer()->create();
    Company::factory()->forEmployer($other)->create();

    $job = JobList::factory()
        ->for(Company::factory()->forEmployer($owner))
        ->active()
        ->create();

    $this->actingAs($other)
        ->patch(route('employer.jobs.feature', $job))
        ->assertForbidden();
});

it('clears featured state when an employer closes a job', function () {
    $employer = User::factory()->employer()->create();
    $company = Company::factory()->forEmployer($employer)->create();
    $job = JobList::factory()->for($company)->featured()->create();

    $this->actingAs($employer)
        ->patch(route('employer.jobs.close', $job))
        ->assertRedirect(route('employer.jobs.index'));

    expect($job->fresh())
        ->status->toBe('closed')
        ->is_featured->toBeFalse();
});

it('ranks featured jobs ahead of regular jobs on the public board', function () {
    $regular = JobList::factory()->active()->create([
        'title' => 'Regular Board Job',
        'created_at' => now()->subMinute(),
    ]);
    $featured = JobList::factory()->featured()->create([
        'title' => 'Featured Board Job',
        'created_at' => now()->subHour(),
    ]);

    $this->get(route('jobs.index'))
        ->assertSuccessful()
        ->assertSeeInOrder(['Featured Board Job', 'Regular Board Job'])
        ->assertSee($featured->title)
        ->assertSee($regular->title);
});
