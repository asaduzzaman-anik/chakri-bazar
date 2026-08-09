<?php

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\ApplicantProfile;
use App\Models\Company;
use App\Models\JobList;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('seeds admin, employer-owned companies, applicants, and demo jobs', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::query()->where('email', 'admin@chakribazar.com')->first();
    $employer = User::query()->where('email', 'employer@chakribazar.com')->first();
    $applicant = User::query()->where('email', 'applicant@chakribazar.com')->first();

    expect($admin?->role)->toBe(Role::Admin->value)
        ->and($employer?->role)->toBe(Role::Employer->value)
        ->and($applicant?->role)->toBe(Role::Applicant->value)
        ->and(Company::count())->toBe(3)
        ->and(Company::query()->pluck('user_id')->unique()->count())->toBe(3)
        ->and(Company::query()->where('user_id', $admin->id)->exists())->toBeFalse()
        ->and(ApplicantProfile::count())->toBe(3)
        ->and(JobList::query()->where('status', JobStatus::Active->value)->count())->toBeGreaterThan(0)
        ->and(JobList::query()->where('status', JobStatus::Pending->value)->count())->toBeGreaterThan(0);
});
