<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * List published projects in the owner's order.
     */
    public function index(): View
    {
        return view('projects', [
            'projects' => Project::query()->published()->get(),
        ]);
    }

    /**
     * Show one published project. Drafts are not found.
     */
    public function show(Project $project): View
    {
        abort_unless($project->is_published, 404);

        return view('projects.show', ['project' => $project]);
    }
}
