<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Employer\CompanyProfileRequest;
use App\Models\Company;
use Illuminate\Support\Str;

class CompanyProfileController extends Controller
{
    public function show()
    {
        $company = Company::where('user_id', auth()->id())->first();

        return view('backend.employer.company-profile.show', compact('company'));
    }

    public function edit()
    {
        $company = Company::firstOrCreate(
            ['user_id' => auth()->id()],
            [
                'name' => auth()->user()->name,
                'slug' => Str::slug(auth()->user()->name).'-'.auth()->id(),
            ]
        );

        return view('backend.employer.company-profile.edit', compact('company'));
    }

    public function update(CompanyProfileRequest $request)
    {
        $company = Company::firstOrCreate(
            ['user_id' => auth()->id()],
            [
                'name' => auth()->user()->name,
                'slug' => Str::slug(auth()->user()->name).'-'.auth()->id(),
            ]
        );

        $data = $request->validated();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')
                ->store('company-logos', 'public');
        }

        $data['slug'] = Str::slug($data['name']).'-'.auth()->id();

        $company->update($data);

        return back()->with('success', 'Company profile updated successfully.');
    }
}
