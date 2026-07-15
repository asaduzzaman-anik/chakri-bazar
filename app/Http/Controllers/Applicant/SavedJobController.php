<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\JobList;
use App\Models\SavedJob;
use Illuminate\Http\Request;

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

    public function store(Request $request, JobList $job)
    {
        SavedJob::firstOrCreate([
            'user_id' => auth()->id(),
            'job_list_id' => $job->id,
        ]);

        $message = 'Job saved successfully.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function destroyByJob(Request $request, JobList $job)
    {
        SavedJob::where('user_id', auth()->id())
            ->where('job_list_id', $job->id)
            ->delete();

        $message = 'Job removed from saved jobs.';

        if ($request->expectsJson()) {
            return response()->json(['message' => $message]);
        }

        return back()->with('success', $message);
    }

    public function destroy(SavedJob $savedJob)
    {
        abort_if($savedJob->user_id !== auth()->id(), 403);

        $savedJob->delete();

        return back()->with('success', 'Saved job removed.');
    }
}
