<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobList;

class DashboardController extends Controller
{
    public function index()
    {
        $company = Company::where('user_id', auth()->id())->first();

        $totalJobs = 0;
        $activeJobs = 0;
        $totalApplicants = 0;
        $recentJobs = collect();

        if ($company) {
            $totalJobs = JobList::where('company_id', $company->id)->count();

            $activeJobs = JobList::where('company_id', $company->id)
                ->where('status', 'active')
                ->count();

            $totalApplicants = JobApplication::whereHas('jobList', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })->count();

            $recentJobs = JobList::where('company_id', $company->id)
                ->withCount('applications')
                ->latest()
                ->limit(5)
                ->get();
        }

        $needsCompanySetup = $company === null
            || blank($company->location)
            || blank($company->description);

        return view('backend.employer.dashboard', compact(
            'company',
            'totalJobs',
            'activeJobs',
            'totalApplicants',
            'recentJobs',
            'needsCompanySetup'
        ));
    }
}
