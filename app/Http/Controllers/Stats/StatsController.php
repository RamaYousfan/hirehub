<?php

namespace App\Http\Controllers\Stats;

use App\Http\Controllers\Controller;
use App\Services\StatsService;

class StatsController extends Controller
{
    public function index(StatsService $service)
    {
        return response()->json($service->getStats()
        );
    }
}