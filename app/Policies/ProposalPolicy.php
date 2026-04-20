<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Proposal;

class ProposalPolicy
{
    public function view(User $user, Proposal $proposal)
    {
        return $user->id === $proposal->freelancer_id;
    }
}