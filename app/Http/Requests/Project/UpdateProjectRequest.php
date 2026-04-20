<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string|min:10',
            'budget_type' => 'sometimes|in:fixed,hourly',
            'budget' => 'sometimes|numeric|min:1',
            'deadline' => 'sometimes|date|after:today',
        ];
    }
}