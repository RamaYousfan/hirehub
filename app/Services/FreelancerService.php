<?php

namespace App\Services;

use App\Models\User;

class FreelancerService
{
    public function list()
    {
        return User::where('type', 'freelancer')
            ->whereHas('profile', function ($q) {
                $q->where('is_verified', true);
            })
            ->with(['profile', 'skills'])
            ->get();
    }
}