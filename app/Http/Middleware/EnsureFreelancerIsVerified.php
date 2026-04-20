<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureFreelancerIsVerified
{
    public function handle(Request $request, Closure $next)
    {
        $user = Auth::user();

        if ($user && $user->type === 'freelancer') {
            if (!$user->profile || !$user->profile->is_verified) {
                return response()->json([
                    'message' => 'Freelancer not verified'
                ], 403);
            }
        }

        return $next($request);
    }
}