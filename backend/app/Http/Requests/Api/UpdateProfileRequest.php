<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['sometimes', 'string', 'max:255'],
            'career_role' => ['sometimes', 'nullable', 'string', 'max:255'],
            'skill_ids' => ['sometimes', 'array'],
            'skill_ids.*' => ['exists:skills,id'],
        ];
    }
}
