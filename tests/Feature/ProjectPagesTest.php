<?php

use App\Models\Project;

beforeEach(function () {
    $this->withoutVite();
});

test('the list shows only published projects, in the owner\'s order', function () {
    Project::factory()->published()->create(['title' => 'Second Project', 'sort_order' => 2]);
    Project::factory()->published()->create(['title' => 'First Project', 'sort_order' => 1]);
    Project::factory()->create(['title' => 'Draft Project']);

    $this->get(route('projects'))
        ->assertOk()
        ->assertSeeInOrder(['First Project', 'Second Project'])
        ->assertDontSee('Draft Project')
        ->assertDontSee('No projects published yet.');
});

test('the list says so when nothing is published', function () {
    Project::factory()->create();

    $this->get(route('projects'))->assertOk()->assertSee('No projects published yet.');
});

test('a published project has its own page, and Projects stays marked as current', function () {
    $project = Project::factory()->published()->create([
        'title' => 'Shop Rebuild',
        'summary' => 'Rebuilt a shop in Laravel.',
    ]);

    $response = $this->get(route('projects.show', $project));

    $response->assertOk()
        ->assertSee('<title>Shop Rebuild |', false)
        ->assertSee('<meta name="description" content="Rebuilt a shop in Laravel.">', false);

    preg_match_all('/<a\s+href="([^"]+)"\s+aria-current="page"/', $response->getContent(), $currentLinks);
    expect($currentLinks[1])->toBe([route('projects')]);
});

test('drafts and unknown addresses are not found', function () {
    $draft = Project::factory()->create();

    $this->get(route('projects.show', $draft))->assertNotFound();
    $this->get('/projects/no-such-project')->assertNotFound();
});

test('the write-up is Markdown, with raw HTML and unsafe links made harmless', function () {
    $project = Project::factory()->published()->create([
        'body' => "## What I built\n\n- **Fast** pages\n\n<script>alert(1)</script>\n\n[bad](javascript:alert(1))",
    ]);

    $this->get(route('projects.show', $project))
        ->assertSee('<h2>What I built</h2>', false)
        ->assertSee('<strong>Fast</strong>', false)
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;', false)
        ->assertDontSee('href="javascript:', false);
});

test('links show only when filled in', function () {
    $withLinks = Project::factory()->published()->create([
        'live_url' => 'https://example.com',
        'repo_url' => 'https://example.com/code',
    ]);
    $withoutLinks = Project::factory()->published()->create();

    $this->get(route('projects.show', $withLinks))
        ->assertSee('href="https://example.com"', false)
        ->assertSee('href="https://example.com/code"', false);

    $this->get(route('projects.show', $withoutLinks))
        ->assertDontSee('Live site')
        ->assertDontSee('>Code<', false);
});
