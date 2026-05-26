<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobList;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'total_applicants' => User::where('role', 'applicant')->count(),
            'total_employers' => User::where('role', 'employer')->count(),
            'total_companies' => Company::count(),
            'total_jobs' => JobList::count(),
            'active_jobs' => JobList::where('status', 'active')->count(),
            'pending_jobs' => JobList::where('status', 'pending')->count(),
            'total_applications' => JobApplication::count(),
        ];

        $jobsByStatus = JobList::select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();

        $usersByRole = User::select('role', DB::raw('COUNT(*) as total'))
            ->groupBy('role')
            ->get();

        $topCompanies = Company::withCount('jobLists')
            ->orderByDesc('job_lists_count')
            ->limit(5)
            ->get();

        $topJobs = JobList::with('company')
            ->withCount('applications')
            ->orderByDesc('applications_count')
            ->limit(5)
            ->get();

        return view('backend.admin.reports.index', compact(
            'stats',
            'jobsByStatus',
            'usersByRole',
            'topCompanies',
            'topJobs'
        ));
    }
}
