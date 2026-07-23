<?php

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('forbids an employer from editing another company job', function () {
    $owner = User::factory()->create(['role' => Role::Employer->value]);
    $other = User::factory()->create(['role' => Role::Employer->value]);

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

    $this->actingAs($other)
        ->get(route('employer.jobs.edit', $job))
        ->assertForbidden();
});

it('allows an employer to edit their own job', function () {
    $owner = User::factory()->create(['role' => Role::Employer->value]);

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

    $this->actingAs($owner)
        ->get(route('employer.jobs.edit', $job))
        ->assertSuccessful();
});
