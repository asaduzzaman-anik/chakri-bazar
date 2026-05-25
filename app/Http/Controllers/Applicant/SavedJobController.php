<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\JobList;
use App\Models\SavedJob;

class SavedJobController extends Controller
{
    public function index()
    {
        $savedJobs = SavedJob::with('jobList.company')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('backend.applicant.saved-jobs.index', compact('savedJobs'));
    }

    public function store(JobList $job)
    {
        SavedJob::firstOrCreate([
            'user_id' => auth()->id(),
            'job_list_id' => $job->id,
        ]);

        return back()->with('success', 'Job saved successfully.');
    }

    public function destroy(SavedJob $savedJob)
    {
        abort_if($savedJob->user_id !== auth()->id(), 403);

        $savedJob->delete();

        return back()->with('success', 'Saved job removed.');
    }
}
