<?php

namespace Database\Seeders;

use App\Enums\JobStatus;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class JobListSeeder extends Seeder
{
    public function run(): void
    {
        $companies = Company::query()->orderBy('id')->get();
        $categories = Category::query()->orderBy('id')->get();

        if ($companies->isEmpty() || $categories->isEmpty()) {
            return;
        }

        $jobs = [
            [
                'title' => 'Laravel Developer',
                'company' => 'TechSoft BD',
                'category' => 'IT & Software',
                'location' => 'Dhaka',
                'job_type' => 'full-time',
                'salary_range' => '৳35k - ৳60k',
                'experience' => '1-3 Years',
                'status' => JobStatus::Active->value,
                'is_featured' => true,
            ],
            [
                'title' => 'Frontend Developer',
                'company' => 'Creative IT',
                'category' => 'IT & Software',
                'location' => 'Remote',
                'job_type' => 'remote',
                'salary_range' => '৳25k - ৳50k',
                'experience' => 'Entry Level',
                'status' => JobStatus::Active->value,
                'is_featured' => true,
            ],
            [
                'title' => 'Digital Marketing Executive',
                'company' => 'MarketPro Bangladesh',
                'category' => 'Sales & Marketing',
                'location' => 'Chattogram',
                'job_type' => 'full-time',
                'salary_range' => '৳20k - ৳35k',
                'experience' => '1-3 Years',
                'status' => JobStatus::Active->value,
                'is_featured' => false,
            ],
            [
                'title' => 'Customer Support Associate',
                'company' => 'TechSoft BD',
                'category' => 'Customer Support',
                'location' => 'Dhaka',
                'job_type' => 'full-time',
                'salary_range' => '৳18k - ৳28k',
                'experience' => 'Entry Level',
                'status' => JobStatus::Pending->value,
                'is_featured' => false,
            ],
            [
                'title' => 'HR Officer',
                'company' => 'Creative IT',
                'category' => 'Human Resources',
                'location' => 'Remote',
                'job_type' => 'part-time',
                'salary_range' => '৳15k - ৳25k',
                'experience' => '1-3 Years',
                'status' => JobStatus::Pending->value,
                'is_featured' => false,
            ],
        ];

        foreach ($jobs as $job) {
            $company = $companies->firstWhere('name', $job['company']) ?? $companies->first();
            $category = $categories->firstWhere('name', $job['category']) ?? $categories->first();

            JobList::updateOrCreate(
                ['slug' => Str::slug($job['title'])],
                [
                    'company_id' => $company->id,
                    'category_id' => $category->id,
                    'title' => $job['title'],
                    'description' => 'We are looking for a skilled professional to join our growing team.',
                    'responsibilities' => 'Deliver assigned work, collaborate with teammates, and maintain quality.',
                    'requirements' => 'Strong communication skills and relevant domain experience.',
                    'location' => $job['location'],
                    'job_type' => $job['job_type'],
                    'salary_range' => $job['salary_range'],
                    'experience' => $job['experience'],
                    'deadline' => now()->addDays(30),
                    'status' => $job['status'],
                    'is_featured' => $job['is_featured'],
                    'featured_until' => null,
                ]
            );
        }
    }
}
