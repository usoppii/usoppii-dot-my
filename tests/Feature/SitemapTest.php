<?php

use App\Models\Note;
use App\Models\Project;

test('the sitemap lists the main pages and published items with their dates', function () {
    $project = Project::factory()->published()->create(['slug' => 'shop-rebuild']);
    $note = Note::factory()->published()->create(['slug' => 'why-filament']);
    Project::factory()->create(['slug' => 'draft-project']);
    Note::factory()->create(['slug' => 'draft-note']);

    $this->get(route('sitemap'))
        ->assertOk()
        ->assertHeader('Content-Type', 'application/xml')
        ->assertSee('<?xml version="1.0" encoding="UTF-8"?>', false)
        ->assertSee('<loc>'.route('home').'</loc>', false)
        ->assertSee('<loc>'.route('projects').'</loc>', false)
        ->assertSee('<loc>'.route('notes').'</loc>', false)
        ->assertSeeInOrder([
            '<loc>'.route('projects.show', $project).'</loc>',
            '<lastmod>'.$project->updated_at->toAtomString().'</lastmod>',
            '<loc>'.route('notes.show', $note).'</loc>',
            '<lastmod>'.$note->updated_at->toAtomString().'</lastmod>',
        ], false)
        ->assertDontSee('draft-project')
        ->assertDontSee('draft-note');
});
