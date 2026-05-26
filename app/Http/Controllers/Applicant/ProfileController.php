<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Http\Requests\Applicant\ProfileUpdateRequest;

class ProfileController extends Controller
{
    public function show()
    {
        $profile = auth()->user()->applicantProfile;

        return view('backend.applicant.profile.show', compact('profile'));
    }

    public function edit()
    {
        $profile = auth()->user()
            ->applicantProfile()
            ->firstOrCreate([
                'user_id' => auth()->id(),
            ]);

        return view('backend.applicant.profile.edit', compact('profile'));
    }

    public function update(ProfileUpdateRequest $request)
    {
        $profile = auth()->user()
            ->applicantProfile()
            ->firstOrCreate([
                'user_id' => auth()->id(),
            ]);

        $data = $request->validated();

        if ($request->hasFile('resume')) {
            $data['resume_path'] = $request->file('resume')
                ->store('resumes', 'public');
        }

        unset($data['resume']);

        $profile->update($data);

        return back()->with('success', 'Profile updated successfully.');
    }
}
