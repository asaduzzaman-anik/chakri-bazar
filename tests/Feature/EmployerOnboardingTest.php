<?php

use App\Models\Company;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('shows a company setup wizard on the employer dashboard when profile is incomplete', function () {
    $employer = User::factory()->employer()->create();

    $this->actingAs($employer)
        ->get(route('employer.dashboard'))
        ->assertSuccessful()
        ->assertSee('Set up your company profile')
        ->assertSee('Create Company Profile')
        ->assertSee(route('employer.company-profile.edit'), false);
});

it('hides the setup wizard when the company profile is complete', function () {
    $employer = User::factory()->employer()->create();

    Company::factory()->forEmployer($employer)->create([
        'location' => 'Dhaka',
        'description' => 'A complete company profile.',
    ]);

    $this->actingAs($employer)
        ->get(route('employer.dashboard'))
        ->assertSuccessful()
        ->assertDontSee('Set up your company profile')
        ->assertDontSee('Finish your company profile');
});

it('prompts employers to finish a sparse company profile', function () {
    $employer = User::factory()->employer()->create();

    Company::factory()->forEmployer($employer)->create([
        'location' => null,
        'description' => null,
    ]);

    $this->actingAs($employer)
        ->get(route('employer.dashboard'))
        ->assertSuccessful()
        ->assertSee('Finish your company profile')
        ->assertSee('Complete Profile');
});
