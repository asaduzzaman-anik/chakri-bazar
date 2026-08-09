<?php

namespace Database\Factories;

use App\Enums\ApplicationStatus;
use App\Models\JobApplication;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<JobApplication>
 */
class JobApplicationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'job_list_id' => JobList::factory()->active(),
            'user_id' => User::factory()->applicant(),
            'resume_path' => 'resumes/'.fake()->uuid().'.pdf',
            'cover_letter' => fake()->optional()->paragraph(),
            'status' => ApplicationStatus::Applied->value,
        ];
    }

    public function applied(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Applied->value,
        ]);
    }

    public function shortlisted(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Shortlisted->value,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Rejected->value,
        ]);
    }

    public function hired(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => ApplicationStatus::Hired->value,
        ]);
    }
}
