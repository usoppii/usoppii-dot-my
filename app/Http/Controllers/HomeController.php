<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Show the CV, with the projects picked for it.
     */
    public function __invoke(): View
    {
        return view('home', [
            'featuredProjects' => Project::query()->featured()->get(),
        ]);
    }
}
