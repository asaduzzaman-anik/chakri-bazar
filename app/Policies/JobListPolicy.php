<?php

namespace App\Policies;

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Models\JobList;
use App\Models\User;

class JobListPolicy
{
    public function viewAny(User $user): bool
    {
        return $this->isEmployerWithCompany($user);
    }

    public function view(User $user, JobList $jobList): bool
    {
        return $this->ownsJob($user, $jobList);
    }

    public function create(User $user): bool
    {
        return $this->isEmployerWithCompany($user);
    }

    public function update(User $user, JobList $jobList): bool
    {
        return $this->ownsJob($user, $jobList);
    }

    public function delete(User $user, JobList $jobList): bool
    {
        return $this->ownsJob($user, $jobList);
    }

    public function close(User $user, JobList $jobList): bool
    {
        return $this->ownsJob($user, $jobList)
            && $jobList->status === JobStatus::Active->value;
    }

    public function reopen(User $user, JobList $jobList): bool
    {
        return $this->ownsJob($user, $jobList)
            && $jobList->status === JobStatus::Closed->value;
    }

    public function moderateAny(User $user): bool
    {
        return $user->role === Role::Admin->value;
    }

    public function approve(User $user, JobList $jobList): bool
    {
        return $user->role === Role::Admin->value
            && $jobList->status === JobStatus::Pending->value;
    }

    public function reject(User $user, JobList $jobList): bool
    {
        return $user->role === Role::Admin->value
            && $jobList->status === JobStatus::Pending->value;
    }

    public function feature(User $user, JobList $jobList): bool
    {
        if ($jobList->status !== JobStatus::Active->value) {
            return false;
        }

        if ($user->role === Role::Admin->value) {
            return true;
        }

        return $this->ownsJob($user, $jobList);
    }

    private function isEmployerWithCompany(User $user): bool
    {
        return $user->role === Role::Employer->value
            && $user->company !== null;
    }

    private function ownsJob(User $user, JobList $jobList): bool
    {
        return $this->isEmployerWithCompany($user)
            && $user->company->id === $jobList->company_id;
    }
}
