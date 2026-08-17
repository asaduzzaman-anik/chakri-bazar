<?php

use App\Enums\JobStatus;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows only currently featured active jobs on the homepage', function () {
    $featured = JobList::factory()->featured()->create([
        'title' => 'Featured Laravel Role',
    ]);

    JobList::factory()->active()->create([
        'title' => 'Regular Active Role',
    ]);

    JobList::factory()->pending()->create([
        'title' => 'Hidden Pending Job',
    ]);

    JobList::factory()->featured(now()->subDay())->create([
        'title' => 'Expired Featured Role',
    ]);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('Featured Laravel Role')
        ->assertSee($featured->company->name)
        ->assertDontSee('Regular Active Role')
        ->assertDontSee('Hidden Pending Job')
        ->assertDontSee('Expired Featured Role');
});

it('shows an empty featured state when nothing is curated', function () {
    JobList::factory()->active()->create([
        'title' => 'Unfeatured Active Role',
    ]);

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('No featured jobs right now')
        ->assertDontSee('Unfeatured Active Role');
});

it('orders popular categories by active job count', function () {
    $company = Company::factory()->create();
    $marketing = Category::factory()->create(['name' => 'Sales & Marketing']);
    $software = Category::factory()->create(['name' => 'IT & Software']);

    JobList::factory()->for($company)->for($software)->active()->count(2)->create();
    JobList::factory()->for($company)->for($marketing)->active()->create();

    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSeeInOrder(['IT & Software', 'Sales & Marketing'])
        ->assertSee('2 Jobs')
        ->assertSee('1 Job');
});
