<?php

use App\Models\Note;

beforeEach(function () {
    $this->withoutVite();
});

test('the list shows only published notes, newest first, with their dates', function () {
    Note::factory()->published()->create(['title' => 'Older Note', 'published_at' => '2026-03-01']);
    Note::factory()->published()->create(['title' => 'Newer Note', 'published_at' => '2026-11-20']);
    Note::factory()->create(['title' => 'Draft Note']);

    $this->get(route('notes'))
        ->assertOk()
        ->assertSeeInOrder(['Newer Note', 'Older Note'])
        ->assertSee('<time datetime="2026-11-20">20 Nov 2026</time>', false)
        ->assertDontSee('Draft Note')
        ->assertDontSee('No notes published yet.');
});

test('the list says so when nothing is published', function () {
    Note::factory()->create();

    $this->get(route('notes'))->assertOk()->assertSee('No notes published yet.');
});

test('a published note has its own page, and Notes stays marked as current', function () {
    $note = Note::factory()->published()->create([
        'title' => 'Why Filament',
        'summary' => 'How I picked an admin panel.',
        'body' => '## The choice',
    ]);

    $response = $this->get(route('notes.show', $note));

    $response->assertOk()
        ->assertSee('<title>Why Filament |', false)
        ->assertSee('<meta name="description" content="How I picked an admin panel.">', false)
        ->assertSee('<meta property="og:type" content="article">', false)
        ->assertSee('<h2>The choice</h2>', false);

    preg_match_all('/<a\s+href="([^"]+)"\s+aria-current="page"/', $response->getContent(), $currentLinks);
    expect($currentLinks[1])->toBe([route('notes')]);
});

test('drafts and unknown addresses are not found', function () {
    $draft = Note::factory()->create();

    $this->get(route('notes.show', $draft))->assertNotFound();
    $this->get('/notes/no-such-note')->assertNotFound();
});

test('the text has raw HTML and unsafe links made harmless', function () {
    $note = Note::factory()->published()->create([
        'body' => "<script>alert(1)</script>\n\n[bad](javascript:alert(1))",
    ]);

    $this->get(route('notes.show', $note))
        ->assertDontSee('<script>alert(1)</script>', false)
        ->assertSee('&lt;script&gt;', false)
        ->assertDontSee('href="javascript:', false);
});
