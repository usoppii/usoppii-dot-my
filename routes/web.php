<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\NoteController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\ShareCardController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\SendAdminHostToSite;
use App\Http\Middleware\ShowComingSoonWhileDraft;
use App\Models\Note;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware([SendAdminHostToSite::class, ShowComingSoonWhileDraft::class])->group(function (): void {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/projects', [ProjectController::class, 'index'])->name('projects');
    Route::get('/projects/{project:slug}', [ProjectController::class, 'show'])->name('projects.show')
        ->missing(fn (Request $request): RedirectResponse => redirect()->route(
            'projects.show',
            Project::findByOldSlug($request->route('project')) ?? abort(404),
            301,
        ));
    Route::get('/notes', [NoteController::class, 'index'])->name('notes');
    Route::get('/notes/{note:slug}', [NoteController::class, 'show'])->name('notes.show')
        ->missing(fn (Request $request): RedirectResponse => redirect()->route(
            'notes.show',
            Note::findByOldSlug($request->route('note')) ?? abort(404),
            301,
        ));
    Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
    Route::get('/share-card.png', ShareCardController::class)->middleware('signed:relative')->name('share-card');
});
