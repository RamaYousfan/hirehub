<?php

namespace App\Services;

use App\Models\User;
use App\Models\Project;
use App\Models\Proposal;

class StatsService
{
    public function getStats()
    {
        return [
            'users' => User::count(),
            'projects' => Project::count(),
            'proposals' => Proposal::count(),
            'total_value' => Proposal::sum('proposed_amount')
        ];
    }
}