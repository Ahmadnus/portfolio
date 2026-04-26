<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'total'       => Project::count(),
            'published'   => Project::where('status', 'published')->count(),
            'in_progress' => Project::where('status', 'in_progress')->count(),
            'draft'       => Project::where('status', 'draft')->count(),
        ];

        $recentProjects = Project::ordered()->limit(8)->get();

        return view('admin.dashboard', compact('stats', 'recentProjects'));
    }
}