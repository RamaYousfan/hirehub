<?php

namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\Auth;

class ProjectService
{
    public function create(array $data)
    {
        $project = Project::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'budget_type' => $data['budget_type'],
            'budget' => $data['budget'],
            'deadline' => $data['deadline'],
            'client_id' => Auth::id(),
            'status' => 'open'
        ]);

        if (!empty($data['tags'])) {
            $project->tags()->sync($data['tags']);
        }

        return $project;
    }
}