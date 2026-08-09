<?php

namespace Database\Seeders;

use App\Enums\Role;
use App\Models\ApplicantProfile;
use App\Models\User;
use Illuminate\Database\Seeder;

class ApplicantSeeder extends Seeder
{
    public function run(): void
    {
        $applicants = [
            [
                'name' => 'Asaduzzaman Anik',
                'email' => 'applicant@chakribazar.com',
                'phone' => '01711000001',
                'address' => 'Mirpur, Dhaka',
                'skills' => 'Laravel, PHP, MySQL, Tailwind CSS',
                'experience' => '2 years building web applications with Laravel.',
                'education' => 'BSc in Computer Science, DU',
                'resume_path' => 'resumes/demo-anik.pdf',
            ],
            [
                'name' => 'Farhana Rahman',
                'email' => 'applicant2@chakribazar.com',
                'phone' => '01711000002',
                'address' => 'Agrabad, Chattogram',
                'skills' => 'React, JavaScript, UI Design',
                'experience' => 'Frontend developer focused on accessible interfaces.',
                'education' => 'BSc in Software Engineering, CUET',
                'resume_path' => 'resumes/demo-farhana.pdf',
            ],
            [
                'name' => 'Imran Hossain',
                'email' => 'applicant3@chakribazar.com',
                'phone' => '01711000003',
                'address' => 'Sylhet Sadar, Sylhet',
                'skills' => 'Digital Marketing, SEO, Content Strategy',
                'experience' => 'Marketing specialist with agency experience.',
                'education' => 'MBA, North South University',
                'resume_path' => 'resumes/demo-imran.pdf',
            ],
        ];

        foreach ($applicants as $applicantData) {
            $user = User::updateOrCreate(
                ['email' => $applicantData['email']],
                [
                    'name' => $applicantData['name'],
                    'password' => 'password123',
                    'role' => Role::Applicant->value,
                    'email_verified_at' => now(),
                ]
            );

            ApplicantProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'phone' => $applicantData['phone'],
                    'address' => $applicantData['address'],
                    'skills' => $applicantData['skills'],
                    'experience' => $applicantData['experience'],
                    'education' => $applicantData['education'],
                    'resume_path' => $applicantData['resume_path'],
                ]
            );
        }
    }
}
