<?php

use App\Enums\JobStatus;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lets an employer create update and delete their job', function () {
    $employer = User::factory()->employer()->create();
    $company = Company::factory()->forEmployer($employer)->create();
    $category = Category::factory()->create();

    $this->actingAs($employer)
        ->post(route('employer.jobs.store'), [
            'category_id' => $category->id,
            'title' => 'QA Engineer',
            'description' => 'Test our products thoroughly.',
            'location' => 'Dhaka',
            'job_type' => 'full-time',
            'salary_range' => '৳30k - ৳45k',
            'experience' => '1-3 Years',
        ])
        ->assertRedirect(route('employer.jobs.index'))
        ->assertSessionHas('success');

    $job = JobList::query()->where('title', 'QA Engineer')->first();

    expect($job)
        ->not->toBeNull()
        ->company_id->toBe($company->id)
        ->status->toBe(JobStatus::Pending->value);

    $this->actingAs($employer)
        ->put(route('employer.jobs.update', $job), [
            'category_id' => $category->id,
            'title' => 'Senior QA Engineer',
            'description' => 'Lead quality for our products.',
            'location' => 'Remote',
            'job_type' => 'remote',
        ])
        ->assertRedirect(route('employer.jobs.index'))
        ->assertSessionHas('success');

    expect($job->fresh())
        ->title->toBe('Senior QA Engineer')
        ->location->toBe('Remote')
        ->status->toBe(JobStatus::Pending->value);

    $this->actingAs($employer)
        ->delete(route('employer.jobs.destroy', $job))
        ->assertRedirect(route('employer.jobs.index'))
        ->assertSessionHas('success');

    expect(JobList::query()->whereKey($job->id)->exists())->toBeFalse();
});

it('lets an employer update their company profile', function () {
    $employer = User::factory()->employer()->create();
    Company::factory()->forEmployer($employer)->create([
        'name' => 'Old Company',
    ]);

    $this->actingAs($employer)
        ->put(route('employer.company-profile.update'), [
            'name' => 'Updated Company BD',
            'website' => 'https://updated.example',
            'location' => 'Sylhet',
            'description' => 'Growing tech company in Sylhet.',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($employer->fresh()->company)
        ->name->toBe('Updated Company BD')
        ->location->toBe('Sylhet')
        ->website->toBe('https://updated.example');
});
