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
        $pendingJobs = JobList::where('status', 'pending')->count();
        $totalApplications = JobApplication::count();

        $recentPendingJobs = JobList::with(['company', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->limit(5)
            ->get();

        return view('backend.admin.dashboard', compact(
            'totalUsers',
            'totalCompanies',
            'totalJobs',
            'pendingJobs',
            'totalApplications',
            'recentPendingJobs'
        ));
    }
}
