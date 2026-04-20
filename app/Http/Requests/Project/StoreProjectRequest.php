<?php

namespace App\Http\Requests\Project;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreProjectRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::user()?->type === 'client';
    }

    public function rules(): array
    {
        return [
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'budget_type' => 'required|in:fixed,hourly',
            'budget' => 'required|numeric|min:1',
            'deadline' => 'required|date|after:today',
            'tags' => 'nullable|array|max:5',
            'tags.*' => 'exists:tags,id',
        ];
    }
}