<?php

namespace App\Http\Requests\Applicant;

use App\Enums\Role;
use App\Models\JobApplication;
use Illuminate\Foundation\Http\FormRequest;

class ApplyJobRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check()
            && auth()->user()->role === Role::Applicant->value
            && auth()->user()->can('create', JobApplication::class);
    }

    public function rules(): array
    {
        return [
            'cover_letter' => ['nullable', 'string', 'max:5000'],
        ];
    }
}
