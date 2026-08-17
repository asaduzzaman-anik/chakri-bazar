<?php

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows a hiring pipeline timeline on the applications page', function () {
    $applicant = User::factory()->applicant()->create();
    $job = JobList::factory()->active()->create([
        'title' => 'Timeline Backend Role',
    ]);

    JobApplication::factory()
        ->for($job)
        ->for($applicant)
        ->shortlisted()
        ->create();

    $this->actingAs($applicant)
        ->get(route('applicant.applications.index'))
        ->assertSuccessful()
        ->assertSee('Timeline Backend Role')
        ->assertSee('Shortlisted')
        ->assertSee('Applied')
        ->assertSee('Hired')
        ->assertSee('Track where each application sits in the hiring pipeline');
});

it('shows a rejected branch on the timeline', function () {
    $applicant = User::factory()->applicant()->create();
    $job = JobList::factory()->active()->create([
        'title' => 'Rejected Role',
    ]);

    JobApplication::factory()
        ->for($job)
        ->for($applicant)
        ->rejected()
        ->create();

    $this->actingAs($applicant)
        ->get(route('applicant.applications.index'))
        ->assertSuccessful()
        ->assertSee('Rejected Role')
        ->assertSee('Rejected')
        ->assertDontSee('>Hired<', false);
});

it('builds timeline steps for each application status', function (string $status, array $expectedLabels) {
    $steps = ApplicationStatus::from($status)->timelineSteps();

    expect(collect($steps)->pluck('label')->all())->toBe($expectedLabels);
})->with([
    'applied' => [ApplicationStatus::Applied->value, ['Applied', 'Shortlisted', 'Hired']],
    'shortlisted' => [ApplicationStatus::Shortlisted->value, ['Applied', 'Shortlisted', 'Hired']],
    'hired' => [ApplicationStatus::Hired->value, ['Applied', 'Shortlisted', 'Hired']],
    'rejected' => [ApplicationStatus::Rejected->value, ['Applied', 'Rejected']],
]);
