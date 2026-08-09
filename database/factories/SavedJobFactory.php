<?php

namespace Database\Factories;

use App\Models\JobList;
use App\Models\SavedJob;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SavedJob>
 */
class SavedJobFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'job_list_id' => JobList::factory()->active(),
            'user_id' => User::factory()->applicant(),
        ];
    }
}
