<?php

namespace Database\Factories;

use App\Enums\JobStatus;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<JobList>
 */
class JobListFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->jobTitle();

        return [
            'company_id' => Company::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title).'-'.fake()->unique()->numerify('####'),
            'description' => fake()->paragraphs(3, true),
            'responsibilities' => fake()->paragraphs(2, true),
            'requirements' => fake()->paragraphs(2, true),
            'location' => fake()->randomElement(['Dhaka', 'Chattogram', 'Sylhet', 'Rajshahi', 'Khulna', 'Remote']),
            'job_type' => fake()->randomElement(['full-time', 'part-time', 'remote', 'internship', 'contract']),
            'salary_range' => fake()->optional()->randomElement(['৳20k - ৳35k', '৳35k - ৳60k', '৳60k - ৳90k', 'Negotiable']),
            'experience' => fake()->optional()->randomElement(['Entry Level', '1-3 Years', '3-5 Years', '5+ Years']),
            'deadline' => fake()->optional()->dateTimeBetween('+1 week', '+60 days'),
            'status' => JobStatus::Active->value,
            'is_featured' => false,
            'featured_until' => null,
        ];
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::Pending->value,
            'is_featured' => false,
            'featured_until' => null,
        ]);
    }

    public function active(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::Active->value,
        ]);
    }

    public function featured(?\DateTimeInterface $until = null): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::Active->value,
            'is_featured' => true,
            'featured_until' => $until,
        ]);
    }

    public function rejected(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::Rejected->value,
            'is_featured' => false,
            'featured_until' => null,
        ]);
    }

    public function closed(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => JobStatus::Closed->value,
            'is_featured' => false,
            'featured_until' => null,
        ]);
    }
}
