<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Inertia\Inertia;
use Inertia\Response;

class DashboardController extends Controller
{
    /**
     * Show the dashboard with a short summary of the saved projects.
     */
    public function __invoke(): Response
    {
        return Inertia::render('Dashboard', [
            'projectCount' => Project::query()->count(),
            'latestProjects' => Project::query()->latest()->latest('id')->limit(5)->get(),
        ]);
    }
}
