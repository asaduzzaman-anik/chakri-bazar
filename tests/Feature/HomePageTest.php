<?php

use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;

uses(RefreshDatabase::class);

it('shows active featured jobs from the database on the homepage', function () {
    $user = User::factory()->create(['role' => 'employer']);

    $company = Company::create([
        'user_id' => $user->id,
        'name' => 'TechSoft BD',
        'slug' => 'techsoft-bd',
        'location' => 'Dhaka',
    ]);

    $category = Category::create([
        'name' => 'Software Engineering',
        'slug' => 'software-engineering',
    ]);

    $activeJob = JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Laravel Developer',
        'slug' => Str::slug('Laravel Developer'),
        'description' => 'Build and maintain Laravel applications.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'salary_range' => '৳35k - ৳60k',
        'experience' => '1-3 Years',
        'deadline' => now()->addDays(30),
        'status' => 'active',
    ]);

    JobList::create([
        'company_id' => $company->id,
        'category_id' => $category->id,
        'title' => 'Hidden Pending Job',
        'slug' => 'hidden-pending-job',
        'description' => 'This job should not appear on the homepage.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'salary_range' => '৳20k - ৳30k',
        'status' => 'pending',
    ]);

    $response = $this->get(route('home'));

    $response->assertSuccessful()
        ->assertSee('Laravel Developer')
        ->assertSee('TechSoft BD')
        ->assertSee('Dhaka')
        ->assertSee('৳35k - ৳60k')
        ->assertSee('Software Engineering')
        ->assertSee('1 Job')
        ->assertSee(route('jobs.show', $activeJob->slug), false)
        ->assertSee(route('jobs.index', ['category' => $category->slug]), false)
        ->assertDontSee('Hidden Pending Job');
});

it('shows an empty state when there are no active jobs', function () {
    $response = $this->get(route('home'));

    $response->assertSuccessful()
        ->assertSee('No active jobs available right now')
        ->assertSee('No categories available right now');
});

it('orders popular categories by active job count', function () {
    $user = User::factory()->create(['role' => 'employer']);

    $company = Company::create([
        'user_id' => $user->id,
        'name' => 'TechSoft BD',
        'slug' => 'techsoft-bd',
    ]);

    $marketing = Category::create([
        'name' => 'Sales & Marketing',
        'slug' => 'sales-marketing',
    ]);

    $software = Category::create([
        'name' => 'IT & Software',
        'slug' => 'it-software',
    ]);

    JobList::create([
        'company_id' => $company->id,
        'category_id' => $software->id,
        'title' => 'Backend Engineer',
        'slug' => 'backend-engineer',
        'description' => 'Build APIs.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => 'active',
    ]);

    JobList::create([
        'company_id' => $company->id,
        'category_id' => $software->id,
        'title' => 'Frontend Engineer',
        'slug' => 'frontend-engineer',
        'description' => 'Build interfaces.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => 'active',
    ]);

    JobList::create([
        'company_id' => $company->id,
        'category_id' => $marketing->id,
        'title' => 'Marketing Lead',
        'slug' => 'marketing-lead',
        'description' => 'Lead campaigns.',
        'location' => 'Dhaka',
        'job_type' => 'full-time',
        'status' => 'active',
    ]);

    $response = $this->get(route('home'));

    $response->assertSuccessful();
    $response->assertSeeInOrder(['IT & Software', 'Sales & Marketing']);
    $response->assertSee('2 Jobs');
    $response->assertSee('1 Job');
});
