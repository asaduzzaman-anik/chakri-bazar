<?php

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows active jobs publicly and hides pending jobs by slug', function () {
    $employer = User::factory()->create(['role' => Role::Employer->value]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'Public Co',
        'slug' => 'public-co',
    ]);

    $category = Category::create([
        'name' => 'IT & Software',
        'slug' => 'it-software',
    ]);

    $active = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Active Role',
        'slug' => 'active-role',
        'description' => 'Visible job.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => JobStatus::Active->value,
    ]);

    $pending = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Pending Role',
        'slug' => 'pending-role',
        'description' => 'Hidden job.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => JobStatus::Pending->value,
    ]);

    $this->get(route('jobs.show', $active))->assertSuccessful()->assertSee('Active Role');
    $this->get(route('jobs.show', $pending))->assertNotFound();
    $this->get(route('jobs.index'))->assertSuccessful()->assertSee('Active Role')->assertDontSee('Pending Role');
});

it('allows the owning employer to preview a pending job', function () {
    $employer = User::factory()->create(['role' => Role::Employer->value]);

    $company = Company::create([
        'user_id' => $employer->id,
        'name' => 'Preview Co',
        'slug' => 'preview-co',
    ]);

    $category = Category::create([
        'name' => 'IT & Software',
        'slug' => 'it-software-preview',
    ]);

    $pending = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Pending Preview Role',
        'slug' => 'pending-preview-role',
        'description' => 'Employer can preview.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => JobStatus::Pending->value,
    ]);

    $this->actingAs($employer)
        ->get(route('jobs.show', $pending))
        ->assertSuccessful()
        ->assertSee('Pending Preview Role');
});
