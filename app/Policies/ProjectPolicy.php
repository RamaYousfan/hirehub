<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;

class ProjectPolicy
{
    public function update(User $user, Project $project)
    {
        return $user->id === $project->client_id;
    }
}