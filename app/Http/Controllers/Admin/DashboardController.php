<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobList;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalCompanies = Company::count();
        $totalJobs = JobList::count();
        $activeJobs = JobList::where('status', 'active')->count();
        $totalApplications = JobApplication::count();

        $recentJobs = JobList::with(['company', 'category'])
            ->latest()
            ->limit(5)
            ->get();

        return view('backend.admin.dashboard', compact(
            'totalUsers',
            'totalCompanies',
            'totalJobs',
            'activeJobs',
            'totalApplications',
            'recentJobs'
        ));
    }
}
