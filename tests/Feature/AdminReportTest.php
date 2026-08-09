<?php

use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows the admin reports page with seeded stats', function () {
    $admin = User::factory()->admin()->create();
    $company = Company::factory()->create(['name' => 'Report Co']);
    $job = JobList::factory()->for($company)->active()->create(['title' => 'Report Job']);
    JobApplication::factory()->for($job)->count(2)->create();

    $this->actingAs($admin)
        ->get(route('admin.reports.index'))
        ->assertSuccessful()
        ->assertSee('Report Co')
        ->assertSee('Report Job');
});

it('forbids non-admins from viewing reports', function () {
    $employer = User::factory()->employer()->create();

    $this->actingAs($employer)
        ->get(route('admin.reports.index'))
        ->assertForbidden();
});
