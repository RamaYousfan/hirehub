<?php

namespace App\Http\Controllers\Project;

use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Services\ProjectService;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        return Project::with(['client', 'tags'])
            ->withCount('proposals')
            ->latest()
            ->paginate(10);
    }

    public function store(Request $request, ProjectService $service)
    {
        return $service->create($request->all());
    }

    public function show(Project $project)
    {
        return $project->load([
            'client',
            'tags',
            'attachments',
            'reviews'
        ]);
    }
}