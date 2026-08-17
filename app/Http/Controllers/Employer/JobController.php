<?php

namespace App\Http\Controllers\Employer;

use App\Enums\JobStatus;
use App\Events\JobApplicationStatusChanged;
use App\Events\JobListSubmitted;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employer\JobStoreRequest;
use App\Http\Requests\Employer\UpdateApplicationStatusRequest;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobApplication;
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

        $this->authorize('viewAny', JobList::class);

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

        $this->authorize('create', JobList::class);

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

        $this->authorize('create', JobList::class);

        $job = JobList::create([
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
            'status' => JobStatus::Pending->value,
        ]);

        JobListSubmitted::dispatch($job);

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Job submitted successfully and is awaiting admin approval.');
    }

    public function edit(JobList $job)
    {
        $this->authorize('update', $job);

        $categories = Category::orderBy('name')->get();

        return view('backend.employer.jobs.edit', compact('job', 'categories'));
    }

    public function update(JobStoreRequest $request, JobList $job)
    {
        $this->authorize('update', $job);

        $data = [
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'responsibilities' => $request->responsibilities,
            'requirements' => $request->requirements,
            'location' => $request->location,
            'job_type' => $request->job_type,
            'salary_range' => $request->salary_range,
            'experience' => $request->experience,
            'deadline' => $request->deadline,
        ];

        $resubmittedForApproval = $job->status === JobStatus::Rejected->value;

        if ($resubmittedForApproval) {
            $data['status'] = JobStatus::Pending->value;
        }

        $job->update($data);

        return redirect()
            ->route('employer.jobs.index')
            ->with(
                'success',
                $resubmittedForApproval || $job->status === JobStatus::Pending->value
                    ? 'Job updated and is awaiting admin approval.'
                    : 'Job updated successfully.'
            );
    }

    public function destroy(JobList $job)
    {
        $this->authorize('delete', $job);

        $job->delete();

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Job deleted successfully.');
    }

    public function close(JobList $job)
    {
        $this->authorize('close', $job);

        $job->update([
            'status' => JobStatus::Closed->value,
            'is_featured' => false,
            'featured_until' => null,
        ]);

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Job closed successfully.');
    }

    public function reopen(JobList $job)
    {
        $this->authorize('reopen', $job);

        $job->update([
            'status' => JobStatus::Pending->value,
            'is_featured' => false,
            'featured_until' => null,
        ]);

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Job reopened and submitted for admin approval.');
    }

    public function toggleFeature(JobList $job)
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

    public function applicants()
    {
        $company = $this->getEmployerCompany();

        if (! $company) {
            return redirect()
                ->route('employer.company-profile.edit')
                ->with('warning', 'Please create your company profile first.');
        }

        $this->authorize('viewAny', JobApplication::class);

        $applications = JobApplication::with(['jobList', 'user.applicantProfile'])
            ->whereHas('jobList', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->latest()
            ->paginate(10);

        return view('backend.employer.applicants.index', compact('applications'));
    }

    public function updateApplicationStatus(
        UpdateApplicationStatusRequest $request,
        JobApplication $application
    ) {
        $previousStatus = $application->status;
        $validated = $request->validated();

        $application->update($validated);

        if ($previousStatus !== $application->status) {
            JobApplicationStatusChanged::dispatch($application, $previousStatus);
        }

        return back()->with(
            'success',
            'Application status updated. The applicant will be notified.'
        );
    }
}
