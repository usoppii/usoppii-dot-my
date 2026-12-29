<?php

namespace App\Http\Controllers;

use App\Models\Note;
use App\Models\Project;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    /**
     * List every public page for search engines.
     */
    public function __invoke(): Response
    {
        return response()
            ->view('sitemap', [
                'projects' => Project::query()->published()->get(['slug', 'updated_at']),
                'notes' => Note::query()->published()->get(['slug', 'updated_at']),
            ])
            ->header('Content-Type', 'application/xml');
    }
}
