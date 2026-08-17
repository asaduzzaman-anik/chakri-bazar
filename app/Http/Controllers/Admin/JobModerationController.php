<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JobStatus;
use App\Events\JobListRejected;
use App\Http\Controllers\Controller;
use App\Models\JobList;

class JobModerationController extends Controller
{
    public function index()
    {
        $this->authorize('moderateAny', JobList::class);

        $jobs = JobList::query()
            ->with(['company', 'category'])
            ->where('status', JobStatus::Pending->value)
            ->when(request('search'), function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%'.request('search').'%')
                        ->orWhereHas('company', function ($companyQuery) {
                            $companyQuery->where('name', 'like', '%'.request('search').'%');
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('backend.admin.jobs.moderation.index', compact('jobs'));
    }

    public function approve(JobList $job)
    {
        $this->authorize('approve', $job);

        $job->update([
            'status' => JobStatus::Active->value,
        ]);

        return back()->with('success', 'Job approved and is now live.');
    }

    public function reject(JobList $job)
    {
        $this->authorize('reject', $job);

        $job->update([
            'status' => JobStatus::Rejected->value,
            'is_featured' => false,
            'featured_until' => null,
        ]);

        JobListRejected::dispatch($job);

        return back()->with('success', 'Job rejected.');
    }
}
