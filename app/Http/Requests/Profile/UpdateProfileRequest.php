<?php

namespace App\Http\Requests\Profile;

use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'bio' => 'nullable|string',
            'hourly_rate' => 'nullable|numeric|min:1',
            'phone' => 'nullable|string',
            'availability' => 'nullable|in:available,busy,unavailable',
            'portfolio_links' => 'nullable|array',
        ];
    }
}