<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JobList;

class JobModerationController extends Controller
{
    public function index()
    {
        $jobs = JobList::with(['company', 'category'])
            ->latest()
            ->paginate(10);

        return view('backend.admin.jobs.moderation.index', compact('jobs'));
    }

    public function approve(JobList $job)
    {
        $job->update([
            'status' => 'active',
        ]);

        return back()->with('success', 'Job approved successfully.');
    }

    public function reject(JobList $job)
    {
        $job->update([
            'status' => 'rejected',
        ]);

        return back()->with('success', 'Job rejected successfully.');
    }
}
