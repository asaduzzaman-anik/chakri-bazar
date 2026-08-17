<?php

namespace App\Http\Controllers\Frontend;

use App\Enums\JobStatus;
use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\JobList;
use App\Models\SavedJob;

class JobController extends Controller
{
    public function index()
    {
        $jobs = JobList::with(['company', 'category'])
            ->where('status', JobStatus::Active->value)
            ->when(request('keyword'), function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%'.request('keyword').'%')
                        ->orWhere('description', 'like', '%'.request('keyword').'%');
                });
            })
            ->when(request('location'), function ($query) {
                $query->where('location', 'like', '%'.request('location').'%');
            })
            ->when(request('job_type'), function ($query) {
                $query->where('job_type', request('job_type'));
            })
            ->when(request('experience'), function ($query) {
                $query->where('experience', request('experience'));
            })
            ->when(request('category'), function ($query) {
                $query->whereHas('category', function ($q) {
                    $q->where('slug', request('category'));
                });
            })
            ->orderedForDiscovery()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name', 'asc')->get();

        $savedJobIds = SavedJob::idsForApplicant(
            auth()->user()?->role === 'applicant' ? auth()->id() : null,
            $jobs->getCollection()->pluck('id')
        );

        return view('frontend.jobs.index', compact('jobs', 'categories', 'savedJobIds'));
    }

    public function show(JobList $job)
    {
        if ($job->status !== JobStatus::Active->value && ! $this->canPreviewInactiveJob($job)) {
            abort(404);
        }

        $job->load(['company', 'category']);

        $user = auth()->user();
        $isApplicant = $user?->role === Role::Applicant->value;

        if ($isApplicant) {
            $user->loadMissing('applicantProfile');
        }

        $isSaved = SavedJob::idsForApplicant(
            $isApplicant ? $user?->id : null,
            [$job->id]
        )->contains($job->id);

        $alreadyApplied = $isApplicant
            ? $user->jobApplications()->where('job_list_id', $job->id)->exists()
            : false;

        $isExpired = $job->hasDeadlinePassed();

        return view('frontend.jobs.show', compact('job', 'isSaved', 'alreadyApplied', 'isExpired'));
    }

    private function canPreviewInactiveJob(JobList $job): bool
    {
        $user = auth()->user();

        if (! $user) {
            return false;
        }

        if ($user->role === Role::Admin->value) {
            return true;
        }

        return $user->role === Role::Employer->value
            && $user->company?->id === $job->company_id;
    }
}
