<?php

use App\Models\Note;
use App\Models\User;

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

test('notes show their reading time, at least one minute', function () {
    Note::factory()->published()->create(['title' => 'Long Note', 'body' => str_repeat('word ', 450), 'published_at' => '2026-11-20']);
    $short = Note::factory()->published()->create(['title' => 'Short Note', 'body' => 'Just a few words.', 'published_at' => '2026-03-01']);

    $this->get(route('notes'))->assertSeeInOrder(['3 min read', 'Long Note', '1 min read', 'Short Note']);
    $this->get(route('notes.show', $short))->assertSee('1 min read');
});

test('categories label notes and filter the list', function () {
    $note = Note::factory()->published()->create(['title' => 'Testing Tips', 'category' => 'Career Notes']);
    Note::factory()->published()->create(['title' => 'Queues', 'category' => 'Laravel']);
    Note::factory()->published()->create(['title' => 'No Topic']);
    Note::factory()->create(['category' => 'Drafts Only']);

    $this->get(route('notes'))
        ->assertSeeInOrder(['>All</a>', '>Career Notes</a>', '>Laravel</a>'], false)
        ->assertDontSee('Drafts Only')
        ->assertSee('No Topic');

    $this->get(route('notes', ['category' => 'career-notes']))
        ->assertSee('Testing Tips')
        ->assertDontSee('Queues')
        ->assertDontSee('No Topic');

    $this->get(route('notes', ['category' => 'nothing']))->assertOk()->assertSee('No notes in this category.');

    $this->get(route('notes.show', $note))->assertSee('href="'.route('notes', ['category' => 'career-notes']).'"', false);
});

test('the list has no category links when no note has a category', function () {
    Note::factory()->published()->create();

    $this->get(route('notes'))->assertDontSee('aria-label="Categories"', false);
});

test('a note links to the newer and older published notes', function () {
    Note::factory()->published()->create(['title' => 'Oldest', 'published_at' => '2026-01-01']);
    $middle = Note::factory()->published()->create(['title' => 'Middle', 'published_at' => '2026-02-01']);
    Note::factory()->create(['title' => 'Draft Between', 'published_at' => '2026-02-15']);
    $newest = Note::factory()->published()->create(['title' => 'Newest', 'published_at' => '2026-03-01']);

    $this->get(route('notes.show', $middle))
        ->assertSeeInOrder(['Newer', 'Newest', 'Older', 'Oldest'])
        ->assertDontSee('Draft Between');

    $this->get(route('notes.show', $newest))
        ->assertSee('rel="next"', false)
        ->assertDontSee('rel="prev"', false);
});

test('old addresses redirect to the note\'s current address', function () {
    $note = Note::factory()->published()->create(['slug' => 'first-name']);
    $note->update(['slug' => 'second-name']);
    $note->update(['slug' => 'third-name']);

    $this->get('/notes/first-name')->assertRedirect(route('notes.show', $note))->assertStatus(301);
    $this->get('/notes/second-name')->assertRedirect(route('notes.show', $note))->assertStatus(301);
    $this->get('/notes/third-name')->assertOk();
});

test('a new note that takes an old address wins over the redirect', function () {
    Note::factory()->published()->create(['slug' => 'old-name'])->update(['slug' => 'new-name']);
    Note::factory()->published()->create(['slug' => 'old-name', 'title' => 'The New Owner']);

    $this->get('/notes/old-name')->assertOk()->assertSee('The New Owner');
});

test('the signed-in owner sees an undated draft note marked as a draft, without neighbours', function () {
    Note::factory()->published()->create(['title' => 'Published Note']);
    $draft = Note::factory()->create(['title' => 'Draft Note']);
    $this->actingAs(User::factory()->create());

    $this->get(route('notes.show', $draft))
        ->assertOk()
        ->assertSee('Draft Note')
        ->assertSee("Draft: visitors can't see this note.", false)
        ->assertSee('Not dated yet')
        ->assertDontSee('Published Note');
});
