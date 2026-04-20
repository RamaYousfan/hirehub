<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class LogApiRequests
{
    public function handle(Request $request, Closure $next)
    {
        $start = microtime(true);

        $response = $next($request);

        $duration = microtime(true) - $start;

        DB::table('api_logs')->insert([
            'user_id' => Auth::id(),
            'endpoint' => $request->path(),
            'method' => $request->method(),
            'duration' => $duration,
            'created_at' => now()
        ]);

        return $response;
    }
}