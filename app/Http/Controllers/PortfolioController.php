<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function home(): View
    {
        $projects = Project::published()
            ->ordered()
            ->limit(6)
            ->get();

        return view('pages.home', compact('projects'));
    }
}