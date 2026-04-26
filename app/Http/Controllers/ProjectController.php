<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    public function index(Request $request): View
    {
        $projects = Project::published()
            ->ordered()
            ->get();

        return view('projects.index', compact('projects'));
    }

    public function show(Project $project): View
    {
        // Only show published projects publicly
        if ($project->status !== 'published' && $project->status !== 'in_progress') {
            abort(404);
        }

        return view('projects.show', compact('project'));
    }
}