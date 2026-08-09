<?php

namespace Database\Factories;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->company();

        return [
            'user_id' => User::factory()->employer(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numerify('###'),
            'logo' => null,
            'website' => fake()->optional()->url(),
            'location' => fake()->randomElement(['Dhaka', 'Chattogram', 'Sylhet', 'Rajshahi', 'Khulna', 'Remote']),
            'description' => fake()->paragraph(),
        ];
    }

    public function forEmployer(User $employer): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $employer->id,
        ]);
    }
}
