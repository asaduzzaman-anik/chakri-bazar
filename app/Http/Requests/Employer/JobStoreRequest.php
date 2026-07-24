<?php

namespace App\Http\Requests\Employer;

use App\Enums\Role;
use App\Models\JobList;
use Illuminate\Foundation\Http\FormRequest;

class JobStoreRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (! auth()->check() || auth()->user()->role !== Role::Employer->value) {
            return false;
        }

        $job = $this->route('job');

        if ($job instanceof JobList) {
            return $this->user()->can('update', $job);
        }

        return true;
    }

    public function rules(): array
    {
        return [
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'responsibilities' => ['nullable', 'string'],
            'requirements' => ['nullable', 'string'],
            'location' => ['required', 'string', 'max:255'],
            'job_type' => ['required', 'in:full-time,part-time,remote,internship,contract'],
            'salary_range' => ['nullable', 'string', 'max:100'],
            'experience' => ['nullable', 'string', 'max:100'],
            'deadline' => ['nullable', 'date'],
        ];
    }
}
