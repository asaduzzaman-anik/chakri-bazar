<?php

use App\Enums\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('forbids applicants from accessing the employer dashboard', function () {
    $applicant = User::factory()->create(['role' => Role::Applicant->value]);

    $this->actingAs($applicant)
        ->get(route('employer.dashboard'))
        ->assertForbidden();
});

it('forbids employers from accessing the admin dashboard', function () {
    $employer = User::factory()->create(['role' => Role::Employer->value]);

    $this->actingAs($employer)
        ->get(route('admin.dashboard'))
        ->assertForbidden();
});

it('allows an applicant to access the applicant dashboard', function () {
    $applicant = User::factory()->create(['role' => Role::Applicant->value]);

    $this->actingAs($applicant)
        ->get(route('applicant.dashboard'))
        ->assertSuccessful();
});
