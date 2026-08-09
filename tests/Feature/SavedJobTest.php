<?php

use App\Models\JobList;
use App\Models\SavedJob;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lets an applicant save and unsave a job', function () {
    $applicant = User::factory()->applicant()->create();
    $job = JobList::factory()->active()->create();

    $this->actingAs($applicant)
        ->post(route('applicant.jobs.save', $job))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(SavedJob::query()
        ->where('user_id', $applicant->id)
        ->where('job_list_id', $job->id)
        ->exists())->toBeTrue();

    $this->actingAs($applicant)
        ->delete(route('applicant.jobs.unsave', $job))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(SavedJob::query()
        ->where('user_id', $applicant->id)
        ->where('job_list_id', $job->id)
        ->exists())->toBeFalse();
});

it('lists saved jobs for the applicant', function () {
    $applicant = User::factory()->applicant()->create();
    $job = JobList::factory()->active()->create(['title' => 'Saved Laravel Role']);

    SavedJob::factory()->for($job)->for($applicant)->create();

    $this->actingAs($applicant)
        ->get(route('applicant.saved-jobs.index'))
        ->assertSuccessful()
        ->assertSee('Saved Laravel Role');
});

it('forbids removing another applicants saved job', function () {
    $owner = User::factory()->applicant()->create();
    $other = User::factory()->applicant()->create();
    $savedJob = SavedJob::factory()->for($owner)->create();

    $this->actingAs($other)
        ->delete(route('applicant.saved-jobs.destroy', $savedJob))
        ->assertForbidden();
});
