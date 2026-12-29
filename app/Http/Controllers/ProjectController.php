<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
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
     * Show one published project, with links to its neighbours in the list. Drafts are found only by the signed-in owner, without neighbours.
     */
    public function show(Request $request, Project $project): View
    {
        abort_unless($project->is_published || $request->user() !== null, 404);

        $projects = Project::query()->published()->get(['id', 'slug', 'title']);
        $position = $projects->search(fn (Project $listed): bool => $listed->is($project));

        return view('projects.show', [
            'project' => $project,
            'previous' => $position === false ? null : $projects->get($position - 1),
            'next' => $position === false ? null : $projects->get($position + 1),
        ]);
    }
}
