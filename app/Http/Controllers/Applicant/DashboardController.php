<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\SavedJob;

class DashboardController extends Controller
{
    public function index()
    {
        $userId = auth()->id();

        $totalApplications = JobApplication::where('user_id', $userId)->count();

        $savedJobs = SavedJob::where('user_id', $userId)->count();

        $shortlisted = JobApplication::where('user_id', $userId)
            ->where('status', 'shortlisted')
            ->count();

        $recentApplications = JobApplication::with('jobList.company')
            ->where('user_id', $userId)
            ->latest()
            ->limit(5)
            ->get();

        return view('backend.applicant.dashboard', compact(
            'totalApplications',
            'savedJobs',
            'shortlisted',
            'recentApplications'
        ));
    }
}
