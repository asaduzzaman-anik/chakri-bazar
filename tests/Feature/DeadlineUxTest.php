<?php

use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows deadline passed messaging on the job detail page', function () {
    $job = JobList::factory()->active()->create([
        'title' => 'Expired Frontend Role',
        'deadline' => now()->subDay(),
    ]);

    $this->get(route('jobs.show', $job))
        ->assertSuccessful()
        ->assertSee('Deadline passed')
        ->assertSee('Application Deadline Passed')
        ->assertSee('(Expired)');
});

it('shows closing soon badge when the deadline is within three days', function () {
    $job = JobList::factory()->active()->create([
        'title' => 'Closing Soon Role',
        'deadline' => now()->addDays(2),
    ]);

    $this->get(route('jobs.show', $job))
        ->assertSuccessful()
        ->assertSee('Closing soon')
        ->assertSee('(Soon)');
});

it('shows deadline labels on job cards', function () {
    JobList::factory()->active()->create([
        'title' => 'Card Expired Role',
        'deadline' => now()->subDay(),
    ]);

    $this->get(route('jobs.index'))
        ->assertSuccessful()
        ->assertSee('Card Expired Role')
        ->assertSee('Deadline passed');
});

it('disables apply for guests when the deadline has passed', function () {
    $job = JobList::factory()->active()->create([
        'deadline' => now()->subDay(),
    ]);

    $this->get(route('jobs.show', $job))
        ->assertSuccessful()
        ->assertSee('Application Deadline Passed')
        ->assertDontSee('Login to Apply');
});

it('still blocks apply posts after the deadline for applicants', function () {
    $applicant = User::factory()->applicant()->create();
    $job = JobList::factory()->active()->create([
        'deadline' => now()->subDay(),
    ]);

    $this->actingAs($applicant)
        ->from(route('jobs.show', $job))
        ->post(route('applicant.jobs.apply', $job))
        ->assertRedirect(route('jobs.show', $job))
        ->assertSessionHas('error', 'The application deadline for this job has passed.');
});
