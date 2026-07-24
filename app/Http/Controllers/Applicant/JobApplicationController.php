<?php

namespace App\Http\Controllers\Applicant;

use App\Enums\ApplicationStatus;
use App\Http\Controllers\Controller;
use App\Models\JobApplication;
use App\Models\JobList;

class JobApplicationController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', JobApplication::class);

        $applications = JobApplication::with('jobList.company')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('backend.applicant.applications.index', compact('applications'));
    }

    public function store(JobList $job)
    {
        $this->authorize('create', JobApplication::class);

        $alreadyApplied = JobApplication::where('user_id', auth()->id())
            ->where('job_list_id', $job->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'You have already applied for this job.');
        }

        JobApplication::create([
            'user_id' => auth()->id(),
            'job_list_id' => $job->id,
            'resume_path' => auth()->user()->applicantProfile?->resume_path,
            'status' => ApplicationStatus::Applied->value,
        ]);

        return back()->with('success', 'Application submitted successfully.');
    }
}
