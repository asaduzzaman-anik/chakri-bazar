<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobListSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::first();
        $category = Category::first();

        $jobs = [
            [
                'title' => 'Laravel Developer',
                'location' => 'Dhaka',
                'job_type' => 'full-time',
                'salary_range' => '৳35k - ৳60k',
                'experience' => '1-3 Years',
            ],
            [
                'title' => 'Frontend Developer',
                'location' => 'Remote',
                'job_type' => 'remote',
                'salary_range' => '৳25k - ৳50k',
                'experience' => 'Entry Level',
            ],
            [
                'title' => 'Digital Marketing Executive',
                'location' => 'Chattogram',
                'job_type' => 'full-time',
                'salary_range' => '৳20k - ৳35k',
                'experience' => '1-3 Years',
            ],
        ];

        foreach ($jobs as $job) {
            JobList::create([
                'company_id' => $company->id,
                'category_id' => $category->id,
                'title' => $job['title'],
                'slug' => Str::slug($job['title']),
                'description' => 'We are looking for a skilled professional to join our growing team.',
                'responsibilities' => 'Develop features, collaborate with the team, and maintain project quality.',
                'requirements' => 'Good communication skills, basic technical knowledge, and willingness to learn.',
                'location' => $job['location'],
                'job_type' => $job['job_type'],
                'salary_range' => $job['salary_range'],
                'experience' => $job['experience'],
                'deadline' => now()->addDays(30),
                'status' => 'active',
            ]);
        }
    }
}
