<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;

class JobController extends Controller
{
    public function index()
    {
        $jobs = [
            [
                'slug' => 'laravel-developer',
                'title' => 'Laravel Developer',
                'company' => 'TechSoft BD',
                'location' => 'Dhaka',
                'type' => 'Full-time',
                'salary' => '৳35k - ৳60k',
            ],
            [
                'slug' => 'frontend-developer',
                'title' => 'Frontend Developer',
                'company' => 'Creative IT',
                'location' => 'Remote',
                'type' => 'Contract',
                'salary' => '৳25k - ৳45k',
            ],
        ];

        return view('frontend.jobs.index', compact('jobs'));
    }

    public function show($job)
    {
        return view('frontend.jobs.show');
    }
}
