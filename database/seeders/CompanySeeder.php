<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $user = User::first();

        if (! $user) {
            $user = User::factory()->create([
                'name' => 'Demo Employer',
                'email' => 'employer@example.com',
            ]);
        }

        $companies = [
            ['name' => 'TechSoft BD', 'location' => 'Dhaka'],
            ['name' => 'Creative IT', 'location' => 'Remote'],
            ['name' => 'MarketPro Bangladesh', 'location' => 'Chattogram'],
        ];

        foreach ($companies as $company) {
            Company::create([
                'user_id' => $user->id,
                'name' => $company['name'],
                'slug' => Str::slug($company['name']),
                'location' => $company['location'],
                'description' => 'A growing company hiring talented professionals.',
            ]);
        }
    }
}
