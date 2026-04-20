<?php

namespace App\Http\Controllers\Freelancer;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class FreelancerController extends Controller
{
    public function index()
    {
        return User::where('type', 'freelancer')
            ->whereHas('profile', function ($q) {
                $q->where('is_verified', true)
                  ->where('availability', 'available');
            })
            ->with([
                'profile',
                'skills'
            ])
            ->withAvg('reviews', 'rating') 
            ->orderByDesc('reviews_avg_rating')
            ->get();
    }

    public function show($id)
    {
        return User::where('type', 'freelancer')
            ->where('id', $id)
            ->with([
                'profile',
                'skills',
                'projects',
                'reviews'
            ])
            ->firstOrFail();
    }
}