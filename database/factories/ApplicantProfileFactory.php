<?php

namespace Database\Factories;

use App\Models\ApplicantProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ApplicantProfile>
 */
class ApplicantProfileFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->applicant(),
            'phone' => fake()->numerify('01#########'),
            'address' => fake()->address(),
            'skills' => implode(', ', fake()->words(5)),
            'experience' => fake()->paragraph(),
            'education' => fake()->sentence(),
            'resume_path' => 'resumes/'.fake()->uuid().'.pdf',
        ];
    }

    public function withoutResume(): static
    {
        return $this->state(fn (array $attributes) => [
            'resume_path' => null,
        ]);
    }
}
