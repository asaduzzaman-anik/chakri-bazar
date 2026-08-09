<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\Company;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CompanySeeder extends Seeder
{
    public function run(): void
    {
        $companies = [
            [
                'employer' => [
                    'name' => 'Rahim Employer',
                    'email' => 'employer@chakribazar.com',
                ],
                'name' => 'TechSoft BD',
                'location' => 'Dhaka',
                'website' => 'https://techsoftbd.example',
                'description' => 'Building software products for Bangladesh businesses.',
            ],
            [
                'employer' => [
                    'name' => 'Karim Employer',
                    'email' => 'employer2@chakribazar.com',
                ],
                'name' => 'Creative IT',
                'location' => 'Remote',
                'website' => 'https://creativeit.example',
                'description' => 'A remote-first design and development studio.',
            ],
            [
                'employer' => [
                    'name' => 'Nadia Employer',
                    'email' => 'employer3@chakribazar.com',
                ],
                'name' => 'MarketPro Bangladesh',
                'location' => 'Chattogram',
                'website' => 'https://marketpro.example',
                'description' => 'Growth marketing agency hiring across Bangladesh.',
            ],
        ];

        foreach ($companies as $companyData) {
            $employer = User::updateOrCreate(
                ['email' => $companyData['employer']['email']],
                [
                    'name' => $companyData['employer']['name'],
                    'password' => 'password123',
                    'role' => Role::Employer->value,
                    'email_verified_at' => now(),
                ]
            );

            Company::updateOrCreate(
                ['slug' => Str::slug($companyData['name'])],
                [
                    'user_id' => $employer->id,
                    'name' => $companyData['name'],
                    'logo' => null,
                    'website' => $companyData['website'],
                    'location' => $companyData['location'],
                    'description' => $companyData['description'],
                ]
            );
        }
    }
}
