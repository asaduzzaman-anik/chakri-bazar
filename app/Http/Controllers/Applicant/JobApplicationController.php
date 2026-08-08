<?php

namespace App\Http\Controllers\Applicant;

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Applicant\ApplyJobRequest;
use App\Models\JobApplication;
use App\Models\JobList;
use App\Notifications\ApplicationSubmitted;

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

    public function store(ApplyJobRequest $request, JobList $job)
    {
        if ($job->status !== JobStatus::Active->value) {
            return back()->with('error', 'This job is not open for applications.');
        }

        if ($job->deadline && $job->deadline->copy()->endOfDay()->isPast()) {
            return back()->with('error', 'The application deadline for this job has passed.');
        }

        $resumePath = auth()->user()->applicantProfile?->resume_path;

        if (! $resumePath) {
            return redirect()
                ->route('applicant.profile.edit')
                ->with('error', 'Please upload your resume before applying.');
        }

        $alreadyApplied = JobApplication::where('user_id', auth()->id())
            ->where('job_list_id', $job->id)
            ->exists();

        if ($alreadyApplied) {
            return back()->with('error', 'You have already applied for this job.');
        }

        $application = JobApplication::create([
            'user_id' => auth()->id(),
            'job_list_id' => $job->id,
            'resume_path' => $resumePath,
            'cover_letter' => $request->validated('cover_letter'),
            'status' => ApplicationStatus::Applied->value,
        ]);

        $job->loadMissing('company.user');

        $job->company?->user?->notify(new ApplicationSubmitted($application));

        return back()->with('success', 'Application submitted successfully.');
    }
}
