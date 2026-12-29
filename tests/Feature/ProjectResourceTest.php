<?php

use App\Filament\Resources\Projects\Pages\CreateProject;
use App\Filament\Resources\Projects\Pages\EditProject;
use App\Filament\Resources\Projects\Pages\ListProjects;
use App\Models\Project;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Actions\Testing\TestAction;
use Filament\Forms\Components\Repeater;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->create());
});

test('the owner can add a project, which starts as a draft at the end of the list', function () {
    Project::factory()->create(['sort_order' => 5]);

    Livewire::test(CreateProject::class)
        ->fillForm([
            'title' => 'Shop Rebuild',
            'slug' => 'shop-rebuild',
            'summary' => 'Rebuilt a shop in Laravel.',
            'year' => 2026,
            'tech' => ['Laravel', 'MariaDB'],
            'live_url' => 'https://example.com',
            'body' => '## Notes',
        ])
        ->call('create')
        ->assertHasNoFormErrors()
        ->assertRedirect();

    $project = Project::query()->where('slug', 'shop-rebuild')->sole();

    expect($project->tech)->toBe(['Laravel', 'MariaDB'])
        ->and($project->is_published)->toBeFalse()
        ->and($project->sort_order)->toBe(6);
});

test('the form rejects missing, duplicate and unsafe values', function () {
    Project::factory()->create(['slug' => 'taken']);

    Livewire::test(CreateProject::class)
        ->fillForm([
            'title' => null,
            'slug' => 'taken',
            'summary' => str_repeat('a', 201),
            'live_url' => 'javascript:alert(1)',
        ])
        ->call('create')
        ->assertHasFormErrors([
            'title' => 'required',
            'slug' => 'unique',
            'summary' => 'max',
            'live_url',
        ]);

    expect(Project::query()->count())->toBe(1);
});

test('the owner can edit a project and keep its web address', function () {
    $project = Project::factory()->create(['slug' => 'shop-rebuild']);

    Livewire::test(EditProject::class, ['record' => $project->id])
        ->fillForm(['title' => 'New Title', 'is_published' => true])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($project->fresh())
        ->title->toBe('New Title')
        ->slug->toBe('shop-rebuild')
        ->is_published->toBeTrue();
});

test('dragging rows sets the public order', function () {
    [$first, $second, $third] = Project::factory()->published()->count(3)->create();

    Livewire::test(ListProjects::class)
        ->call('reorderTable', [$third->id, $first->id, $second->id]);

    expect(Project::query()->published()->pluck('id')->all())
        ->toBe([$third->id, $first->id, $second->id]);
});

test('the owner can add described screenshots, stored with their size', function () {
    Storage::fake('public');
    $project = Project::factory()->create();

    Livewire::test(EditProject::class, ['record' => $project->id])
        ->fillForm(['screenshots' => [
            ['path' => [UploadedFile::fake()->image('home.png', 1200, 800)], 'alt' => 'Home page'],
        ]])
        ->call('save')
        ->assertHasNoFormErrors();

    $screenshot = $project->fresh()->screenshots[0];

    expect($screenshot)
        ->alt->toBe('Home page')
        ->width->toBe(1200)
        ->height->toBe(800)
        ->path->toStartWith('projects/');
    Storage::disk('public')->assertExists($screenshot['path']);
});

test('screenshots need a description, must be images, and stop at six', function () {
    Storage::fake('public');
    $undoRepeaterFake = Repeater::fake();
    $project = Project::factory()->create();

    Livewire::test(EditProject::class, ['record' => $project->id])
        ->fillForm(['screenshots' => [
            ['path' => [UploadedFile::fake()->image('home.png')], 'alt' => null],
            ['path' => [UploadedFile::fake()->create('shell.php', 1, 'application/x-php')], 'alt' => 'Shell'],
        ]])
        ->call('save')
        ->assertHasFormErrors(['screenshots.0.alt' => 'required', 'screenshots.1.path']);

    $sevenScreenshots = array_fill(0, 7, ['path' => [UploadedFile::fake()->image('home.png')], 'alt' => 'Home page']);

    Livewire::test(EditProject::class, ['record' => $project->id])
        ->fillForm(['screenshots' => $sevenScreenshots])
        ->call('save')
        ->assertHasFormErrors(['screenshots' => 'max']);

    expect($project->fresh()->screenshots)->toBeEmpty();

    $undoRepeaterFake();
});

test('removed screenshots and those of a deleted project leave the disk', function () {
    $disk = Storage::fake('public');
    $disk->put('projects/kept.png', UploadedFile::fake()->image('kept.png')->getContent());
    $disk->put('projects/removed.png', UploadedFile::fake()->image('removed.png')->getContent());
    $project = Project::factory()->create(['screenshots' => [
        ['path' => 'projects/kept.png', 'alt' => 'Kept'],
        ['path' => 'projects/removed.png', 'alt' => 'Removed'],
    ]]);

    Livewire::test(EditProject::class, ['record' => $project->id])
        ->fillForm(['screenshots' => [['path' => ['projects/kept.png'], 'alt' => 'Kept']]])
        ->call('save')
        ->assertHasNoFormErrors();

    $disk->assertExists('projects/kept.png');
    $disk->assertMissing('projects/removed.png');

    Livewire::test(EditProject::class, ['record' => $project->id])
        ->callAction(DeleteAction::class);

    $disk->assertMissing('projects/kept.png');
});

test('the owner can put a project on the CV from the form or the table', function () {
    [$fromForm, $fromTable] = Project::factory()->count(2)->create();

    Livewire::test(EditProject::class, ['record' => $fromForm->id])
        ->fillForm(['is_featured' => true])
        ->call('save')
        ->assertHasNoFormErrors();

    Livewire::test(ListProjects::class)
        ->call('updateTableColumnState', 'is_featured', (string) $fromTable->id, true);

    expect($fromForm->fresh()->is_featured)->toBeTrue()
        ->and($fromTable->fresh()->is_featured)->toBeTrue();
});

test('View on site opens the public page from the form and the table', function () {
    $project = Project::factory()->create();

    Livewire::test(EditProject::class, ['record' => $project->id])
        ->assertActionHasUrl('viewOnSite', route('projects.show', $project))
        ->assertActionShouldOpenUrlInNewTab('viewOnSite');

    Livewire::test(ListProjects::class)
        ->assertActionHasUrl(TestAction::make('viewOnSite')->table($project), route('projects.show', $project));
});

test('the table filters by status and by On CV, and searches summaries', function () {
    $published = Project::factory()->published()->create(['summary' => 'A rebuilt shop']);
    $featured = Project::factory()->published()->create(['is_featured' => true]);
    $draft = Project::factory()->create();

    Livewire::test(ListProjects::class)
        ->filterTable('is_published', false)
        ->assertCanSeeTableRecords([$draft])
        ->assertCanNotSeeTableRecords([$published, $featured])
        ->removeTableFilters()
        ->filterTable('is_featured', true)
        ->assertCanSeeTableRecords([$featured])
        ->assertCanNotSeeTableRecords([$published, $draft])
        ->removeTableFilters()
        ->searchTable('rebuilt shop')
        ->assertCanSeeTableRecords([$published])
        ->assertCanNotSeeTableRecords([$featured, $draft]);
});
