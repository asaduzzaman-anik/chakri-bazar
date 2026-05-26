<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Employer\JobStoreRequest;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobList;
use Illuminate\Support\Str;

class JobController extends Controller
{
    private function getEmployerCompany()
    {
        return Company::where('user_id', auth()->id())->first();
    }

    public function index()
    {
        $company = $this->getEmployerCompany();

        if (! $company) {
            return redirect()->route('employer.company-profile.edit')
                ->with('warning', 'Please complete your company profile first.');
        }

        $jobs = JobList::with('category')
            ->where('company_id', $company->id)
            ->latest()
            ->paginate(10);

        return view('backend.employer.jobs.index', compact('jobs'));
    }

    public function create()
    {
        $company = $this->getEmployerCompany();

        if (! $company) {
            return redirect()->route('employer.company-profile.edit')
                ->with('warning', 'Please complete your company profile first.');
        }

        $categories = Category::orderBy('name', 'asc')->get();

        return view('backend.employer.jobs.create', compact('categories'));
    }

    public function store(JobStoreRequest $request)
    {
        $company = $this->getEmployerCompany();

        if (! $company) {
            return redirect()->route('employer.company-profile.edit')
                ->with('warning', 'Please complete your company profile first.');
        }

        JobList::create([
            'company_id' => $company->id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'slug' => Str::slug($request->title).'-'.uniqid(),
            'description' => $request->description,
            'responsibilities' => $request->responsibilities,
            'requirements' => $request->requirements,
            'location' => $request->location,
            'job_type' => $request->job_type,
            'salary_range' => $request->salary_range,
            'experience' => $request->experience,
            'deadline' => $request->deadline,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Job posted successfully and sent for admin review.');
    }
}
