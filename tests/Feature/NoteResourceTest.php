<?php

use App\Filament\Resources\Notes\Pages\CreateNote;
use App\Filament\Resources\Notes\Pages\EditNote;
use App\Filament\Resources\Notes\Pages\ListNotes;
use App\Models\Note;
use App\Models\User;
use Filament\Actions\Testing\TestAction;
use Illuminate\Support\Carbon;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('the owner can add a note, which starts as an undated draft', function () {
    Livewire::test(CreateNote::class)
        ->fillForm([
            'title' => 'Why Filament',
            'slug' => 'why-filament',
            'summary' => 'How I picked an admin panel.',
            'category' => 'Laravel',
            'body' => '## The choice',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertRedirect();

    $note = Note::query()->where('slug', 'why-filament')->sole();

    expect($note->is_published)->toBeFalse()
        ->and($note->published_at)->toBeNull()
        ->and($note->category)->toBe('Laravel');
});

test('the form rejects missing and duplicate values', function () {
    Note::factory()->create(['slug' => 'taken']);

    Livewire::test(CreateNote::class)
        ->fillForm([
            'title' => null,
            'slug' => 'taken',
            'summary' => str_repeat('a', 201),
            'category' => str_repeat('a', 51),
            'body' => null,
        ])
        ->call('create')
        ->assertHasFormErrors([
            'title' => 'required',
            'slug' => 'unique',
            'summary' => 'max',
            'category' => 'max',
            'body' => 'required',
        ]);

    expect(Note::query()->count())->toBe(1);
});

test('publishing dates a note today, and later edits keep that date', function () {
    Carbon::setTestNow('2026-12-18 10:00');
    $note = Note::factory()->create();

    Livewire::test(EditNote::class, ['record' => $note->id])
        ->fillForm(['is_published' => true])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($note->fresh()->published_at->toDateString())->toBe('2026-12-18');

    Carbon::setTestNow('2027-01-05 10:00');

    Livewire::test(EditNote::class, ['record' => $note->id])
        ->fillForm(['title' => 'New Title'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($note->fresh())
        ->title->toBe('New Title')
        ->published_at->toDateString()->toBe('2026-12-18');
});

test('the owner can give a note an older date', function () {
    $note = Note::factory()->create();

    Livewire::test(EditNote::class, ['record' => $note->id])
        ->fillForm(['is_published' => true, 'published_at' => '2025-06-01'])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($note->fresh()->published_at->toDateString())->toBe('2025-06-01');
});

test('the published switch in the table also dates the note', function () {
    $note = Note::factory()->create();

    Livewire::test(ListNotes::class)
        ->call('updateTableColumnState', 'is_published', (string) $note->id, true);

    expect($note->fresh())
        ->is_published->toBeTrue()
        ->published_at->not->toBeNull();
});

test('View on site opens the public page from the form and the table', function () {
    $note = Note::factory()->create();

    Livewire::test(EditNote::class, ['record' => $note->id])
        ->assertActionHasUrl('viewOnSite', route('notes.show', $note))
        ->assertActionShouldOpenUrlInNewTab('viewOnSite');

    Livewire::test(ListNotes::class)
        ->assertActionHasUrl(TestAction::make('viewOnSite')->table($note), route('notes.show', $note));
});

test('the table filters by status and by category, and searches summaries', function () {
    $laravel = Note::factory()->published()->create(['category' => 'Laravel', 'summary' => 'Queues in practice']);
    $career = Note::factory()->published()->create(['category' => 'Career']);
    $draft = Note::factory()->create();

    Livewire::test(ListNotes::class)
        ->filterTable('is_published', false)
        ->assertCanSeeTableRecords([$draft])
        ->assertCanNotSeeTableRecords([$laravel, $career])
        ->removeTableFilters()
        ->filterTable('category', 'Career')
        ->assertCanSeeTableRecords([$career])
        ->assertCanNotSeeTableRecords([$laravel, $draft])
        ->removeTableFilters()
        ->searchTable('queues in practice')
        ->assertCanSeeTableRecords([$laravel])
        ->assertCanNotSeeTableRecords([$career, $draft]);
});
