<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\JobList;
use App\Models\SavedJob;

class HomeController extends Controller
{
    public function index()
    {
        $popularCategories = Category::query()
            ->withCount(['jobLists as active_jobs_count' => function ($query) {
                $query->where('status', 'active');
            }])
            ->orderByDesc('active_jobs_count')
            ->orderBy('name')
            ->take(8)
            ->get();

        $featuredJobs = JobList::query()
            ->with(['company', 'category'])
            ->currentlyFeatured()
            ->latest()
            ->take(6)
            ->get();

        $savedJobIds = SavedJob::idsForApplicant(
            auth()->user()?->role === 'applicant' ? auth()->id() : null,
            $featuredJobs->pluck('id')
        );

        return view('frontend.home', compact('popularCategories', 'featuredJobs', 'savedJobIds'));
    }
}
