<?php

namespace App\Http\Requests\Admin;

use App\Enums\Role;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUserRoleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check() && auth()->user()->role === Role::Admin->value;
    }

    public function rules(): array
    {
        return [
            'role' => [
                'required',
                Rule::enum(Role::class),
            ],
        ];
    }
}
