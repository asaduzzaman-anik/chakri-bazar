<?php

namespace App\Policies;

use App\Enums\Role;
use App\Models\JobApplication;
use App\Models\User;

class JobApplicationPolicy
{
    public function viewAny(User $user): bool
    {
        if ($user->role === Role::Applicant->value) {
            return true;
        }

        return $user->role === Role::Employer->value
            && $user->company !== null;
    }

    public function view(User $user, JobApplication $jobApplication): bool
    {
        return $this->applicantOwns($user, $jobApplication)
            || $this->employerOwns($user, $jobApplication);
    }

    public function create(User $user): bool
    {
        return $user->role === Role::Applicant->value;
    }

    public function update(User $user, JobApplication $jobApplication): bool
    {
        return $this->employerOwns($user, $jobApplication);
    }

    public function delete(User $user, JobApplication $jobApplication): bool
    {
        return $this->applicantOwns($user, $jobApplication);
    }

    private function applicantOwns(User $user, JobApplication $jobApplication): bool
    {
        return $user->role === Role::Applicant->value
            && $jobApplication->user_id === $user->id;
    }

    private function employerOwns(User $user, JobApplication $jobApplication): bool
    {
        if ($user->role !== Role::Employer->value || $user->company === null) {
            return false;
        }

        $jobApplication->loadMissing('jobList');

        return $jobApplication->jobList !== null
            && $jobApplication->jobList->company_id === $user->company->id;
    }
}
