<?php

namespace App\Http\Controllers\Employer;

use App\Enums\ApplicationStatus;
use App\Enums\JobStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Employer\JobStoreRequest;
use App\Models\Category;
use App\Models\Company;
use App\Models\JobApplication;
use App\Models\JobList;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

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
            'status' => JobStatus::Active->value,
        ]);

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Job posted successfully and is now live.');
    }

    public function edit(JobList $job)
    {
        $company = $this->getEmployerCompany();

        abort_if(! $company, 403);
        abort_if($job->company_id !== $company->id, 403);

        $categories = Category::orderBy('name')->get();

        return view('backend.employer.jobs.edit', compact('job', 'categories'));
    }

    public function update(JobStoreRequest $request, JobList $job)
    {
        $company = $this->getEmployerCompany();

        abort_if(! $company, 403);
        abort_if($job->company_id !== $company->id, 403);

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

        if (in_array($job->status, [
            JobStatus::Pending->value,
            JobStatus::Rejected->value,
        ], true)) {
            $data['status'] = JobStatus::Active->value;
        }

        $job->update($data);

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Job updated successfully.');
    }

    public function destroy(JobList $job)
    {
        $company = $this->getEmployerCompany();

        abort_if(! $company, 403);

        abort_if($job->company_id !== $company->id, 403);

        $job->delete();

        return redirect()
            ->route('employer.jobs.index')
            ->with('success', 'Job deleted successfully.');
    }

    public function applicants()
    {
        $company = $this->getEmployerCompany();

        if (! $company) {
            return redirect()
                ->route('employer.company-profile.edit')
                ->with('warning', 'Please create your company profile first.');
        }

        $applications = JobApplication::with(['jobList', 'user.applicantProfile'])
            ->whereHas('jobList', function ($query) use ($company) {
                $query->where('company_id', $company->id);
            })
            ->latest()
            ->paginate(10);

        return view('backend.employer.applicants.index', compact('applications'));
    }

    public function updateApplicationStatus(
        Request $request,
        JobApplication $application
    ) {
        $company = $this->getEmployerCompany();

        abort_if(! $company, 403);

        $ownsApplication =
            JobList::where('company_id', $company->id)
                ->where('id', $application->job_list_id)
                ->exists();

        abort_if(! $ownsApplication, 403);

        $request->validate([
            'status' => [
                'required',
                Rule::enum(ApplicationStatus::class),
            ],
        ]);

        $application->update(['status' => $request->status]);

        return back()->with(
            'success',
            'Application status updated.'
        );
    }
}
