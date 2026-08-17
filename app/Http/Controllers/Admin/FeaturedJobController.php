<?php

namespace App\Http\Controllers\Admin;

use App\Enums\JobStatus;
use App\Http\Controllers\Controller;
use App\Models\JobList;

class FeaturedJobController extends Controller
{
    public function index()
    {
        $this->authorize('moderateAny', JobList::class);

        $jobs = JobList::query()
            ->with(['company', 'category'])
            ->where('status', JobStatus::Active->value)
            ->when(request('search'), function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%'.request('search').'%')
                        ->orWhereHas('company', function ($companyQuery) {
                            $companyQuery->where('name', 'like', '%'.request('search').'%');
                        });
                });
            })
            ->when(request('featured') === '1', fn ($query) => $query->currentlyFeatured())
            ->when(request('featured') === '0', function ($query) {
                $query->where(function ($featuredQuery) {
                    $featuredQuery->where('is_featured', false)
                        ->orWhere(function ($expired) {
                            $expired->where('is_featured', true)
                                ->whereNotNull('featured_until')
                                ->where('featured_until', '<=', now());
                        });
                });
            })
            ->orderedForDiscovery()
            ->paginate(10)
            ->withQueryString();

        return view('backend.admin.jobs.featured.index', compact('jobs'));
    }

    public function toggle(JobList $job)
    {
        $this->authorize('feature', $job);

        if ($job->isCurrentlyFeatured()) {
            $job->update([
                'is_featured' => false,
                'featured_until' => null,
            ]);

            return back()->with('success', 'Job removed from featured listings.');
        }

        $job->update([
            'is_featured' => true,
            'featured_until' => null,
        ]);

        return back()->with('success', 'Job is now featured on the homepage and job board.');
    }
}
