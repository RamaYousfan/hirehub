<?php

namespace App\Http\Requests\Proposal;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class StoreProposalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check() && Auth::user()->type === 'freelancer';
    }

   public function rules(): array
{
    return [
        'project_id' => [
            'required',
            'exists:projects,id',
            function ($attribute, $value, $fail) {
                $project = \App\Models\Project::find($value);

                if (!$project || $project->status !== 'open') {
                    $fail('Project is not open.');
                }

                if ($project->client_id === Auth::id()) {
                    $fail('You cannot apply to your own project.');
                }

                if (\App\Models\Proposal::where('project_id', $value)
                    ->where('freelancer_id', Auth::id())
                    ->exists()) {
                    $fail('You already applied.');
                }
            }
        ],
        'proposed_amount' => 'required|numeric|min:1',
        'cover_letter' => 'required|string|min:20',
        'delivery_days' => 'required|integer|min:1'
    ];
}
}