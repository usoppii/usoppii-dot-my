<?php

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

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

test('screenshots show on the project page in order, described and sized', function () {
    $disk = Storage::fake('public');
    $disk->put('projects/home.png', UploadedFile::fake()->image('home.png', 1200, 800)->getContent());
    $disk->put('projects/checkout.png', UploadedFile::fake()->image('checkout.png', 600, 900)->getContent());
    $project = Project::factory()->published()->create(['screenshots' => [
        ['path' => 'projects/home.png', 'alt' => 'Home page'],
        ['path' => 'projects/checkout.png', 'alt' => 'Checkout on a phone'],
    ]]);

    $this->get(route('projects.show', $project))
        ->assertSeeInOrder([
            'src="'.$disk->url('projects/home.png').'"',
            'alt="Home page"',
            'width="1200" height="800"',
            'src="'.$disk->url('projects/checkout.png').'"',
            'alt="Checkout on a phone"',
            'width="600" height="900"',
            '<dialog id="screenshot-viewer"',
        ], false);

});

test('a project without screenshots shows no images or viewer', function () {
    $project = Project::factory()->published()->create();

    $this->get(route('projects.show', $project))
        ->assertDontSee('<img', false)
        ->assertDontSee('screenshot-viewer');
});

test('a project\'s link preview uses its first screenshot, or the site card without one', function () {
    $disk = Storage::fake('public');
    $withScreenshots = Project::factory()->published()->create(['screenshots' => [
        ['path' => 'projects/home.png', 'alt' => 'Home page'],
        ['path' => 'projects/checkout.png', 'alt' => 'Checkout'],
    ]]);
    $withoutScreenshots = Project::factory()->published()->create();

    $this->get(route('projects.show', $withScreenshots))
        ->assertSee('<meta property="og:image" content="'.$disk->url('projects/home.png').'">', false)
        ->assertSee('<meta property="og:type" content="article">', false);

    $this->get(route('projects.show', $withoutScreenshots))
        ->assertSee('<meta property="og:image" content="'.asset('images/preview-card.png').'">', false);
});

test('the list shows each project\'s first screenshot as a thumbnail', function () {
    $disk = Storage::fake('public');
    Project::factory()->published()->create(['title' => 'With Screenshots', 'screenshots' => [
        ['path' => 'projects/home.png', 'alt' => 'Home page'],
        ['path' => 'projects/checkout.png', 'alt' => 'Checkout'],
    ]]);
    Project::factory()->published()->create(['title' => 'Without Screenshots']);

    $response = $this->get(route('projects'))
        ->assertSee('src="'.$disk->url('projects/home.png').'"', false)
        ->assertDontSee($disk->url('projects/checkout.png'));

    expect(substr_count($response->getContent(), '<img'))->toBe(1);
});

test('a project links to its neighbours in the owner\'s order', function () {
    Project::factory()->published()->create(['title' => 'First Project', 'sort_order' => 1]);
    $second = Project::factory()->published()->create(['title' => 'Second Project', 'sort_order' => 2]);
    Project::factory()->create(['title' => 'Draft Project', 'sort_order' => 3]);
    $last = Project::factory()->published()->create(['title' => 'Last Project', 'sort_order' => 4]);

    $this->get(route('projects.show', $second))
        ->assertSeeInOrder(['Previous', 'First Project', 'Next', 'Last Project'])
        ->assertDontSee('Draft Project');

    $this->get(route('projects.show', $last))
        ->assertSee('rel="prev"', false)
        ->assertDontSee('rel="next"', false);
});

test('old addresses redirect until the project is deleted', function () {
    $project = Project::factory()->published()->create(['slug' => 'old-name']);
    $project->update(['slug' => 'new-name']);

    $this->get('/projects/old-name')->assertRedirect(route('projects.show', $project))->assertStatus(301);

    $project->delete();

    $this->get('/projects/old-name')->assertNotFound();
});

test('the signed-in owner sees a draft project marked as a draft, without neighbours', function () {
    Project::factory()->published()->create(['title' => 'Published Project']);
    $draft = Project::factory()->create(['title' => 'Draft Project']);
    $this->actingAs(User::factory()->create());

    $this->get(route('projects.show', $draft))
        ->assertOk()
        ->assertSee('Draft Project')
        ->assertSee("Draft: visitors can't see this project.", false)
        ->assertDontSee('Published Project');
});
